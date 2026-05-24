<?php

namespace App\Domains\Api\Booking\Requests;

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
           
                'professional_id' => ['required', 'exists:users,id'],
                'type'            => ['nullable', 'string'],
                'booking_date'    => ['required', 'date'],
                'time_slot'       => ['required', 'string'],
            ];
        }


    public function messages()
    {
        return [

            'professional_id.exists' => 'The selected professional does not exist.',
        ];
    }
    public function attributes()
    {
        return [
            'professional_id' => trans('cruds.api.professional_id'),
            'type' => trans('cruds.api.type'),
            'booking_date' => trans('cruds.api.booking_date'),
            'time_slot' => trans('cruds.api.time_slot'),
        ];
    }
}
