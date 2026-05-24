<?php

namespace App\Domains\Api\Booking\Controllers;


use App\Http\Controllers\APIController;
use App\Domains\Api\Booking\Requests\StoreRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\App;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Domains\Core\User\Models\User;
use App\Domains\Core\Booking\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class BookingController extends APIController
{

    public function createBooking(StoreRequest $request)
    {
        DB::beginTransaction();

        try {
            $bookingData = $request->validated();

            // Forcefully assign customer_id from logged-in user
            $bookingData['customer_id'] = auth()->id();
            $customerName = auth()->user()->name;
            // dd(auth()->id());

            $professional = User::where('id', $bookingData['professional_id'])
                ->whereHas('roles', function ($query) {
                    $query->where('name', 'professional');
                })
                ->first();

            if (!$professional) {
                return $this->apiError(['messages.professional_not_found'], 422);
            }

            $bookingData['uuid'] = Str::uuid();
            $bookingData['professional_data'] = array_merge(
                $request->professional_data,
                $professional->only(['id', 'name', 'email'])
            );

            Booking::create($bookingData);
            sendUserNotification(
                    $bookingData['professional_data']['id'],  
                    'professional_new_booking_request_notification_title',
                    'professional_new_booking_request_notification_body',
                    'professional_booking_request',
                    null,
                    false,
                    ['customer_name' => $customerName,
                      'service'      => $bookingData['professional_data']['service'],
                     'date' => $bookingData['booking_date'],
                     'time' => $bookingData['time_slot']
                    ],
                );
            DB::commit();

            return $this->apiSuccess(['booking' => $bookingData]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return $this->apiError(trans('messages.error_message'), 500);
        }
    }


    public function upcomingBookings(Request $request)
    {
        try {
            $now = Carbon::now();
            $authUser = Auth::user();
            $language = $authUser->language ?? app()->getLocale();
            $startExpr = "STR_TO_DATE(CONCAT(booking_date, ' ', SUBSTRING_INDEX(time_slot, '-', 1)), '%Y-%m-%d %H:%i %p')";
            $endExpr   = "STR_TO_DATE(CONCAT(booking_date, ' ', SUBSTRING_INDEX(time_slot, '-', -1)), '%Y-%m-%d %H:%i %p')";
            $bookingsQuery = Booking::with([
                    'professional.serviceCategories.translation',
                    'professional.profileImage',
                    'professional.activeSubscription.plan.translation' 
                ])
                ->where('customer_id', $authUser->id)
                ->whereNotNull('time_slot')
                ->where(function ($q) use ($now, $startExpr, $endExpr) {
                    $q->whereRaw("$startExpr >= ?", [$now->format('Y-m-d H:i:s')]) // Future bookings
                        ->orWhereRaw("($startExpr <= ? AND $endExpr >= ?)", [
                            $now->format('Y-m-d H:i:s'),
                            $now->format('Y-m-d H:i:s')
                        ]); // Ongoing bookings
                    })
                    ->orderBy('booking_date', 'asc');
                    // ->get();
                
            // Paginate
            $bookings = $bookingsQuery->paginate(5);

            // Format data
            $upcomingBookings = $bookings->map(function ($booking) use ($authUser, $language) {
                $professional = $booking->professional;
                if ($professional) {
                    $professions = $professional->serviceCategories
                        ->map(function ($cat) use ($language) {
                            return $cat->translations->firstWhere('locale', $language)?->name;
                        })
                        ->filter()
                        ->values();
                    $plan = $professional?->activeSubscription?->plan;
                    $planName = $plan?->translate($language)?->name ?? trans('cruds.plan_types.basic');
                    $planSlug = $plan?->plan_slug ?? 'basic_plan';
                    $booking->professional_data = [
                        'id'            => $professional->id,
                        'uuid'          => $professional->uuid ?? '',
                        'name'          => $professional->name,
                        'profile_image' => $professional->profile_image_url ?? null,
                        'price'         => $professional->price ?? '',
                        'price_type'    => $professional->price_type,
                        'avg_rating'    => getAverageRatingOfProfessional($professional->id),
                        'services'      => $professions ?? [],
                        'experience'    => $professional->experience ?? '',
                        'address'       => getFullLocation(
                            $professional->city_id ?? '',
                            $professional->state_id ?? '',
                            $professional->country_id ?? '',
                        ),
                        'plan_name'     => $planName,
                        'plan_slug'     => $planSlug,
                    ];
                } else {
                    if (
                            isset($booking->professional_data['city_id']) &&
                            isset($booking->professional_data['state_id']) &&
                            isset($booking->professional_data['country_id'])
                        ) {
                            $address = getFullLocation(
                                $booking->professional_data['city_id'],
                                $booking->professional_data['state_id'],
                                $booking->professional_data['country_id']
                            );
                        } else {
                            $address = [
                                'city'    => null,
                                'state'   => null,
                                'country' => null,
                            ];
                        }


                    $booking->professional_data = [
                        'id'            => $booking->professional_data['id'] ?? null,
                        'uuid'          => $booking->professional_data['uuid'] ?? null,
                        // 'name'          => trans('messages.professional_not_found'),
                        'name'          => $booking->professional_data['name'] ?? null,
                        'profile_image' => null,
                        'price'         => $booking->professional_data['price'] ?? null,
                        'price_type'    => $booking->professional_data['price_type'] ?? null,
                        'avg_rating'    => $booking->professional_data['rating'] ?? null,
                        'services'      => isset($booking->professional_data['service']) 
                                            ? explode(',', $booking->professional_data['service']) 
                                            : [],
                        'experience'    => $booking->professional_data['experience'] ?? null,
                        'address'       => $address,
                    ];
                }

                unset(
                    $booking->professional,
                    $booking->cancel_by,
                    $booking->cancel_at,
                    $booking->cancel_reason,
                    $booking->created_at,
                    $booking->updated_at,
                    $booking->deleted_at
                );

                return $booking;
            });

            return $this->apiSuccess([
                'upcoming_bookings' => $upcomingBookings,
                'pagination' => [
                    'total'        => $bookings->total(),
                    'per_page'     => $bookings->perPage(),
                    'current_page' => $bookings->currentPage(),
                    'last_page'    => $bookings->lastPage(),
                ]
            ]);

        } catch (\Throwable $e) {
            return $this->apiError(trans('messages.error_message'), 500);
        }
    }


    public function historyBookings(Request $request)
    {
        try {
            $now = Carbon::now();
            $authUser = Auth::user();
            $language = $authUser->language ?? app()->getLocale();

            $bookingsQuery = Booking::with([
                    'professional.serviceCategories.translation',
                    'professional.profileImage',
                ])
                ->where('customer_id', $authUser->id)
                ->whereNotNull('time_slot')
                ->where(function ($q) use ($now) {
                    $q->whereRaw("
                        STR_TO_DATE(CONCAT(booking_date, ' ', SUBSTRING_INDEX(time_slot, '-', -1)), '%Y-%m-%d %H:%i') < ?
                    ", [$now->format('Y-m-d H:i:s')]);
                })
                ->orderByRaw("
                    STR_TO_DATE(CONCAT(booking_date, ' ', SUBSTRING_INDEX(time_slot, '-', -1)), '%Y-%m-%d %H:%i') DESC
                ");

            // Paginate like expertsNearYou
            $bookings = $bookingsQuery->paginate(5);

            // Format data
            $historyBookings = $bookings->map(function ($booking) use ($authUser, $language) {
                $professional = $booking->professional;

                if ($professional) {
                    $professions = $professional->serviceCategories
                        ->map(function ($cat) use ($language) {
                            return $cat->translations->firstWhere('locale', $language)?->name;
                        })
                        ->filter()
                        ->values();
                    $plan = $professional?->activeSubscription?->plan;
                    $planName = $plan?->translate($language)?->name ?? trans('cruds.plan_types.basic');
                    $planSlug = $plan?->plan_slug ?? 'basic_plan';
                    $booking->professional_data = [
                        'id'            => $professional->id,
                        'uuid'          => $professional->uuid,
                        'name'          => $professional->name,
                        'profile_image' => $professional->profile_image_url ?? null,
                        'price'         => $professional->price,
                        'price_type'    => $professional->price_type,
                        'avg_rating'    => getAverageRatingOfProfessional($professional->id),
                        'services'      => $professions ?? [],
                        'experience'    => $professional->experience ?? '',
                        'address'       => getFullLocation(
                            $professional->city_id,
                            $professional->state_id,
                            $professional->country_id
                        ),
                        'is_deleted' => false,
                        'plan_name'     => $planName,
                        'plan_slug'     => $planSlug,
                    ];
                }
                else {
                    $booking->professional_data = [
                        'id'            => $booking->professional_data['id'],
                        'uuid'          => $booking->professional_data['uuid'] ?? '',
                        'name'          => $booking->professional_data['name'],
                        'profile_image' => $professional->profile_image_url ?? null,
                        'price'         => $booking->professional_data['price'] ?? '',
                        'price_type'    => $booking->professional_data['price_type'] ?? '',
                        'avg_rating'    => getAverageRatingOfProfessional($booking->professional_data['id']),
                        'services'      => [],
                        'experience'    => $booking->professional_data['experience'] ?? '',
                        'address'       => getFullLocation(
                            $booking->professional_data['city_id'] ?? '',
                            $booking->professional_data['state_id'] ?? '',
                            $booking->professional_data['country_id'] ?? '',
                        ),
                        'is_deleted' => true
                    ];
                }

                unset(
                    $booking->professional,
                    $booking->cancel_by,
                    $booking->cancel_at,
                    $booking->cancel_reason,
                    $booking->created_at,
                    $booking->updated_at,
                    $booking->deleted_at
                );

                return $booking;
            });

            return $this->apiSuccess([
                'history_bookings' => $historyBookings,
                'pagination' => [
                    'total'        => $bookings->total(),
                    'per_page'     => $bookings->perPage(),
                    'current_page' => $bookings->currentPage(),
                    'last_page'    => $bookings->lastPage(),
                ]
            ]);

        } catch (\Throwable $e) {
            // dd($e);
            return $this->apiError(trans('messages.error_message'), 500);
        }
    }


    public function bookingDetails($id)
    {
        try {
            if (!$id) {
                return $this->apiError(trans('messages.invalid_booking_id'), 'invalid_booking_id', [], 400);
            }

            $authUser = Auth::user();

            $booking = Booking::select([
                    'id', 'uuid', 'customer_id', 'professional_id', 'type', 'booking_date',
                    'time_slot', 'status', 'cancel_by', 'cancel_at', 'cancel_reason'
                ])
                ->with([
                    'professional' => function ($query) {
                        $query->select([
                            'id', 'uuid', 'name', 'email', 'country_code', 'phone', 'about',
                            'experience', 'price', 'price_type', 'country_id', 'city_id', 'state_id',
                            'status', 'language', 'gender'
                        ])
                        ->with([
                            'serviceCategories.translation', // Load services
                        ])
                        ->withCount('receivedReviews')
                        ->withAvg('receivedReviews', 'rating');
                    }
                ])
                ->where('id', $id)
                ->where('customer_id', $authUser->id)
                ->first();

            if (!$booking) {
                return $this->apiError(trans('messages.booking_not_found'), 'booking_not_found', [], 404);
            }

            if ($booking->professional) {
                // Replace IDs with actual address
                $location = getFullLocation(
                    $booking->professional->city_id,
                    $booking->professional->state_id,
                    $booking->professional->country_id
                );

                unset(
                    $booking->professional->city_id,
                    $booking->professional->state_id,
                    $booking->professional->country_id
                );

                $booking->professional->address = $location;

                // Average rating
                $booking->professional->average_rating = round($booking->professional->received_reviews_avg_rating ?? 0, 1);

                // Specialty (same logic as expertsNearYouFilter)
                $language = $authUser->language ?? app()->getLocale();
                $services = $booking->professional->serviceCategories
                    ->map(function ($cat) use ($language) {
                        return $cat->translations->firstWhere('locale', $language)?->name;
                    })
                    ->filter()
                    ->values();

                $booking->professional->services = $services ?? [];

                // Remove serviceCategories from response
                unset($booking->professional->serviceCategories);
                unset($booking->professional->received_reviews_avg_rating);
                $booking->professional->setHidden(['profileImage']);
                $booking->professional->profile_image = $booking->professional->profile_image_url ?? "";
                $plan = $booking->professional->activeSubscription?->plan;
                $planName = $plan?->translate($language)?->name ?? trans('cruds.plan_types.basic');
                $planSlug = $plan?->plan_slug ?? 'basic_plan';

                $booking->professional->plan_name  = $planName;
                $booking->professional->plan_slug  = $planSlug;
                unset($booking->professional->activeSubscription);
            }

            return $this->apiSuccess(['booking_details' => $booking]);

        } catch (\Throwable $e) {
            return $this->apiError(trans('messages.error_message'), 'server_error', [], 500);
        }
    }


    public function changeBookingStatus(Request $request)
    {
        try {
            $user = Auth::user();
            $role = $user->roles()->first();

            // 403 Forbidden — user is not permitted to proceed
            if (!$role) {
                return $this->apiError(trans('messages.no_role_assigned'),'no_role_assigned',[], 403);
            }

            $booking = Booking::find($request->booking_id);

            // 404 Not Found — booking does not exist
            if (!$booking) {
                return $this->apiError(trans('messages.booking_not_found'),'booking_not_found',[], 404);              
            }

            // 409 Conflict — action cannot be performed due to current resource state
            if ($booking->status === 'canceled') {
                return $this->apiError(trans('messages.booking_already_canceled'),'booking_already_canceled',[], 409);
            }

            $roleId = ($role->id);

            $status = strtolower($request->status);
            $validStatuses = ['confirmed', 'canceled'];

            // 422 Unprocessable Entity — input is invalid
            if (!in_array($status, $validStatuses)) {
                return $this->apiError(trans('messages.invalid_status'),'invalid_status',[], 422);
            }           

            $booking->status = $status;

            if ($status === 'canceled') {
                $booking->cancel_by = $user->id;
                $booking->cancel_at = now();
                // $booking->cancel_reason = $request->cancel_reason ?? null;
            }

            $booking->save();

            if ($status === 'canceled') {
                 if ($roleId === config('constant.roles.professional')) {
                    // Professional canceled → notify Customer
                    sendUserNotification(
                        $booking->customer->id,
                        'customer_booking_canceled_by_pro_title',
                        'customer_booking_canceled_by_pro_body',
                        'booking_canceled',
                        null,
                        false,
                        [
                            'professional_name' => $booking->professional->name ?? '',
                        ]
                    );
                } elseif ($roleId === config('constant.roles.customer')) {
                    // Customer canceled → notify Professional
                    sendUserNotification(
                        $booking->professional->id,
                        'professional_booking_canceled_by_customer_title',
                        'professional_booking_canceled_by_customer_body',
                        'booking_canceled',
                        null,
                        false,
                        [
                            'customer_name' => $booking->customer->name ?? '',
                        ]
                    );
                }
            } else  if ($status === 'confirmed') { 
                if ($roleId === config('constant.roles.professional')) {
                    // Professional confirmed → notify Customer
                    sendUserNotification(
                        $booking->customer->id,
                        'customer_booking_confirmed_by_pro_title',
                        'customer_booking_confirmed_by_pro_body',
                        'booking_confirmed',
                        null,
                        false,
                        [
                            'professional_name' => $booking->professional->name ?? '',
                            'time' => $booking->time_slot ?? '',
                            'date' => $booking->booking_date ?? '',
                        ]
                    );
                }
            }

            return $this->apiSuccess([], trans('messages.booking_status_updated', ['status' => $booking->status]));
        } catch (\Throwable $e) {
            return $this->apiError(trans('messages.unexpected_error'), [], 500);
        }
    }

    public function getCustomerRequests(Request $request)
    {
        try {
            $user = Auth::user();
            $roleId = $user->roles()->first()?->id;

            if (!$roleId || $roleId !== config('constant.roles.professional')) {
                return $this->apiError(trans('messages.only_professional_access'), 'only_professional_access', [], 403);
            }

            $query = Booking::with('professional')
                ->where('professional_id', $user->id)
                ->whereHas('customer');

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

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
                    // 'booking_date' => $booking->booking_date ? $booking->booking_date->timezone(config('app.timezone'))->toDateString() : null,
                    'booking_date' => $booking->booking_date,
                    'time_slot' => $booking->time_slot,
                    'status' => $booking->status,
                    'start_time' => $start,
                    'is_past' => $end->lt(Carbon::now()),
                    'customer_data' => [
                        'id' => $booking->customer?->id,
                        'name' => $booking->customer?->name,
                        'phone' => $booking->customer?->country_code.$booking->customer?->phone,
                        'profile_image' => $booking->customer?->profile_image_url ?? null,
                        'address' => getFullLocation(
                            $booking->customer?->city_id,
                            $booking->customer?->state_id,
                            $booking->customer?->country_id
                        ),
                    ],
                ];
            })->filter();

            // If confirmed → split into upcoming/history and merge
            if ($request->filled('status') && $request->status === 'confirmed') {
                $now = Carbon::now();
                $upcoming = $bookings->filter(fn($b) => !$b['is_past'])->sortBy('start_time')->values();
                $history  = $bookings->filter(fn($b) => $b['is_past'])->sortByDesc('start_time')->values();

                $merged = $upcoming->take(5);
                if ($merged->count() < 5) {
                    $remaining = 5 - $merged->count();
                    $merged = $merged->concat($history->take($remaining));
                }
            } else {
                // For other statuses → simple latest first
                $merged = $bookings->sortByDesc('start_time')->values();
            }

            // Paginate (same style as confirmed)
            $perPage = 5;
            $page = LengthAwarePaginator::resolveCurrentPage();
            $paginator = new LengthAwarePaginator(
                $merged->forPage($page, $perPage)->values(),
                $merged->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );

            return $this->apiSuccess([
                'get_customer_requests' => $paginator->items(),
                'pagination' => [
                    'total' => $paginator->total(),
                    'per_page' => $paginator->perPage(),
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                ],
            ]);

        } catch (\Throwable $e) {
            return $this->apiError(trans('messages.error_message'), [], 500);
        }
    }


}
