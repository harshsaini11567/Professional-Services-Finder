<?php

namespace App\Domains\Api\Profile\Requests;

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
            'available_days_slot' => 'required|array',
            'available_days_slot.*.status' => 'required|string|in:on,off',
            'available_days_slot.*.start_time' => 'nullable|date_format:H:i',
            'available_days_slot.*.end_time' => 'nullable|date_format:H:i',
        ];
    }

    public function messages(): array
    {
        return [
            'available_days_slot.required' => 'The available days slot field is required.',
            'available_days_slot.array' => 'The available days slot must be an array.',

            'available_days_slot.*.status.required' => 'The status field is required for each day.',
            'available_days_slot.*.status.in' => 'The status must be either "on" or "off".',

            'available_days_slot.*.start_time.date_format' => 'The start time must be in the format HH:MM (24-hour format).',
            'available_days_slot.*.end_time.date_format' => 'The end time must be in the format HH:MM (24-hour format).',
        ];
    }

    public function attributes()
    {
        return [
            'available_days_slot' => trans('cruds.api.available_days_slot'),
            'available_days_slot.*.status' => trans('cruds.api.status'),
            'available_days_slot.*.start_time' => trans('cruds.api.start_time'),
            'available_days_slot.*.end_time' => trans('cruds.api.end_time'),
        ];
    }
}
