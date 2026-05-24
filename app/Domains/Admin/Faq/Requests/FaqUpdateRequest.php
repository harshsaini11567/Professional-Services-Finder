<?php

namespace App\Domains\Admin\Faq\Requests;

use App\Rules\NoMultipleSpacesRule;
use Illuminate\Foundation\Http\FormRequest;

class FaqUpdateRequest extends FormRequest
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
        $id = $this->route('faq')->id;
        return [
            'translations' => ['required', 'array'],
            'translations.en.question' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:faq_translations,question,'.$id.',faq_id,locale,en'],
            'translations.en.answer' => ['required','string'],
            'translations.fr.question' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:faq_translations,question,'.$id.',faq_id,locale,fr'],
            'translations.fr.answer' => ['required','string'],
            'translations.de.question' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:faq_translations,question,'.$id.',faq_id,locale,de'],
            'translations.de.answer' => ['required','string'],
            'translations.it.question' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:faq_translations,question,'.$id.',faq_id,locale,it'],
            'translations.it.answer' => ['required','string'],
        ];
    }

    public function attributes()
    {
        return [
            'translations.en.question' => 'Faq question in English',
            'translations.fr.question' => 'Faq question in French',
            'translations.de.question' => 'Faq question in German',
            'translations.it.question' => 'Faq question in Italian',
            'translations.en.answer' => 'Faq answer in English',
            'translations.fr.answer' => 'Faq answer in French',
            'translations.de.answer' => 'Faq answer in German',
            'translations.it.answer' => 'Faq answer in Italian',
        ];
    }
}
