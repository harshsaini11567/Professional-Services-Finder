<?php

namespace App\Domains\Admin\Service\Requests\ServiceCategory;

use App\Rules\NoMultipleSpacesRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Domains\Core\Service\Models\ServiceCategory;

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
        $uuid = $this->route('service_category');
        $serviceCategory = ServiceCategory::where('uuid', $uuid)->first();
        $id = $serviceCategory?->id;
        return [
            'translations' => ['required', 'array'],
            'translations.en.name' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:service_category_translations,name,' . $id . ',service_category_id,locale,en'],
            'translations.fr.name' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:service_category_translations,name,' . $id . ',service_category_id,locale,fr'],
            'translations.de.name' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:service_category_translations,name,' . $id . ',service_category_id,locale,de'],
            'translations.it.name' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:service_category_translations,name,' . $id . ',service_category_id,locale,it'],
            'status'  => ['required', 'in:'.implode(',', array_keys(config('constant.status')))],
            'service_category_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:5120'],
        ];
    }

    public function messages()
    {
        return [
            'service_category_image.max' => trans('validation.service_category_image_max', ['max' => 5]),
            'service_category_image.image' => trans('validation.service_category_image_image'),
            'service_category_image.mimes' => trans('validation.service_category_image_mimes'),
        ];
    }

    public function attributes()
    {
        return [
            'translations.en.name' => 'service category name in English',
            'translations.fr.name' => 'service category name in French',
            'translations.de.name' => 'service category name in German',
            'translations.it.name' => 'service category name in Italian',
        ];
    }

}
