<?php

namespace App\Domains\Admin\Advertisement\Requests\Advertisement;

use App\Rules\NoMultipleSpacesRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Domains\Core\Advertisement\Models\Advertisement;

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
        $uuid = $this->route('advertisement');
        $advertisement = Advertisement::where('uuid', $uuid)->first();
        $id = $advertisement?->id;
        return [
            'translations' => ['required', 'array'],
            'translations.en.name' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:advertisement_translations,name,' . $id . ',advertisement_id,locale,en'],
            'translations.fr.name' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:advertisement_translations,name,' . $id . ',advertisement_id,locale,fr'],
            'translations.de.name' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:advertisement_translations,name,' . $id . ',advertisement_id,locale,de'],
            'translations.it.name' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:advertisement_translations,name,' . $id . ',advertisement_id,locale,it'],
            'status'  => ['required', 'in:'.implode(',', array_keys(config('constant.status')))],
            'advertisement_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:5120' ,'dimensions:min_width=342,min_height=167,max_width=500,max_height=200'],
            'web_link' => ['required','string'],
            // 'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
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
