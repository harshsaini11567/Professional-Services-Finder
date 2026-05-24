<?php

namespace App\Domains\Api\Auth\Requests;

use App\Http\Requests\ApiRequest;
use App\Rules\NoMultipleSpacesRule;
use Illuminate\Validation\Rule;

class RegisterRequest extends ApiRequest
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
        $step = $this->query('step', 1);
        $rules = [
            'language'          => ['required',Rule::in(array_keys(config('constant.languages')))],
            'register_type' => ['required', 'in:normal,google,apple'],
            'user_type'     => ['required', 'in:professional,customer'],
            'name'          => ['required', 'regex:/^[a-zA-Z\s]+$/', 'string', 'max:255', new NoMultipleSpacesRule],
            'email'         => ['required','email','regex:/^(?!.*[\/]).+@(?!.*[\/]).+\.(?!.*[\/]).+$/i','unique:users,email,NULL,id,deleted_at,NULL']
        ];
        if ($step == 1) {
            if($this->register_type == 'normal'){
                $rules['country_code']  = ['required', 'string', 'regex:/^\+\d{1,4}$/'];
                $rules['phone']         = [ 'required', 'numeric', 'regex:/^[0-9]{7,15}$/', 'unique:users,phone,NULL,id,deleted_at,NULL'];
                $rules['password']      = ['required', 'string', 'min:8', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/', 'confirmed'];
            } else {
                $rules['phone']         = [ 'sometimes', 'nullable', 'numeric', 'regex:/^[0-9]{7,15}$/', 'unique:users,phone,NULL,id,deleted_at,NULL'];
                $rules['social_user_id']  = ['required'];
            }
        }
        elseif ($step == 2) { 
            if($this->register_type == 'normal'){
                $rules['country_code']  = ['required', 'string', 'regex:/^\+\d{1,4}$/'];
                $rules['phone']         = [ 'required', 'numeric', 'regex:/^[0-9]{7,15}$/', 'unique:users,phone,NULL,id,deleted_at,NULL'];
                $rules['password']      = ['required', 'string', 'min:8', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/'];
                } else {
                    $rules['social_user_id'] = ['required'];
                    $rules['phone']         = [ 'sometimes','nullable', 'numeric', 'regex:/^[0-9]{7,15}$/', 'unique:users,phone,NULL,id,deleted_at,NULL'];
            }

            $rules['gender']            = ['sometimes', 'nullable', 'in:'.implode(',',array_keys(config('constant.gender')))];
            $rules['country_id']        = ['required', 'exists:countries,id'];
            $rules['city_id']           = ['required', 'exists:cities,id'];
            $rules['state_id']          = ['required', 'exists:states,id'];
            $rules['profile_image']     = ['nullable', 'image', 'max:'.config('constant.profile_max_size'), 'mimes:jpeg,png,jpg'];
                
            if ($this->input('user_type') === 'professional') {
                $rules = array_merge($rules, [
                    'about'             => 'required',
                    'experience'        => 'required',
                    'service_category_ids'   => 'required|array',
                    'service_category_ids.*' => ['exists:service_categories,id,deleted_at,NULL'],
                    'price'         => 'nullable',
                    // 'favorite_place_ids'   => ['required', 'array'],
                    // 'favorite_place_ids.*' => ['exists:favorite_places,id,deleted_at,NULL'],
                    'portfolio_files' => ['required', 'array', 'min:1'],
                    'portfolio_files.*' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
                    'portfolio_descriptions' => ['required', 'array'],
                    'portfolio_descriptions.*' => ['required', 'string'],
                ]);
            }
        }
        return $rules;
    }

    public function messages()
    {
        return [
            'password.regex' => trans('validation.password.regex',['attribute'=> trans('cruds.api.password')]),
            'profile_image.image' =>'Please upload image.',
            'profile_image.mimes' =>'Please upload image with extentions: jpeg,png,jpg.',
            'profile_image.max' =>'The image size must equal or less than '.config('constant.profile_max_size_in_mb'),
        ];
    }

    public function attributes()
    {
        return [
            'language' => trans('cruds.api.language'),
            'register_type' => trans('cruds.api.register_type'),
            'user_type' => trans('cruds.api.user_type'),
            'name' => trans('cruds.api.name'),
            'email' => trans('cruds.api.email'),
            'country_code' => trans('cruds.api.country_code'),
            'phone' => trans('cruds.api.phone'),
            'password' => trans('cruds.api.password'),
            'social_user_id' => trans('cruds.api.social_user_id'),
            'gender' => trans('cruds.api.gender'),
            'country_id' => trans('cruds.api.country'),
            'city_id' => trans('cruds.api.city'),
            'state_id' => trans('cruds.api.state'),
            'profile_image' => trans('cruds.api.profile_image'),
            'service_category_ids' => trans('cruds.api.service_category_ids'),
            'favorite_place_ids.*' => trans('cruds.api.favorite_place_ids'),
            'portfolio_descriptions' =>trans('cruds.api.portfolio_descriptions'),
            'portfolio_descriptions.*' =>trans('cruds.api.portfolio_descriptions'),
            'portfolio_files.*' => trans('cruds.api.portfolio_files'),
            'about' => trans('cruds.api.about'),
            'experience' => trans('cruds.api.experience'),
            'price' => trans('cruds.api.price'),
        ];
    }
}