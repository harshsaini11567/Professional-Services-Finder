<?php

namespace App\Domains\Admin\Advertisement\Requests\Advertisement;

use App\Rules\NoMultipleSpacesRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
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
        return [
            'translations' => ['required', 'array'],
            'translations.en.name' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:advertisement_translations,name,id'],
            'translations.fr.name' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:advertisement_translations,name,id'],
            'translations.de.name' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:advertisement_translations,name,id'],
            'translations.it.name' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:advertisement_translations,name,id'],
            'web_link' => ['required','string'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status'  => ['required', 'in:'.implode(',', array_keys(config('constant.status')))],
            'advertisement_image' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:5120' ,'dimensions:min_width=342,min_height=167,max_width=500,max_height=200'],
        ];
    }

    public function attributes()
    {
        return [
            'translations.en.name' => 'Advertisement name in English',
            'translations.fr.name' => 'Advertisement name in French',
            'translations.de.name' => 'Advertisement name in German',
            'translations.it.name' => 'Advertisement name in Italian',
            'start_date' => 'Start date',
            'end_date' => 'End date',
            'web_link' => 'Web link',
            'advertisement_image' => 'Advertisement Image'
        ];
    }
}
