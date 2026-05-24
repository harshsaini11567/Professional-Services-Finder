<?php

namespace App\Domains\Api\Review\Controllers;

use App\Http\Controllers\APIController;
use App\Domains\Api\Review\Requests\StoreRequest;
use App\Domains\Api\Review\Requests\UpdateRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\App;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Domains\Core\User\Models\User;  
use App\Domains\Core\User\Models\Review;

use Illuminate\Support\Facades\DB;

class ReviewController extends APIController
{

    public function getProfessionalReviews(Request $request)
    {
        try {
            $professional = User::whereHas('roles', function ($q) {
                    $q->where('name', 'professional');
                })
                ->where('id', Auth::id())
                ->with(['receivedReviews.reviewer'])
                ->first();

            if (!$professional) {
                return $this->apiError(trans('messages.professional_not_found'), 'professional_not_found', [], 404);
            }

            $reviews = $professional->receivedReviews;

            $allGivenReviewsOfProfessional = $reviews->map(function ($review) {
                return [
                    'id'         => $review->id,
                    'rating'     => $review->rating,
                    'review'     => $review->review,
                    'created_at' => $review->created_at->toDateTimeString(),
                    'reviewer'   => [
                        'id'   => $review->reviewer_id,
                        'name' => $review->reviewer->name ?? 'Unknown',
                        'profile_image' => $review->reviewer?->profile_image_url, 
                    ],
                ];
            });

            return $this->apiSuccess(['get_professional_reviews' => $allGivenReviewsOfProfessional]);

        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'), [], 500);
        }
    }


    // Correct
    public function getGivenReviews()
    {
        try {
            $authUser = Auth::user();
            $language = $authUser->language ?? app()->getLocale();
            $reviews = $authUser->givenReviews()->with('reviewed')->latest()->get();
            $allGivenReviewsOfUser = $reviews->map(function ($review) use($language) {
                if($review->reviewed){
                    $professions = $review->reviewed->serviceCategories
                        ->map(function ($cat) use ($language) {
                            return $cat->translations->firstWhere('locale', $language)?->name;
                        })
                        ->filter()
                        ->values();
                    return [
                        'id' => $review->id,
                        'rating' => $review->rating,
                        'review' => $review->review,
                        'created_at' => $review->created_at->toDateTimeString(),
                        'reviewed' => [
                            'id' => $review->reviewed_id,
                            'name' => $review->reviewed->name ?? 'Unknown',
                            'profile_image' => $review->reviewed->profile_image_url ?? null,
                            'services'      => $professions ?? [],
                            'experience'    => $review->reviewed->experience ?? '',
                            'address'       => getFullLocation($review->reviewed->city_id, $review->reviewed->state_id, $review->reviewed->country_id ),
                        ],
                    ];
                }
            })->filter()->values();

            return $this->apiSuccess(['get_given_reviews'=>$allGivenReviewsOfUser]);
        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function storeReview(StoreRequest $request)
    {
        try {
            $validatedData = $request->validated();

            $reviewerId = $request->user()->id;
            $reviewedId = $validatedData['reviewed_id'];

            // Check if the reviewed user is a professional
            $receiverUser = User::where('id', $reviewedId)
                ->whereHas('roles', function ($query) {
                    $query->where('name', 'professional');
                })
                ->first();

            if (!$receiverUser) {
                return $this->apiError(trans('messages.you_can_only_review_professionals'));
            }

            // Prevent duplicate review
            $existingReview = Review::where('reviewer_id', $reviewerId)
                ->where('reviewed_id', $reviewedId)
                ->first();

            if ($existingReview) {
                return $this->apiError(trans('messages.you_have_already_reviewed_this_professional'));
            }

            $review = Review::create([
                'reviewer_id'  => $reviewerId,
                'reviewed_id'  => $reviewedId,
                'rating'       => $validatedData['rating'],
                'review'       => $validatedData['review'] ?? null,
            ]);

            // Optional: Notify the professional
            sendUserNotification(
                $receiverUser->id,
                'review_notification_title',
                'review_notification_body',
                'review',
                null,
                false,
            );

            // return $this->apiSuccess($receiverUser);
            return $this->apiSuccess([], 'Review Created successfully.');

        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function updateReview(UpdateRequest $request, $reviewId)
    {
        try {
            $authUser = $request->user();

            // Find the review without throwing exception
            $review = Review::find($reviewId);

            if (!$review) {
                return $this->apiError(
                    trans('messages.review_not_found'),
                    'review_not_found',
                    [],
                    404
                );
            }

            // Check if the review belongs to the logged-in user
            if ($review->reviewer_id !== $authUser->id) {
                return $this->apiError(
                    trans('messages.not_authorized_update_review'),
                    'you_are_not_authorized_to_update_this_review',
                    [],
                    403
                );
            }

            // Update the review
            $review->update([
                'rating' => $request->rating,
                'review' => $request->review,
                'is_edited' => true,
            ]);

            return $this->apiSuccess([], trans('messages.review_update_success'));

        } catch (\Throwable $th) {
            return $this->apiError(
                trans('messages.error_message'),
                'server_error',
                [],
                500
            );
        }
    }

    public function deleteReview(Request $request, $id)
    {

        try {
            $authUser = $request->user();
            // dd($authUser);
            $review = Review::findOrFail($id);

            // Ensure only the original reviewer can delete
            if ($review->reviewer_id !== $authUser->id) {
                return $this->apiError(trans('messages.not_authorized_delete_review'),'you_are_not_authorized_to_delete_this_review',[],422);
            }

            $review->delete();

            return $this->apiSuccess([
                'status' => true
            ], trans('messages.review_delete_success'));
        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function reportReviewByProfessional(Request $request, $reviewId)
    {
        try {
            $validatedData = $request->validate([
                'report_description' => 'required|string|max:1000',
            ]);
            $authUser = $request->user();

            // Check if authenticated user is a professional
            $isProfessional = User::where('id', $authUser->id)
                ->whereHas('roles', function ($query) {
                    $query->where('name', 'professional');
                })
                ->exists();

            if (! $isProfessional) {
                return $this->apiError(trans('messages.professional_can_report'),'only_professionals_can_report_reviews',[], 403);
            }

            $review = Review::findOrFail($reviewId);

            // Update review as reported
            $review->update([
                'is_reported' => true,
                'report_description' => $validatedData['report_description'],
                'report_date' => now(),
            ]);

            return $this->apiSuccess([], trans('messages.review_report_success'));

        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }

    
}