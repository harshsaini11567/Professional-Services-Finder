<?php

namespace App\Domains\Api\Review\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reviewed_id' => 'required|exists:users,id',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'reviewed_id.required' => 'The reviewed user ID is required.',
            'reviewed_id.exists'   => 'The reviewed user does not exist.',
            'rating.required'      => 'The rating is required.',
            'rating.integer'       => 'The rating must be an integer.',
            'rating.min'           => 'The minimum rating is 1.',
            'rating.max'           => 'The maximum rating is 5.',
            'review.string'        => 'The review must be a valid string.',
            'review.max'           => 'The review may not be greater than 1000 characters.',
        ];
    }
    public function attributes()
    {
        return[
            'reviewed_id' => trans('cruds.api.reviewed_id'),
            'rating' => trans('cruds.api.rating'),
            'review' => trans('cruds.api.review'),
        ];
    }
}
