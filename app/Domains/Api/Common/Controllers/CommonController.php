<?php

namespace App\Domains\Api\Common\Controllers;

use App\Domains\Core\Service\Models\ServiceCategory;
use App\Domains\Core\User\Models\User;
use App\Domains\Core\Subscription\Models\UserSubscription;
use App\Domains\Core\Setting\Models\Setting;
use App\Domains\Core\User\Models\Review;
use App\Domains\Core\User\Models\ProfileView;
use App\Http\Controllers\APIController;
use Illuminate\Http\Request;
use App\Domains\Core\Faq\Models\Faq;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Domains\Core\Booking\Models\Booking;
use App\Domains\Core\Offer\Models\Offer;
use App\Domains\Core\Advertisement\Models\Advertisement;
use App\Domains\Core\User\Models\ProfessionalAvailability;
use App\Domains\Core\CityStateCountry\Models\City;
use Illuminate\Support\Facades\Log;
use App\Domains\Core\Ticket\Models\TicketMessage;
use App\Domains\Core\Ticket\Models\Ticket;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Domains\Admin\Ticket\Mail\TicketSuportMail;
use Illuminate\Support\Str;

class CommonController extends APIController
{
    public function dashboard(Request $request)
    {
        $authUser = request()->user('sanctum');
        $hasToken = $request->bearerToken();
        
        // CASE 1 : NO TOKEN → GUEST MODE
        if (!$hasToken) {
            $data = $this->getGuestDashboardData($request);
            return $this->apiSuccess($data, 'Guest Dashboard');
        }

        // CASE 2 : Token exists but invalid / expired
        if (!$authUser) {
            return $this->apiError(['message' => trans('messages.unauthorized_role'),'unauthorized_role', [], ], 403);
        }

        // if (!$authUser) {
            //     $data = $this->getGuestDashboardData(request());
            //     return $this->apiSuccess($data);
        // }


        // CASE 3 : VALID TOKEN → USER DASHBOARD
        $role = $authUser->roles()->first();
        if (!$role) {
            return $this->apiSuccess([
                'role'   => 'No Role',
                'data'   => [],
            ]);
        }
        switch ($role->name) {
            case 'Professional':
                $data = $this->getProfessionalDashboardData($authUser);
                break;

            case 'Customer':
                $data = $this->getCustomerDashboardData($authUser);
                break;

            default:
                return $this->apiError([
                    'message' => trans('messages.unautherized_role'),
                    'unautherized_role',
                    [],
                ], 403);
        }

           
        return $this->apiSuccess($data, 'Dashboard Data');
    }

    private function getProfessionalDashboardData($user)
    {
        // dd($user);
        $getReviewRatings = Review::where('reviewed_id', $user->id)->count();

        $getProfileViews = ProfileView::where('professional_id', $user->id)->count();

        $query = Booking::with('professional')
                ->orderBy('id', 'desc')
                ->where('professional_id', $user->id)
                ->where('status','pending')
                ->whereHas('customer')->take(5);

        $bookings = $query->get()->map(function ($booking) {
                if (empty($booking->time_slot)) {
                    return null;
                }

                $timeParts = explode('-', $booking->time_slot);

                if (count($timeParts) !== 2) {
                    Log::warning("Invalid time_slot format", [
                        'time_slot' => $booking->time_slot,
                        'booking_id' => $booking->id
                    ]);
                    return null;
                }
                [$startTime, $endTime] = $timeParts;
                $bookingDate = Carbon::parse($booking->booking_date)->format('Y-m-d');

                $start = Carbon::parse($bookingDate . ' ' . $startTime);
                $end   = Carbon::parse($bookingDate . ' ' . $endTime);

                if ($end->lt($start)) {
                    $end->addDay(); // overnight slot
                }

                return [
                    'id' => $booking->id,
                    'uuid' => $booking->uuid,
                    'booking_date' => $booking->booking_date,
                    'time_slot' => $booking->time_slot,
                    'status' => $booking->status,
                    'start_time' => $start,
                    'is_past' => $end->lt(Carbon::now()),
                    'customer_data' => [
                        'name' => $booking->customer?->name,
                        'profile_image' => $booking->customer?->profile_image_url ?? null,
                        'address' => getFullLocation(
                            $booking->customer?->city_id,
                            $booking->customer?->state_id,
                            $booking->customer?->country_id
                        ),
                    ],
                ];
            })->filter();

            $newRequests = $bookings->filter(fn($booking) => $booking['status'] === 'pending');
            $subscription = UserSubscription::where('user_id', $user->id)->where('end_date', '>=', now())
            ->with(['plan'])
            ->orderBy('created_at', 'desc')
            ->first();
           if($subscription){
                $active = [
                    'subscription_id' => $subscription->id, 
                    'plan_id'     => $subscription->plan_id,
                    'plan_name'   => $subscription->plan?->name ?? '', // assuming `name` column in plans
                    'plan_status' => $subscription->status,
                    'plan_price'  => $subscription->plan->price,
                    'price_type'  => 'monthly',
                ];
            }
            else{
                $active = [
                    'subscription_id' => 0,
                    'plan_id'         => 0,
                    'plan_name'       => 'Basic Plan',
                    'plan_status'     => 'active',
                    'plan_price'      => 0,
                    'price_type'      => 'free',
                    'card_number'     => null,
                ];
            }
            
        return [
            'profile_view_count' => $getProfileViews,
            'review_rating_count' => $getReviewRatings,
            'enquiry_count' => 0,
            'recent_request' => $newRequests,
            'basic_plan' => $active,
        ];
    }

    private function getCustomerDashboardData($user)
    {
        $user->load('favoriteProfessional');
        $language = $user->language ?? app()->getLocale();
        $now = Carbon::now();
        // Service Categories
        $serviceCategories = ServiceCategory::with(['translation', 'serviceCategoryImage'])->where('is_featured', 1)->where('status','active')
            ->get()
            ->map(function ($category) {
                return [
                    'id'    => $category->id,
                    'name'  => $category->translation?->name ?? 'N/A',
                    'image' => $category->service_category_image_url ?? null,
                    'is_featured' => $category->is_featured ? true : false
                ];
            });

        // Featured Professionals
        $subscriptions = UserSubscription::with([
                'user.serviceCategories.translations', 
                'user.professionalAvailability'
            ])
            ->where('status', 'active')
            ->get();
        
        $subscriptions = $subscriptions->sortBy(function ($sub) {
            $planSlug = $sub->plan->plan_slug ?? 'basic_plan';

            return match ($planSlug) {
                'gold_plan'   => 1,
                'silver_plan' => 2,
                default       => 3, // basic or others
            };
        });

        $featuredProfessionals = $subscriptions->map(function ($sub) use ($language, $user) {
            $proUser = $sub->user;
            $plan    = $sub->plan;
            if (!$proUser) {
                    // Skip if user relation is missing
                    return null;
            }

            $professions = $proUser->serviceCategories
                ->map(function ($cat) use ($language) {
                    return $cat->translations
                        ->firstWhere('locale', $language)?->name;
                })
                ->filter()
                ->values();

            $planName = $plan?->translate($language)?->name 
                ?? trans('cruds.plan_types.basic');


            return [
                'id'           => $proUser->id,
                'name'         => $proUser->name ?? '',
                'profession'   => $professions,
                'avg_rating'   => getAverageRatingOfProfessional($proUser->id),
                'availability' => isProfessionalAvailableToday($proUser),
                'price'        => number_format($proUser->price ?? 0, 2),
                'currency'     => $sub->plan_details['currency'] ?? config('constant.currency','CHF'),
                'price_type'   => $proUser->price_type ?? 'hourly',
                'profile_image'    => $proUser->profile_image_url
                                    ?? asset("uploads/users/{$proUser->id}.jpg"),         
                'fav_status'   => $user->favoriteProfessional->contains($proUser->id) ? '1' : '0',         
                'plan_name'     => $planName,
                'plan_slug'    => $sub->plan->plan_slug ?? 'basic_plan',
            ];
        })
        ->filter()
        ->values()
        ->take(6)
        ->toArray();
        // Experts Near You
        $experts = User::whereHas('roles', function ($q) {
                $q->where('id', config('constant.roles.professional'));
            })
            ->where('city_id', $user->city_id)
            ->where('id', '!=', $user->id)
            ->where('is_approved', 1)
            ->where('status', 'active')
            ->where('is_ban', 0)
            ->with([
                'roles',
                'favoriteProfessional',
                'serviceCategories.translations',
                'professionalAvailability',
                'activeSubscription.plan'
            ])
            ->get();
        $experts = $experts->sortBy(function ($expert) {
            $planSlug = $expert->activeSubscription->plan->plan_slug ?? null;

            return match ($planSlug) {
                'gold_plan'   => 1,
                'silver_plan' => 2,
                default       => 3, // basic or no plan
            };
        });
        
        $expertsNearYou = $experts->map(function ($expert) use ($user, $language) {
            $professions = $expert->serviceCategories
                ->map(function ($cat) use ($language) {
                    return $cat->translations
                        ->firstWhere('locale', $language)?->name;
                })
                ->filter()
                ->values();
            $plan = $expert->activeSubscription?->plan;
            return [
                'id'            => $expert->id,
                'uuid'          => $expert->uuid,
                'profile_image' => $expert->profile_image_url ?? null,
                'availability'  => isProfessionalAvailableToday($expert),
                'fav_status'   => $user->favoriteProfessional->contains($expert->id) ? '1' : '0',
                'name'        => $expert->name,
                'profession'  => $professions,
                'price'       => $expert->price,
                'price_type'  => $expert->price_type,
                'currency'     => config('constant.currency','CHF'),
                'avg_rating'  => getAverageRatingOfProfessional($expert->id),
                'plan_name'     => $plan?->translate($language)?->name ?? trans('cruds.plan_types.basic'),
                'plan_slug'     => $expert->activeSubscription->plan->plan_slug ?? 'basic_plan',
            ];
        })->take(6)->values()->toArray();

        $upcommingBooking = Booking::with([
                    'professional.serviceCategories.translation',
                    'professional.profileImage',
                ])
                ->where('customer_id', $user->id)
                ->whereNotNull('time_slot')
                ->where(function ($q) use ($now) {
                    $q->whereRaw("
                        STR_TO_DATE(CONCAT(booking_date, ' ', SUBSTRING_INDEX(time_slot, '-', 1)), '%Y-%m-%d %H:%i') > ?
                    ", [$now]);
                })
                ->orderByRaw("
                    STR_TO_DATE(CONCAT(booking_date, ' ', SUBSTRING_INDEX(time_slot, '-', 1)), '%Y-%m-%d %H:%i') ASC
                ")
                ->first();

                $upcommingBookingData = null;

            if ($upcommingBooking) {
                $professional = $upcommingBooking->professional;
                $professions = $professional?->serviceCategories
                                ->map(function ($cat) use ($language) {
                                    return $cat->translations
                                        ->firstWhere('locale', $language)?->name;
                                })
                                ->filter()
                                ->values();

                $plan = $professional?->activeSubscription?->plan;
                $planName = $plan?->translate($language)?->name ?? trans('cruds.plan_types.basic');
                $planSlug = $plan?->plan_slug ?? 'basic_plan';

                $professionalData = $professional ? [
                    'id'            => $professional->id,
                    'uuid'          => $professional->uuid,
                    'name'          => $professional->name,
                    'profile_image' => $professional->profile_image_url ?? null,
                    'profession'    => $professions,
                    'price'         => $professional->price,
                    'price_type'    => $professional->price_type,
                    'avg_rating'    => getAverageRatingOfProfessional($professional->id),
                    'plan_name'     => $planName,
                    'plan_slug'     => $planSlug,
                ] : [
                    'id'            => null,
                    'uuid'          => null,
                    'name'          => trans('messages.professional_not_found'), // Professional not available
                    'profile_image' => null,
                    'profession'    => [],
                    'price'         => null,
                    'price_type'    => null,
                    'avg_rating'    => null,
                    'plan_name'     => null,
                    'plan_slug'     => null,
                    'plan_badge'    => null,
                ];
                $upcommingBookingData = [
                    'id'             => $upcommingBooking->id,
                    'booking_date'   => $upcommingBooking->booking_date,
                    'time_slot'      => $upcommingBooking->time_slot,
                    'status'         => $upcommingBooking->status,
                    'professional'   => $professionalData,
                ];
            }      

        $offersQuery = Offer::with('uploads')
            ->where('status', 'active')
            ->orderBy('id', 'desc') // latest offers first
            ->take(4);

        $offers = $offersQuery->get()->map(function ($offer) use ($language) {
            $specialityIds = $offer->speciality_ids;

            $specialities = DB::table('service_category_translations')
                ->whereIn('service_category_id', $specialityIds)
                ->where('locale', $language)
                ->select('service_category_id as id', 'name')
                ->get();

            return [
                'id' => $offer->id,
                'uuid' => $offer->uuid,
                'professional_id' => $offer->user_id,
                'status' => $offer->status,
                'start_date' => $offer->start_date,
                'end_date' => $offer->end_date,
                'discount' => $offer->discount,
                'discount_type' => $offer->discount_type,
                'specialities' => $specialities,
                'file' => $offer->uploads ? $offer->uploads->map(function ($upload) {
                    return [
                        'id' => $upload->id,
                        'path' => $upload->file_path,
                        'url' => $upload->file_url,
                        'original_file_name' => $upload->original_file_name,
                        'type' => $upload->type,
                        'extension' => $upload->extension,
                    ];
                }) : [],
            ];
        });

        $ads = Advertisement::with('uploads')
            ->where('status', 'active')
            ->orderBy('id', 'desc') // latest offers first
            ->take(4)
            ->get()
            ->map(function ($ad) use ($language) {
            // Get translation in current language
            $translation = $ad->translations->firstWhere('locale', $language);

            return [
                'id' => $ad->id,
                'title' => $translation->name ?? $ad->name ?? null,  // fallback to default name
                'start_date' => optional($ad->start_date)->format('Y-m-d'),
                'end_date' => optional($ad->end_date)->format('Y-m-d'),
                'weblink' => $ad->web_link,
                'ad_image' => $ad->advertisement_image_url,
            ];
        });

        return [
            'special_offer'         => $offers,
            'service_categories'    => $serviceCategories,
            'upcomming_bookings'    => $upcommingBookingData,
            'featured_professional' => $featuredProfessionals,
            'experts_near_you'      => $expertsNearYou,
            'advertisement'         => $ads,
        ];
    }

    private function getGuestDashboardData(Request $request, $user=null) 
     {  
        try{
            $cityName = $request->city_name;
            $cityId = City::select('id')->where('title',$cityName)->first()?->id;
            $language = $request->header('Accept-Language') ?? 'en'; 
            $serviceCategories = ServiceCategory::with('translation', 'serviceCategoryImage')->where('is_featured', 1)->where('status','active')->get()->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->translation?->name ?? 'N/A',
                    'image' => $category->service_category_image_url ?? null,
                    'is_featured' => $category->is_featured ? true : false
                ];
            });
            $subscriptions = UserSubscription::with([
                    'user.serviceCategories.translations', 
                    'user.professionalAvailability'
                ])
                ->where('status', 'active')
                ->get();

            $subscriptions = $subscriptions->sortBy(function ($sub) {
                $planSlug = $sub->plan->plan_slug ?? 'basic_plan';

                return match ($planSlug) {
                    'gold_plan'   => 1,
                    'silver_plan' => 2,
                    default       => 3, // basic or others
                };
            });
            $featuredProfessionals = $subscriptions->map(function ($sub) use ($language, $user) {
                $proUser = $sub->user;
                $plan = $sub->plan;
                if (!$proUser) {
                        // Skip if user relation is missing
                        return null;
                }

                $professions = $proUser->serviceCategories
                    ->map(function ($cat) use ($language) {
                        return $cat->translations
                            ->firstWhere('locale', $language)?->name;
                    })
                    ->filter()
                    ->values();

                return [
                    'id'           => $proUser->id,
                    'name'         => $proUser->name ?? '',
                    'profession'   => $professions,
                    'avg_rating'   => getAverageRatingOfProfessional($proUser->id),
                    'availability' => isProfessionalAvailableToday($proUser),
                    'price'        => number_format($proUser->price ?? 0, 2),
                    'currency'     => $sub->plan_details['currency'] ?? config('constant.currency','CHF'),
                    'price_type'   => $proUser->price_type ?? 'hourly',
                    'profile_image'    => $proUser->profile_image_url
                                        ?? asset("uploads/users/{$proUser->id}.jpg"),         
                    'fav_status'   => $user ? ($user->favoriteProfessional->contains($proUser->id) ? '1' : '0') : '0',     
                    'plan_name'     => $plan?->translate($language)?->name 
                            ?? trans('cruds.plan_types.basic'),
                    'plan_slug'     => $plan?->plan_slug ?? 'basic_plan', 
                ];
            })
            ->filter()
            ->values()
            ->take(6)
            ->toArray();

            $experts = User::whereHas('roles', function ($q) {
                $q->where('id', config('constant.roles.professional'));
            })
            ->when($cityId, fn($q) => $q->where('city_id', $cityId))
            ->where('is_approved', 1)
            ->where('status', 'active')
            ->where('is_ban', 0)
            ->with([
                'roles',
                'favoriteProfessional',
                'serviceCategories.translations',
                'professionalAvailability'
            ])
            ->get();

            $expertsNearYou = $experts->map(function ($expert) use ($user, $language) {
                $professions = $expert->serviceCategories
                    ->map(function ($cat) use ($language) {
                        return $cat->translations
                            ->firstWhere('locale', $language)?->name;
                    })
                    ->filter()
                    ->values();
                $plan = $expert->activeSubscription?->plan;
                return [
                    'id'            => $expert->id,
                    'uuid'          => $expert->uuid,
                    'profile_image' => $expert->profile_image_url ?? null,
                    'availability'  => isProfessionalAvailableToday($expert),
                    'fav_status'    => $user 
                                        ? ($user->favoriteProfessional->contains($expert->id) ? '1' : '0') 
                                        : '0',
                    'name'          => $expert->name,
                    'profession'    => $professions,
                    'price'         => $expert->price,
                    'price_type'    => $expert->price_type,
                    'currency'      => config('constant.currency','CHF'),
                    'avg_rating'    => getAverageRatingOfProfessional($expert->id),
                    'plan_name'     => $plan?->translate($language)?->name 
                            ?? trans('cruds.plan_types.basic'),
                    'plan_slug'     => $plan?->plan_slug ?? 'basic_plan',
                ];
            })->take(6)
            ->values()
            ->toArray();

            $offersQuery = Offer::with('uploads')
            ->orderBy('id', 'desc') // latest offers first
            ->take(4);
            $offers = $offersQuery->get()->map(function ($offer) use ($language) {
                $specialityIds = $offer->speciality_ids;

                $specialities = DB::table('service_category_translations')
                    ->whereIn('service_category_id', $specialityIds)
                    ->where('locale', $language)
                    ->select('service_category_id as id', 'name')
                    ->get();

                return [
                    'id' => $offer->id,
                    'uuid' => $offer->uuid,
                    'professional_id' => $offer->user_id,
                    'status' => $offer->status,
                    'start_date' => $offer->start_date,
                    'end_date' => $offer->end_date,
                    'discount' => $offer->discount,
                    'discount_type' => $offer->discount_type,
                    'specialities' => $specialities,
                    'file' => $offer->uploads ? $offer->uploads->map(function ($upload) {
                        return [
                            'id' => $upload->id,
                            'path' => $upload->file_path,
                            'url' => $upload->file_url,
                            'original_file_name' => $upload->original_file_name,
                            'type' => $upload->type,
                            'extension' => $upload->extension,
                        ];
                    }) : [],
                ];
            });
            $ads = Advertisement::with('uploads')
                ->where('status', 'active')
                ->orderBy('id', 'desc') // latest offers first
                ->take(4)
                ->get()
                ->map(function ($ad) use ($language) {
                // Get translation in current language
                $translation = $ad->translations->firstWhere('locale', $language);
                return [
                    'id' => $ad->id,
                    'title' => $translation->name ?? $ad->name ?? null,  // fallback to default name
                    'start_date' => optional($ad->start_date)->format('Y-m-d'),
                    'end_date' => optional($ad->end_date)->format('Y-m-d'),
                    'weblink' => $ad->web_link,
                    'ad_image' => $ad->advertisement_image_url,
                ];
            });
 
            return [
                'special_offer'         => $offers,
                'service_categories' => $serviceCategories,
                'featured_professional' => $featuredProfessionals,
                'experts_near_you' => $expertsNearYou ?? [],
                'advertisement'         => $ads,
            ];
        }catch (\Throwable $th) {
            // dd($th);
            return $this->apiError(trans('messages.error_message'), 500);
        }
    }

    public function weeklyBookings(Request $request){
        try{
            $authUser = $request->user('sanctum');
            if (!$authUser) {
                return $this->apiError('Unauthorized', 'Unauthorized', [], 401);
            }
            // $role_id = $authUser->roles->first()->id ?? null;
            // if (!$role_id || $authUser->roles->first()->name !== 'professional') {
            //     return $this->apiError(trans('messages.only_professional_access'));
            // }
            $weekStart = $request->get('week_start', Carbon::now()->startOfWeek()->toDateString());
            $start = Carbon::parse($weekStart)->startOfWeek();
            $end = (clone $start)->endOfWeek();

            $bookings = DB::table('bookings')
                ->selectRaw('DATE(booking_date) as date, COUNT(*) as total')
                ->where('professional_id', $authUser->id) 
                ->whereBetween('booking_date', [$start, $end])
                ->groupBy('date')
                ->pluck('total', 'date');

            $xAxis = [];  // weeks
            $yAxis = [];  // bookings
            foreach (range(0, 6) as $i) {
                $date = $start->copy()->addDays($i);
                $xAxis[] = $date->format('D');
                $yAxis[] = $bookings[$date->toDateString()] ?? 0;
            }
            $totalWeeklyBookings = array_sum($yAxis);
            $data = [
                'week_start' => $start->toDateString(),
                'week_end' => $end->toDateString(),
                'x_axis' => $xAxis,
                'y_axis' => $yAxis,
                'total_weekly_bookings' => $totalWeeklyBookings,
                'navigation' => [
                    'previous_week' => $start->copy()->subWeek()->toDateString(),
                    'next_week' => $start->copy()->addWeek()->toDateString(),
                ]
            ];

            return $this->apiSuccess($data);
        }
        catch (\Throwable $th) {
            // dd($th);
            return $this->apiError(trans('messages.error_message'), 500);
        }
    }

    public function featuredProfessionalsWithFilter(Request $request)
    {
        // dd("test");
        try {
            $authUser = $request->user('sanctum');
            // if (!$authUser) {
            //     return $this->apiError('Unauthorized', 'Unauthorized', [], 401);
            // }

            $language = $authUser->language ?? $request->header('Accept-Language') ?? app()->getLocale();

            $priceType    = $request->get('price_type');
            $minRating    = $request->get('min_rating');
            $statusParam  = $request->get('status');
            $selectedDate = $request->has('selected_date');

            // Handle availability filter
            if ($selectedDate || $statusParam) {
                try {
                    $date = $selectedDate
                        ? Carbon::createFromFormat('d-m-Y', $request->get('selected_date'))
                        : now();
                    $selectedDay = strtolower($date->format('l'));
                } catch (\Exception $e) {
                    return $this->apiError('Invalid date format. Use d-m-Y.', 422);
                }

                $status = ($statusParam === 'available') ? 'on' : 'off';
            } else {
                $selectedDay = null;
                $status = null;
            }

            // Get only active subscriptions = featured professionals
            $subscriptions = UserSubscription::with([
                    'user.serviceCategories.translations',
                    'user.professionalAvailability',
                    'user.roles',
                    'user.favoriteProfessional',
                    'user.receivedReviews',
                    'plan.translations',
                ])
                ->where('status', 'active')
                ->whereHas('user', function ($q) use ($priceType, $minRating, $selectedDay, $status) {
                    $q
                    // ->where('city_id', $authUser->city_id)
                    ->where('is_approved', 1)
                    ->where('is_ban', 0)
                    ->whereHas('roles', function ($qr) {
                        $qr->where('id', config('constant.roles.professional'));
                    });

                    if (!empty($priceType) && in_array($priceType, ['hourly', 'daily'])) {
                        $q->where('price_type', $priceType);
                    }
                    if (!empty($minRating)) {
                        $q->whereHas('receivedReviews', function ($r) use ($minRating) {
                            // $r->selectRaw('avg(rating) as avg_rating')
                            // ->havingRaw('avg_rating >= ?', [$minRating]);
                            $r->select('reviewed_id')
                            ->groupBy('reviewed_id')
                            ->havingRaw('AVG(rating) >= ?', [$minRating]);
                        });
                    }

                    if ($selectedDay && $status) {
                        $q->where(function ($q) use ($selectedDay, $status) {
                            if($status == "on"){
                                // Case 1: Users with matching availability
                                $q->whereHas('professionalAvailability', function ($a) use ($selectedDay, $status) {
                                    $a->where("available_days_slot->{$selectedDay}->status", $status);
                                })
                                // Case 2: Users with no availability record at all
                                ->orWhereDoesntHave('professionalAvailability');
                            } else {
                                $q->whereHas('professionalAvailability', function ($a) use ($selectedDay, $status) {
                                    $a->where("available_days_slot->{$selectedDay}->status", $status);
                                });
                            }
                        });
                    }
                })
                ->whereHas('plan', function ($p) {
                    // Ensure plan relation exists
                    $p->whereNotNull('plan_slug');
                })
                ->join('plans', 'user_subscriptions.plan_id', '=', 'plans.id')
                ->orderByRaw("FIELD(plans.plan_slug, 'gold_plan', 'silver_plan', 'basic_plan')")
                ->select('user_subscriptions.*')
                ->paginate(10);

                // printr($subscriptions);

            // Transform output
            $featuredProfessionals = $subscriptions->getCollection()->map(function ($sub) use ($authUser, $language) {
                $proUser = $sub->user;
                $plan    = $sub->plan;
                $professions = $proUser->serviceCategories
                    ->map(function ($cat) use ($language) {
                        return $cat->translations->firstWhere('locale', $language)?->name;
                    })
                    ->filter()
                    ->values();
                $planName = $plan?->translate($language)?->name ?? trans('cruds.plan_types.basic');
                return [
                    'id'            => $proUser->id,
                    'uuid'          => $proUser->uuid,
                    'name'          => $proUser->name ?? '',
                    'specialty'    => $professions,
                    'avg_rating'    => round(getAverageRatingOfProfessional($proUser->id), 1),
                    'availability'  => isProfessionalAvailableToday($proUser),
                    'price'         => number_format($proUser->price ?? 0, 2),
                    'currency'      => $sub->plan_details['currency'] ?? config('constant.currency','CHF'),
                    'price_type'    => $proUser->price_type ?? 'hourly',
                    'profile_image'     => $proUser->profile_image_url
                                        ?? asset("uploads/users/{$proUser->id}.jpg"),
                    'fav_status'    => $authUser ? ($authUser->favoriteProfessional()->where('professional_id', $proUser->id)->exists() ? '1' : '0') : '0',
                    'plan_name'     => $planName,
                    'plan_slug'     => $plan?->plan_slug ?? 'basic_plan',
                ];
            });

            // Replace paginator collection with transformed data
            $subscriptions->setCollection($featuredProfessionals);

            return $this->apiSuccess([
                'featured_professional' => $subscriptions->items(),
                'pagination' => [
                    'total'        => $subscriptions->total(),
                    'per_page'     => $subscriptions->perPage(),
                    'current_page' => $subscriptions->currentPage(),
                    'last_page'    => $subscriptions->lastPage(),
                ]
            ]);

        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'), 500);
        }
    }

    public function expertsNearYouFilter(Request $request)
    {
        try {
            $authUser = request()->user('sanctum');
            // if (!$authUser) {
            //     return $this->apiError('Unauthorized', 'Unauthorized', [], 401);
            // }
            if ($authUser) {
                $cityId = $authUser->city_id;
                $language = $authUser->language ?? app()->getLocale();
            } else {
                $cityName = $request->get('city_name'); // required for guests
                $city = City::where('title',$cityName)->first();
                
                if (!$city) {
                    return $this->apiError('City not found', 404);
                }
                $cityId = $city->id;
                $language = $request->header('Accept-Language') ?? app()->getLocale();
            }
            $priceType    = $request->get('price_type');
            $minRating    = $request->get('min_rating');
            $statusParam  = $request->get('status');
            $selectedDate = $request->has('selected_date');

            // Determine selected day if filters provided
            if ($selectedDate || $statusParam) {
                try {
                    $date = $selectedDate
                        ? Carbon::createFromFormat('d-m-Y', $request->get('selected_date'))
                        : now();
                    $selectedDay = strtolower($date->format('l'));
                } catch (\Exception $e) {
                    return $this->apiError('Invalid date format. Use d-m-Y.', 422);
                }

                $status = ($statusParam === 'available') ? 'on' : 'off';
            } else {
                $selectedDay = null;
                $status = null;
            }

            $expertsQuery = User::whereHas('roles', function ($q) {
                    $q->where('id', config('constant.roles.professional'));
                })
                ->where('users.city_id', $cityId)
                ->where('users.is_approved', 1)
                ->where('users.is_ban', 0)
                ->with([
                    'roles',
                    'favoriteProfessional',
                    'serviceCategories.translation',
                    'professionalAvailability',
                    'activeSubscription.plan'
                ])
                ->withCount('receivedReviews')
                ->withAvg('receivedReviews', 'rating')
                ->leftJoin('user_subscriptions as s', function ($join) {
                    $join->on('users.id', '=', 's.user_id')
                        ->where('s.status', '=', 'active');
                })
                ->leftJoin('plans as p', 's.plan_id', '=', 'p.id')
                ->orderByRaw("
                    CASE
                        WHEN p.plan_slug = 'gold_plan' THEN 1
                        WHEN p.plan_slug = 'silver_plan' THEN 2
                        ELSE 3
                    END
                ");

            if ($authUser) {
                $expertsQuery->where('users.id', '!=', $authUser->id);
            } 

            // Apply filters
            if (!empty($priceType) && in_array($priceType, ['hourly', 'daily'])) {
                $expertsQuery->where('price_type', $priceType);
            }

            if (!empty($minRating)) {
                $expertsQuery->having('received_reviews_avg_rating', '>=', $minRating);
            }

            if ($selectedDay && $status) {
                $expertsQuery->whereHas('professionalAvailability', function ($q) use ($selectedDay, $status) {
                    $q->where("available_days_slot->{$selectedDay}->status", $status);
                });
            }

            // Get paginated results
            $experts = $expertsQuery->paginate(10);

            // Format experts
            $expertsNearYou = $experts->map(function ($expert) use ($authUser, $language) {
                $professions = $expert->serviceCategories
                    ->map(function ($cat) use ($language) {
                        return $cat->translations->firstWhere('locale', $language)?->name;
                    })
                    ->filter()
                    ->values();
                $plan = $expert->activeSubscription?->plan;
                return [
                    'id'            => $expert->id,
                    'uuid'          => $expert->uuid,
                    'name'          => $expert->name,
                    'profile_image' => $expert->profile_image_url ?? null,
                    'price'         => $expert->price,
                    'price_type'    => $expert->price_type,
                    'avg_rating'    => round($expert->received_reviews_avg_rating ?? 0, 1),
                    'review_count'  => $expert->received_reviews_count,
                    'fav_status'    => $authUser ? ($authUser->favoriteProfessional()->where('professional_id', $expert->id)->exists() ? '1' : '0') : '0',
                    'specialty'     => $professions ?? [],
                    'availability'  => isProfessionalAvailableToday($expert), 
                    'plan_name'     => $plan?->translate($language)?->name ?? trans('cruds.plan_types.basic'),
                    'plan_slug'     => $expert->activeSubscription->plan->plan_slug ?? 'basic_plan',
                ];
            });

            return $this->apiSuccess([
                'experts_near_you' => $expertsNearYou,
                'pagination' => [
                    'total'        => $experts->total(),
                    'per_page'     => $experts->perPage(),
                    'current_page' => $experts->currentPage(),
                    'last_page'    => $experts->lastPage(),
                ]
            ]);
        } catch (\Throwable $th) {
            // dd($th);
            return $this->apiError(trans('messages.error_message'), 500);
        }
    }

    public function expertsNearYouAutocompletebyName(Request $request) // search professionals
    {
        try {
            $authUser = request()->user('sanctum');
            $search = $request->get('search');

            $expertsQuery = User::whereHas('roles', function ($q) {
                $q->where('id', config('constant.roles.professional'));
            })
                ->where('users.is_approved', 1)
                ->where('users.is_ban', 0)
                ->with(['roles', 'favoriteProfessional', 'serviceCategories.translation', 'city','activeSubscription.plan']);
            
            if ($authUser) {
               $expertsQuery->where('users.id', '!=', $authUser->id);
            }

            // Apply search filters if provided
            if (!empty($search)) {
                // print_r($search);

                $expertsQuery->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhereHas('serviceCategories.translation', function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('city', function ($q) use ($search) {
                            $q->where('title', 'like', "%{$search}%");
                        })
                        // ->orWhere('location', 'like', "%{$search}%")
                    ;
                });
            }
            $expertsQuery
                ->leftJoin('user_subscriptions as s', function ($join) {
                    $join->on('users.id', '=', 's.user_id')
                        ->where('s.status', '=', 'active');
                })
                ->leftJoin('plans as p', 's.plan_id', '=', 'p.id')
                ->orderByRaw("
                    CASE
                        WHEN p.plan_slug = 'gold_plan' THEN 1
                        WHEN p.plan_slug = 'silver_plan' THEN 2
                        ELSE 3
                    END
                ")
                ->select('users.*');
            $experts = $expertsQuery->paginate(10);

            // Transform paginated results
            $experts->getCollection()->transform(function ($expert) use ($authUser) {
                $language = $authUser->language ?? app()->getLocale();
                $professions =  $expert->serviceCategories
                    ->map(function ($cat) use ($language) {
                        return $cat->translations
                            ->firstWhere('locale', $language)?->name;
                    })
                    ->filter()
                    ->values();
                $plan = $expert->activeSubscription?->plan;
                return [
                    'id'            => $expert->id,
                    'uuid'          => $expert->uuid,
                    'profile_image' => $expert->profile_image ?? null,
                    'availability'  => isProfessionalAvailableToday($expert), 
                    'fav_status'    => $authUser
                                    ? ($authUser->favoriteProfessional()
                                        ->where('professional_id', $expert->id)
                                        ->exists() ? '1' : '0')
                                    : '0', // default 0 for guests
                    'name'          => $expert->name,
                    'specialty'     => $professions ?? 'N/A',
                    'price'         => $expert->price,
                    'price_type'    => $expert->price_type,
                    'avg_rating'    => getAverageRatingOfProfessional($expert->id),
                    'plan_name'     => $plan?->translate($language)?->name ?? trans('cruds.plan_types.basic'),
                    'plan_slug'     => $expert->activeSubscription->plan->plan_slug ?? 'basic_plan',
                ];
            });

            return $this->apiSuccess($experts);
        } catch (\Throwable $th) {
            // dd($th);
            return $this->apiError(trans('messages.error_message'), 500);
        }
    }

    public function professionalProfile(Request $request, $professionalId)
    {
        try {

            // For record the view
            $authUser = request()->user('sanctum');
            $isFavourite = false;
            if ($authUser) {
                $isFavourite = $authUser->favoriteProfessional()->where('professional_id', $professionalId)->exists();
            }

            $professionalDetails = User::whereHas('roles', function ($q) {
                $q->where('id', config('constant.roles.professional'));
            })
                ->where('is_approved', 1)
                ->where('status', 'active')
                ->where('is_ban', 0)
                ->where('id', $professionalId)
                ->with('roles', 'favoriteProfessional', 'serviceCategories.translation', 'profileImage', 'portfolios', 'country', 'state', 'city','activeSubscription.plan.translations')->firstOrFail();

            $language = request()->header('Accept-Language', app()->getLocale());
            $plan     = $professionalDetails->activeSubscription?->plan;
            $userData = [
                'id'       => $professionalDetails->id,
                'name'     => $professionalDetails->name,
                'image'    => $professionalDetails->profile_image_url, // null-safe
                'service' => $professionalDetails->serviceCategories->map(fn($cat) => $cat->translations->firstWhere('locale', $language)?->name ?? 'N/A')->toArray(),
                'experience' => $professionalDetails->experience ?? 'N/A',
                'country'  => $professionalDetails->country?->name,
                'state'    => $professionalDetails->state?->title,
                'city'     => $professionalDetails->city?->title,
                'contact_reveal'     => $professionalDetails->contact_reveal ?? 1,
                'phone' => $professionalDetails->phone,
                'price' => $professionalDetails->price,
                'price_type' => $professionalDetails->price_type,
                'plan_name' => $plan?->translate($language)?->name ?? trans('cruds.plan_types.basic'),
                'plan_slug' => $professionalDetails->activeSubscription->plan->plan_slug ?? 'basic_plan',
                'is_professional_favourite' => $isFavourite,
                // 'avg_rating' => round($professionalDetails->reviews->avg('rating'), 1),
                'avg_rating' => getAverageRatingOfProfessional($professionalDetails->id),
                'about' => $professionalDetails->about,
                'portfolio' => $professionalDetails->portfolios->take(4)->map(fn($portfolio) => [
                    'id'          => $portfolio->id,
                    'portfolio_url'   => $portfolio->file_url,
                    'description' => $portfolio->uploads_description,
                ])->toArray(),
                'reviews' => $professionalDetails->receivedReviews->map(fn($review) => [
                    'id'            => $review->id,
                    'reviewer_id'   => $review->reviewer?->id,
                    'reviewer_name' => $review->reviewer?->name,
                    'review_date'   => $review->created_at->format('d M Y'),
                    'reviewer_image'=> $review->reviewer?->profileImage?->file_url,
                    'rating'        => $review->rating,
                    'review'        => $review->review,
                ])->toArray(),

            ];

            // For record the view
            $professionalId = $professionalDetails->id;
            $ip = request()->ip();

            if ($authUser) {
                ProfileView::updateOrCreate(
                    ['customer_id'     => $authUser->id, 'professional_id' => $professionalId,],
                    ['ip_address'      => $ip,]
                );
            } else {
                ProfileView::updateOrCreate(
                    ['ip_address'      => $ip, 'professional_id' => $professionalId, 'customer_id'     => null,],
                    ['ip_address'      => $ip,]
                );
            }

            return $this->apiSuccess(['professional_profile'=>$userData]);
        } catch (\Throwable $th) {
            // dd($th);
            return $this->apiError(trans('messages.error_message'), 500);
        }
    }

    public function professionalPortfolio($professionalId){
        try{
            $customer = request()->user('sanctum');
            $isCustomer = $customer->roles()->where('name', 'Customer')->exists();
            if (!$isCustomer) {
                return $this->apiError(trans('messages.customer_can_view_professional'), 'customer_can_view_professional_details', [], 403);
            }
            $professionalDetails = User::whereHas('roles', function ($q) {
                $q->where('id', config('constant.roles.professional'));
            })
            ->where('is_approved', 1)
            ->where('status', 'active')
            ->where('is_ban', 0)
            ->where('id', $professionalId)
            ->with('portfolios')->firstOrFail();

            $userData = [
                'portfolio' => $professionalDetails->portfolios->map(fn($portfolio) => [
                    'id'          => $portfolio->id,
                    'portfolio_url'   => $portfolio->file_url,
                    'description' => $portfolio->uploads_description,
                ])->toArray(),
            ];
            return $this->apiSuccess($userData);
        }
        catch (\Throwable $th) {
            // dd($th);
            return $this->apiError(trans('messages.error_message'), 500);
        }
    }

    // Content APIs
    public function aboutUs()
    {
        $aboutSetting = Setting::where('key', 'site_about')->first();

        if (!$aboutSetting) {
            return $this->apiError('About us not found', 'about_us_not_found', [], 404);
        }

        $aboutPdf = $aboutSetting->pdfUrl;
        return $this->apiSuccess(['about_us'=>$aboutPdf ? $aboutPdf : asset(config('constant.default.site_about'))]);
    }

    public function getPolicyDocuments()
    {
        try {
            $language = request()->header('Accept-Language', config('app.locale'));
            $documents = [];

            // Privacy Policy
            $privacyPolicy = Setting::where('key', 'site_privacy_policy_'.$language)->first();
            $documents['privacy_policy'] = $privacyPolicy && $privacyPolicy->pdfUrl
                ? $privacyPolicy->pdfUrl
                : asset(config('constant.default.site_privacy_policy'));

            // Terms & Conditions
            $termsConditions = Setting::where('key', 'site_term_and_condition_'.$language)->first();
            $documents['terms_conditions'] = $termsConditions && $termsConditions->pdfUrl
                ? $termsConditions->pdfUrl
                : asset(config('constant.default.site_term_and_condition'));

            return $this->apiSuccess($documents);

        } catch (\Throwable $e) {
            // dd($e);
            return $this->apiError('Error retrieving documents', 'server_error', [], 500);
        }
    }

    public function faq()
    {
           try {
        $locale = app()->getLocale();
        $faqs = Faq::with(['translation' => function ($query) use ($locale) {
            $query->where('locale', $locale);
        }])->get()->map(function ($faq) {
            return [
                'id'       => $faq->id,
                'uuid'     => $faq->uuid,
                'question' => $faq->translation?->question ?? 'N/A',
                'answer'   => $faq->translation?->answer ?? 'N/A',
            ];
        });
        if (!$faqs) {
            return $this->apiError('Faq not found', 'faq_not_found', [], 404);
        }
        return $this->apiSuccess(['faqs'=>$faqs]);
         } catch (\Throwable $th) {
            // dd($th);
            return $this->apiError(trans('messages.error_message'), 500);
        }
    }

    public function getAuthenticatedUser(Request $request){
        try {
            // dd($request->user());
            $authUser = request()->user('sanctum');
            return $this->apiSuccess($authUser);
        }
        catch(\throwable $th){
            // dd($th);
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function getProfessionalAvailability(Request $request, $id)
    {
        try {

            $validated = $request->validate([
                'selected_data' => 'required|date_format:d-m-Y',
            ],[],[
                'selected_data' => trans('cruds.api.selected_data'),
            ]);

            $date = Carbon::createFromFormat('d-m-Y', $validated['selected_data']);
            $dayName = strtolower($date->format('l'));

            $availability = ProfessionalAvailability::select('available_days_slot')
                ->where('user_id', $id)
                ->first();

            if ($availability) {
                $slots = $availability->available_days_slot;
            } else {
                $slots = config('constant.default_time_slot');
            }

            if (!isset($slots[$dayName]) || !isset($slots[$dayName]['status']) ||  strtolower($slots[$dayName]['status']) !== 'on') {
                return response()->json([
                    'status' => false,
                    'message' => "Professional is not available on {$dayName}.",
                    'data' => null
                ], 404);
            }

            // Parse times
            $startTime = Carbon::parse($slots[$dayName]['start_time']);
            $endTime = Carbon::parse($slots[$dayName]['end_time']);

            if ($startTime->gte($endTime)) {
                return response()->json([
                    'status' => false,
                    'message' => "Invalid time range for {$dayName}.",
                    'data' => null
                ], 422);
            }

            // Generate 1-hour intervals
            $intervals = [];
            $current = $startTime->copy();

            while ($current->lt($endTime)) {
                $next = $current->copy()->addHour();
                if ($next->gt($endTime)) {
                    break;
                }

                $intervals[] = $current->format('H:i') . '-' . $next->format('H:i');
                $current = $next;
            }

            return $this->apiSuccess(['time_slots' => $intervals]);
        } catch (\Throwable $th) {
            return $this->apiError($th->getMessage());
        }
    }


    public function getSpecialOffers(Request $request, $id = null)
    {
        try {
            $locale = app()->getLocale();

            // Fetch offers
            $offersQuery = Offer::with('uploads');

            if ($id) {
                $offersQuery->where('id', $id);
            }

            $offers = $offersQuery->get()->map(function ($offer) use ($locale) {
                $specialityIds = $offer->speciality_ids;

                $specialities = DB::table('service_category_translations')
                    ->whereIn('service_category_id', $specialityIds)
                    ->where('locale', $locale)
                    ->select('service_category_id as id', 'name')
                    ->get();

                return [
                    'id' => $offer->id,
                    'uuid' => $offer->uuid,
                    'professional_id' => $offer->user_id,
                    'status' => $offer->status,
                    'start_date' => $offer->start_date,
                    'end_date' => $offer->end_date,
                    'discount' => $offer->discount,
                    'discount_type' => $offer->discount_type,
                    'specialities' => $specialities,
                    'file' => $offer->uploads ? $offer->uploads->map(function ($upload) {
                        return [
                            'id' => $upload->id,
                            'path' => $upload->file_path,
                            'url' => $upload->file_url,
                            'original_file_name' => $upload->original_file_name,
                            'type' => $upload->type,
                            'extension' => $upload->extension,
                        ];
                    }) : [],
                ];
            });

            if ($id) {
                if ($offers->isEmpty()) {
                     return $this->apiError(trans('messages.error_message'));
                }
                 return $this->apiSuccess($offers->first());
            }

            return $this->apiSuccess($offers);

        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function getAdvertisements(Request $request, $id = null)
    {
        try {
            $locale = app()->getLocale();

            // Fetch ads
            $addQuery = Advertisement::with('uploads')->where('status','active');

            if ($id) {
                $addQuery->where('id', $id);
            }

            $ads = $addQuery->get()->map(function ($ads) use ($locale) {
                $translation = $ads->translations->firstWhere('locale', $locale);
                return [
                    'id' => $ads->id,
                    'uuid' => $ads->uuid,
                    'title' => $translation->name ?? $ads->name ?? null,
                    'status' => $ads->status,
                    'start_date' => optional($ads->start_date)->format('Y-m-d'),
                    'end_date' => optional($ads->end_date)->format('Y-m-d'),
                    'web_link' => $ads->web_link,
                    'ad_image' => $ads->advertisement_image_url,
                ];
            });

            if ($id) {
                if ($ads->isEmpty()) {
                     return $this->apiError(trans('messages.error_message'));
                }
                 return $this->apiSuccess($ads->first());
            }

            return $this->apiSuccess(['advertisements'=>$ads]);

        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function deleteAccount(Request $request){
        try {
            $authUser = request()->user('sanctum');
            if (!$authUser) {
                return $this->apiError(trans('messages.account_not_found'));
            }
            $authUser->serviceCategories()->detach();
            $authUser->roles()->detach();                                  
            $authUser->givenReviews()->delete();                 
            $authUser->notifications()->delete();                
            $authUser->favoriteProfessional()->delete();                          
            $authUser->conversations()->delete();               
            DB::table('conversation_participants')->where('user_id', $authUser->id)->delete();

            $authUser->delete();
            return $this->apiSuccess(trans('messages.account_delete'));
        }
        catch(\throwable $th){
            // dd($th);
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function getTicketSupport(Request $request){
        try {
            $email = getSetting('support_email') ?? '';
            $phone = getSetting('support_contact') ?? '';
            $user = $request->user('sanctum');
            if (!$user) {
                // return $this->apiError(trans('messages.account_not_found'));
                 return $this->apiSuccess([
                    'email'         => $email,
                    'phone'         => $phone,
                    'has_unread'    => false,
                    'unread_count'  => 0,
                ]);
            }
            $userId = $user->id;
            
            $hasUnread = TicketMessage::whereHas('ticket', function ($q) use ($userId) {
                $q->where('user_id', $userId)
                 ->where('status', '!=', 'closed');
            })
            ->where('user_id', '!=', $userId)   // message from admin
            ->whereNull('read_by_user_at')      // unread
            ->exists();

            $unreadCount = TicketMessage::whereHas('ticket', function ($q) use ($userId) {
                $q->where('user_id', $userId)
                 ->where('status', '!=', 'closed');
            })
            ->where('user_id', '!=', $userId)   // message from admin
            ->whereNull('read_by_user_at')      // unread
            ->count();

            return $this->apiSuccess([
                'email'=>$email, 
                'phone'=>$phone, 
                'has_unread' => $hasUnread, 
                'unread_count' => $unreadCount
            ]);
        }
        catch (\Throwable $th) {
            // dd($th);
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function ticketMessage(Request $request){
        try {
            $authUser = request()->user('sanctum');
            if (!$authUser) {
                return $this->apiError(trans('messages.account_not_found'));
            }
            $validator = Validator::make(
                $request->all(),
                [
                    'message' => 'required|string|max:2000',
                    'message_type' => 'nullable|in:text,image,video,document',
                    'ticket_id' => 'nullable|exists:tickets,id',
                ],
                [],
                [   
                    'message' => trans('cruds.api.message')
                ]
            );

            if ($validator->fails()) {
                return $this->apiError($validator->errors()->first());
            }
            if ($request->ticket_id) {
                $ticket = Ticket::find($request->ticket_id);
                if (!$ticket) {
                    return $this->apiError(trans('messages.ticket_not_found'));
                }

                // Reopen if closed
                if ($ticket->status === 'closed') {
                    return $this->apiError(trans('messages.ticket_closed'));
                }

            } else {
                $ticket = Ticket::create([
                    'user_id'       => $authUser->id,
                    'ticket_number' => generateTicketNumber(),
                    'created_date'  => now(),
                    'status'        => 'open',
                ]);
            }
            $ticketMessage = TicketMessage ::create([
                'ticket_id'   => $ticket->id,
                'user_id'     => $authUser->id,
                'message'     => $request->message,
                'message_type'=> $request->message_type ?? 'text',
            ]);

            if (getSetting('support_email')) {
                Mail::to(getSetting('support_email'))
                    ->send(new TicketSuportMail($ticketMessage, $authUser, $request->message));
            }
            
            return $this->apiSuccess([
                'ticket_id'     => $ticket->id,
                'ticket_number' => $ticket->ticket_number,
                'message_id'    => $ticketMessage->id,],
                trans('messages.messageSubmitted'));
            
        } catch (\Throwable $th) {
            // dd($th);
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function ticketList(Request $request)
    {
        try {
            $user = $request->user('sanctum');  // authenticated user

            if (!$user) {
                return $this->apiError(trans('messages.account_not_found'));
            }

            // Validate status if passed
            $validator = Validator::make(
                $request->all(),
                [
                    'nullable|in:' . implode(',', array_keys(config('constant.ticket_status'))),
                ]
            );

            if ($validator->fails()) {
                return $this->apiError($validator->errors()->first());
            }

            // Build query
            $query = Ticket::where('user_id', $user->id)
                            // ->orderBy('id', 'desc')
                            ->with(['firstMessage', 'user:id,name,email'])
                            ->withCount(['ticketMessages as unread_admin_messages_count' => function($q) use ($user) {
                                $q->where('user_id', '!=', $user->id)
                                ->whereNull('read_by_user_at');
                            }])
                            ->withMax('ticketMessages', 'created_at');
            $query->orderByDesc('ticket_messages_max_created_at');

            // Filter by status if provided
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            // Get tickets
            $tickets = $query->paginate(10);

            $mapped = $tickets->getCollection()->map(function($ticket) {
                $firstMessage = optional($ticket->firstMessage)->message;
                // dd($firstMessage);
                return [
                    'id'            => $ticket->id,
                    'uuid'          => $ticket->uuid,
                    'ticket_number' => $ticket->ticket_number,
                    'status'        => __('cruds.ticket_status.' . $ticket->status),
                    'created_date'  => $ticket->created_date,
                    'closed_date'   => $ticket->closed_date,
                    'has_unread'    => $ticket->unread_admin_messages_count > 0,
                    'unread_count'  => $ticket->unread_admin_messages_count,
                    'user' => [
                        'name'  => $ticket->user->name,
                        'email' => $ticket->user->email,
                    ],
                    'initial_message' => $firstMessage 
                    ? Str::limit($firstMessage, 30) 
                    : null,
                ];
            });
            
            $tickets->setCollection($mapped);

            return $this->apiSuccess([
                'tickets' => $tickets,
                'pagination' => [
                    'current_page' => $tickets->currentPage(),
                    'last_page'    => $tickets->lastPage(),
                    'per_page'     => $tickets->perPage(),
                    'total'        => $tickets->total(),
                ],
            ], trans('messages.success'));

        } catch (\Throwable $th) {
            dd($th);
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function ticketDetail(Request $request){
        try {
            $authUser = $request->user('sanctum');
            if (!$authUser) {
                return $this->apiError(trans('messages.account_not_found'));
            }
            $ticket = Ticket::with(['ticketMessages.user:id,name,email', 'ticketMessages.user.profileImage'])
            ->where('uuid', $request->ticket_uuid)
            ->first();
            if (!$ticket) {
                return response()->json([
                    'success' => false,
                    'error'   => 'Ticket not found',
                ], 404);
            }

            TicketMessage::where('ticket_id', $ticket->id)
            ->where('user_id', '!=', $authUser->id)  // messages from admin
            ->whereNull('read_by_user_at')
            ->update(['read_by_user_at' => now()]);

            $messages = $ticket->ticketMessages()
                ->with(['user:id,name,email', 'user.profileImage'])
                ->orderBy('created_at', 'desc') // or 'desc' if you want latest first
                ->paginate(10)
                ->appends(['ticket_uuid' => $request->ticket_uuid]);
                
            $messages->getCollection()->transform(function ($msg) use ($authUser) {
                return [
                    'id'            => $msg->id,
                    'uuid'          => $msg->uuid,
                    'ticket_id'     => $msg->ticket_id,
                    'user_id'       => $msg->user_id,
                    'message'       => $msg->message,
                    'message_type'  => $msg->message_type,
                    'created_at'    => $msg->created_at,
                    'is_read'       => $msg->user_id == $authUser->id ? true : ($msg->read_by_user_at ? true : false),
                    'user' => [
                        'id'                => $msg->user->id,
                        'name'              => $msg->user->name,
                        'email'             => $msg->user->email,
                        'profile_image_url' => $msg->user->profile_image_url,  // ⭐ now it works
                    ],
                ];
            });   
            return response()->json([
                'success' => true,
                'data'    => [
                    'ticket'   => [
                    'id'            => $ticket->id,
                    'uuid'          => $ticket->uuid,
                    'ticket_number' => $ticket->ticket_number,
                    'status'        => $ticket->status,
                    'created_date'  => $ticket->created_date,
                    'closed_date'   => $ticket->closed_date,
                ],
                'messages' => $messages,
                ]
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'error'   => $th->getMessage()
            ], 400);
        }
    }


    
    public function getProfessional(Request $request)
    {
        try {
            $authUser = request()->user('sanctum');
            // if (!$authUser) {
            //     return $this->apiError('Unauthorized', 'Unauthorized', [], 401);
            // }
            if ($authUser) {
                $cityId = $authUser->city_id;
                $language = $authUser->language ?? app()->getLocale();
            } else {
                $cityName = $request->get('city_name'); // required for guests
                $city = City::where('title',$cityName)->first();
                
                if (!$city) {
                    return $this->apiError('City not found', 404);
                }
                $cityId = $city->id;
                $language = $request->header('Accept-Language') ?? app()->getLocale();
            }

            // $priceType    = $request->get('price_type');
            $minRating    = $request->get('min_rating');
            // $statusParam  = $request->get('status');
            // $selectedDate = $request->has('selected_date');
            $isCategoryId   = $request->has('category_id');
            $isCityId   = $request->has('city_id');

            // Determine selected day if filters provided
            // if ($selectedDate || $statusParam) {
            //     try {
            //         $date = $selectedDate
            //             ? Carbon::createFromFormat('d-m-Y', $request->get('selected_date'))
            //             : now();
            //         $selectedDay = strtolower($date->format('l'));
            //     } catch (\Exception $e) {
            //         return $this->apiError('Invalid date format. Use d-m-Y.', 422);
            //     }

            //     $status = ($statusParam === 'available') ? 'on' : 'off';
            // } else {
            //     $selectedDay = null;
            //     $status = null;
            // }

            $professionalsQuery = User::whereHas('roles', function ($q) {
                    $q->where('id', config('constant.roles.professional'));
                })
                // ->where('users.city_id', $cityId)
                ->where('users.is_approved', 1)
                ->where('users.is_ban', 0)
                ->with([
                    'roles',
                    'favoriteProfessional',
                    'serviceCategories.translation',
                    'professionalAvailability',
                    'activeSubscription.plan',
                ])
                ->withCount('receivedReviews')
                ->withAvg('receivedReviews', 'rating')
                ->leftJoin('user_subscriptions as s', function ($join) {
                    $join->on('users.id', '=', 's.user_id')
                        ->where('s.status', '=', 'active');
                })
                ->leftJoin('plans as p', 's.plan_id', '=', 'p.id')
                ->orderByRaw("
                CASE
                WHEN p.plan_slug = 'gold_plan' THEN 1
                WHEN p.plan_slug = 'silver_plan' THEN 2
                ELSE 3
                END
                ");
    

            if (!empty($isCategoryId)) {
                $category_id = $request->category_id;
                $professionalsQuery->whereHas('serviceCategories', function ($q) use ($category_id) {
                    $q->where('service_categories.id', $category_id);
                });
            }
            if (!empty($isCityId)) {
                $city_id = $request->city_id;
                if (!is_array($city_id)) {
                     $city_id = explode(',', $city_id); 
                }

                $professionalsQuery->whereHas('city', function ($q) use ($city_id) {
                    $q->whereIn('cities.id', $city_id);
                });
            }


            if ($authUser) {
                $professionalsQuery->where('users.id', '!=', $authUser->id);
            } 

            // Apply filters
            // if (!empty($priceType) && in_array($priceType, ['hourly', 'daily'])) {
            //     $professionalsQuery->where('price_type', $priceType);
            // }

            if (!empty($minRating)) {
                $professionalsQuery->having('received_reviews_avg_rating', '>=', $minRating);
            }
            
            // if ($selectedDay && $status) {
            //     $professionalsQuery->whereHas('professionalAvailability', function ($q) use ($selectedDay, $status) {
            //         $q->where("available_days_slot->{$selectedDay}->status", $status);
            //     });
            // }

            // Get paginated results
            $professionals = $professionalsQuery->paginate(10);

            // Format experts
            $professionalsNearYou = $professionals->map(function ($professional) use ($authUser, $language) {
                $professions = $professional->serviceCategories
                    ->map(function ($cat) use ($language) {
                        return $cat->translations->firstWhere('locale', $language)?->name;
                    })
                    ->filter()
                    ->values();
                $plan = $professional->activeSubscription?->plan;
                return [
                    'id'            => $professional->id,
                    'uuid'          => $professional->uuid,
                    'name'          => $professional->name,
                    'profile_image' => $professional->profile_image_url ?? null,
                    'price'         => $professional->price,
                    'price_type'    => $professional->price_type,
                    'avg_rating'    => round($professional->received_reviews_avg_rating ?? 0, 1),
                    'review_count'  => $professional->received_reviews_count,
                    'fav_status'    => $authUser ? ($authUser->favoriteProfessional()->where('professional_id', $professional->id)->exists() ? '1' : '0') : '0',
                    'specialty'     => $professions ?? [],
                    'availability'  => isProfessionalAvailableToday($professional), 
                    'plan_name'     => $plan?->translate($language)?->name ?? trans('cruds.plan_types.basic'),
                    'plan_slug'     => $professional->activeSubscription->plan->plan_slug ?? 'basic_plan',
                ];
            });

            return $this->apiSuccess([
                'professionals' => $professionalsNearYou,
                'pagination' => [
                    'total'        => $professionals->total(),
                    'per_page'     => $professionals->perPage(),
                    'current_page' => $professionals->currentPage(),
                    'last_page'    => $professionals->lastPage(),
                ]
            ]);
        } catch (\Throwable $th) {
            // dd($th);
            return $this->apiError(trans('messages.error_message'), 500);
        }
    }


    public function getAllCityList(Request $request)
    {
        try{
            $city = City::select('id','title')->where('status', '1');

            if ($request->has('city') && !empty($request->city)) { 
                $keyword = $request->city;
                $city->where('title', 'LIKE', "%{$keyword}%"); 
            }
            $city->orderBy('title','asc');
         
            $cityList = $city->paginate(25);
            return $this->apiSuccess(['city' => $cityList]);

        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'), 500);
        }
    }


}
