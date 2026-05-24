<?php

namespace App\Domains\Admin\User\Requests\Professional;

use App\Rules\NoMultipleSpacesRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $adminUuid = $this->route('admin');
        return [
            'name'  => ['required', 'regex:/^[a-zA-Z\s]+$/', 'string', 'max:255', new NoMultipleSpacesRule],
            'gender'     => 'required|in:male,female,other', // or use your constant keys
            'country_id' => 'required|exists:countries,id',
            'state_id'   => 'required|exists:states,id',
            'city_id'    => 'required|exists:cities,id',
            'about'      => 'required|string',
            'experience' => 'required|numeric',
            'price_type' => ['required', 'in:'.implode(',',array_keys(config('constant.price_type')))],
            'price'     => 'required|numeric',
            'service_category'     => 'required|array',
            'service_category.*'   => 'exists:service_categories,id',
            /* 'favorite_place'       => 'required|array',
            'favorite_place.*'     => 'exists:favorite_places,id', */

            /* 'email'     => ['required','email','regex:/^(?!.*[\/]).+@(?!.*[\/]).+\.(?!.*[\/]).+$/i','unique:users,email,'. $adminUuid.',uuid,deleted_at,NULL'],
            'phone'     => [ 'required', 'numeric', 'regex:/^[0-9]{7,15}$/', 'unique:users,phone,'. $adminUuid.',uuid,deleted_at,NULL'],

            'status'  => ['required', 'in:'.implode(',',array_keys(config('constant.status')))],
            'roles'   => ['required','array','exists:roles,uuid'], */
        ];
    }
}
