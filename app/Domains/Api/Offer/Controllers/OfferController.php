<?php

namespace App\Domains\Api\Offer\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Domains\Core\Offer\Models\Offer;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\APIController;
use App\Helpers\Helper;
use App\Domains\Core\Service\Models\ServiceCategory;
use App\Domains\Core\User\Models\User;
class OfferController extends APIController
{
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validate([
                'status' => 'required|in:active,inactive',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
                'speciality_ids' => 'required|array',
                'discount' => 'required|numeric',
                'discount_type' => 'required|in:percentage,fixed',
                'file' => 'required|file|mimes:jpg,jpeg,png|max:5120',
            ]);

            $user = Auth::user();

            $professional = User::where('id', $user->id)
                ->whereHas('roles', function ($q) {
                    $q->where('name', 'Professional');
                })->first();

            if (!$professional) {
                return $this->apiError(trans('messages.professional_not_found'), 'professional_not_found', [], 404);
            }

            if (!$user->activeSubscription) {
                return $this->apiError(trans('messages.not_subscribed'), 'not_subscribed', [], 404);
            }

            // Create offer
            $offer = Offer::create([
                'uuid' => Str::uuid(),
                'user_id' => $user->id,
                'status' => $validated['status'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'speciality_ids' => $validated['speciality_ids'],
                'discount' => $validated['discount'],
                'discount_type' => $validated['discount_type'],
            ]);

            // Upload file
            $upload = uploadImage(
                $offer,
                $request->file('file'),
                'offers/files',
                'offer_file',
                'original'
            );

            // Save upload_id to offer
            $offer->update(['upload_id' => $upload->id]);
            
            DB::commit();
            return $this->apiSuccess(trans('messages.crud.add_record'));
        } catch (\Throwable $th) {
            DB::rollback();
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function index()
    {
        try {
            $locale = app()->getLocale();
            $user = Auth::user();
            $offersQuery = Offer::with('uploads');

            $professional = User::where('id', $user->id)
                ->whereHas('roles', function ($q) {
                    $q->where('name', 'Professional');
                })->first();
            if ($professional) {
                $offersQuery->where('user_id', $user->id);
            }

            // Fetch offers
            $offers = $offersQuery->get()->map(function ($offer) use ($locale) {
                $specialityIds = $offer->speciality_ids;

                $specialities = \DB::table('service_category_translations')
                    ->whereIn('service_category_id', $specialityIds)
                    ->where('locale', $locale)
                    ->select('service_category_id as id', 'name')
                    ->get();

                return [
                    'id' => $offer->id,
                    'uuid' => $offer->uuid,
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

            return $this->apiSuccess($offers);

        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function edit(Request $request, $id)
    {
        try {
            $locale = app()->getLocale();

            // Fetch the offer with its uploads
            $offer = Offer::with('uploads')->find($id);

            if (!$offer) {
                return $this->apiError(trans('messages.error_message'));
            }

            // Get speciality translations
            $specialityIds = $offer->speciality_ids ?? [];

            $specialities = \DB::table('service_category_translations')
                ->whereIn('service_category_id', $specialityIds)
                ->where('locale', $locale)
                ->select('service_category_id as id', 'name')
                ->get();

            // Format the offer data
            $offerData = [
                'id' => $offer->id,
                'uuid' => $offer->uuid,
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
            $serviceCategory = ServiceCategory::where('status', 'active')
            ->with(['translation' => function ($q) use ($locale) {
                $q->where('locale', $locale);
            }])->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => optional($item->translation)->name ?? 'N/A',
                ];
            });
            $offerData['field_option'] = [
                'specialities' => $serviceCategory
            ];

            return $this->apiSuccess($offerData);

        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }


    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $offer = Offer::find($id);

            if (!$offer) {
                DB::rollback();
                return $this->apiError(trans('messages.error_message'));
            }

            $validated = $request->validate([
                'status' => 'sometimes|in:active,inactive',
                'start_date' => 'sometimes|date',
                'end_date' => 'sometimes|date|after_or_equal:start_date',
                'speciality_ids' => 'sometimes|array',
                'discount' => 'sometimes|numeric',
                'discount_type' => 'sometimes|in:percentage,fixed',
                'file' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            ]);

            // Update offer fields if present
            $offer->update([
                'status' => $validated['status'] ?? $offer->status,
                'start_date' => $validated['start_date'] ?? $offer->start_date,
                'end_date' => $validated['end_date'] ?? $offer->end_date,
                'speciality_ids' => $validated['speciality_ids'] ?? $offer->speciality_ids,
                'discount' => $validated['discount'] ?? $offer->discount,
                'discount_type' => $validated['discount_type'] ?? $offer->discount_type,
            ]);

            // Handle file upload if present
            if ($request->hasFile('file')) {
                $firstUploadId = $offer->uploads->first()?->id;

                $upload = uploadImage(
                    $offer,
                    $request->file('file'),
                    'offers/files',
                    'offer_file',
                    'original',
                    'update',
                    $firstUploadId
                );

                // Update offer with new upload ID
                $offer->update(['upload_id' => $upload->id]);
                $offer->load('uploads');
            }

            DB::commit();
            return $this->apiSuccess($offer->load('uploads'),trans('messages.crud.update_record'));

        } catch (\Throwable $th) {
            DB::rollback();
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function disable(Request $request, $id)
    {   
         DB::beginTransaction();

        try {
            $offer = Offer::find($id);

            if (!$offer) {
                DB::rollback();
                return $this->apiError(trans('messages.error_message'));
            }

            $validated = $request->validate([
                'status' => 'sometimes|in:active,inactive',
            ]);

            // Update offer fields if present
            $offer->update([
                'status' => $validated['status'] ?? $offer->status,
            ]);

            DB::commit();
            return $this->apiSuccess($offer,trans('messages.crud.update_record'));
        } catch (\Throwable $th) {
            DB::rollback();
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function destroy($id)
    {   
         DB::beginTransaction();

        try {
            $offer = Offer::find($id);

            if (!$offer) {
                DB::rollback();
                return $this->apiError(trans('messages.error_message'));
            }

            $offer->delete();

            DB::commit();
            return $this->apiSuccess($offer,trans('messages.crud.delete_record'));
        } catch (\Throwable $th) {
            DB::rollback();
            return $this->apiError(trans('messages.error_message'));
        }
    }
}
