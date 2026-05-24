<?php

namespace App\Domains\Api\Customer\Controllers;


use App\Http\Controllers\APIController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\App;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Domains\Core\User\Models\User;
use App\Domains\Core\Booking\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CustomerController extends APIController
{
    public function favoriteProfessional($professionalId, Request $request)  // toggle for professional fav/Unfav
    {
        try {
            $customer = $request->user();
            $isCustomer = $customer->roles()->where('name', 'Customer')->exists();
            if (!$isCustomer) {
                return $this->apiError(trans('messages.only_customer_can_add_favorite'), 'only_customer_can_add_favorite', [], 403);
            }

            // Check if Professional exists and has role "Professional"
            $professional = User::where('id', $professionalId)
                ->whereHas('roles', function ($q) {
                    $q->where('name', 'Professional');
                })->first();

            if (!$professional) {
                return $this->apiError(trans('messages.professional_not_found'), 'professional_not_found', [], 404);
                
            }

            $isFavorited = DB::table('professional_favorites')
                ->where('customer_id', $customer->id)
                ->where('professional_id', $professionalId)
                ->exists();

            if ($isFavorited) {
                // Unfavorite
                DB::table('professional_favorites')
                    ->where('customer_id', $customer->id)
                    ->where('professional_id', $professionalId)
                    ->delete();

                return $this->apiSuccess(trans('messages.unfav_professional'));
            } else {
                // Favorite
                DB::table('professional_favorites')->insert([
                    'uuid'        => Str::uuid(),
                    'customer_id' => $customer->id,
                    'professional_id'   => $professionalId,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
                // sendUserNotification(
                //     $professionalId,
                //     'favorite_notification_title',
                //     'favorite_notification_body',
                //     'favorite',
                //     null,
                //     false,
                //     ['customer' => $customer->name],
                // );
                return $this->apiSuccess(trans('messages.fav_professional'));
            }
        } catch (\Throwable $th) {
            // throw $th;
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function listFavoritesProfessional(Request $request)
    {
        try {
            $customer = $request->user();
            $language = $customer->language ?? app()->getLocale();

            $favorites = $customer->favoriteProfessional()
                ->where('is_approved', 1)
                ->where('status', 'active')
                ->where('is_ban', 0)
                ->with(['serviceCategories.translation', 'professionalAvailability', 'activeSubscription.plan.translation'])
                ->get()
                ->map(function ($professional) use ($language, $customer) {
                    $plan = $professional?->activeSubscription?->plan;
                    $planName = $plan?->translate($language)?->name ?? trans('cruds.plan_types.basic');
                    $planSlug = $plan?->plan_slug ?? 'basic_plan';

                    return [
                        'id'             => $professional->id,
                        'uuid'           => $professional->uuid,
                        'name'           => $professional->name,
                        'profile_image'  => $professional->profile_image_url ?? null,
                        'avg_rating'     =>  getAverageRatingOfProfessional($professional->id), // Placeholder – replace with real rating if needed
                        'specialty'      => $professional->serviceCategories
                            ->map(function ($cat) use ($language) {
                                return $cat->translations
                                    ->firstWhere('locale', $language)?->name;
                            })
                            ->filter()
                            ->values(),
                        'price'          => $professional->price,
                        'price_type'     => $professional->price_type,
                        'fav_status'     => $customer->favoriteProfessional->contains($professional->id) ? '1' : '0',
                        'availability'   => isProfessionalAvailableToday($professional),
                        'plan_name'     => $planName,
                        'plan_slug'     => $planSlug,
                    ];
                });

            return $this->apiSuccess(['favorites' => $favorites]);
        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }

    // I think, This f/n is already added in BookingController added by HS
    public function createBooking(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:users,id',
            'professional_id' => 'required|exists:users,id',
            'booking_date' => 'required|date',
            'time_slot' => 'required|string',
            'professional_data' => 'required|array', // better to accept array, Laravel will auto-convert
            'type' => 'nullable|string',
        ],[],[
            'customer_id' => trans('cruds.api.customer_id'),
            'professional_id' => trans('cruds.api.professional_id'),
            'booking_date' => trans('cruds.api.booking_date'),
            'time_slot' => trans('cruds.api.time_slot'),
            'professional_data' => trans('cruds.api.professional_data'),
            'type' => trans('cruds.api.type'),
        ]);

        $validated['uuid'] = Str::uuid(); // add UUID

        $booking = Booking::create($validated);

        return $this->apiSuccess(['booking' => $booking]);
    }
    

}
