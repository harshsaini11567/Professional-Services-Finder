<?php

namespace App\Domains\Api\Customer\Requests;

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
            'selected_data' => 'required|date_format:d-m-Y',
        ];
    }

    public function messages(): array
    {
        return [
            'selected_data.required' => 'The selected date is required.',
            'selected_data.date_format' => 'The selected date must be in the format DD-MM-YYYY.',
        ];
    }
}
