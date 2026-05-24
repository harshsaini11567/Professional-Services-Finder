<?php

namespace App\Domains\Admin\Plan\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'price' => 'required|numeric',
            'is_active'     => 'boolean',
        ];

        foreach (config('constant.languages') as $locale => $label) {
            $rules["translations.$locale.name"] = 'required|string';
            $rules["translations.$locale.description"] = 'nullable|string';
        }

        return $rules;
    }


    public function attributes(): array
    {
        $locale = app()->getLocale();

        return [
            "translations.$locale.name"        => 'Plan Name',
            "translations.$locale.description" => 'Description',
            'price' => trans('cruds.plan.fields.price'),
            'is_active'     => trans('cruds.plan.fields.is_active'),
        ];
    }
}
