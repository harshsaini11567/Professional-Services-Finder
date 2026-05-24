<?php

namespace App\Domains\Admin\ReportReason\Requests\ReportReason;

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
            'translations.en.title' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:report_reason_translations,title,id'],
            'translations.fr.title' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:report_reason_translations,title,id'],
            'translations.de.title' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:report_reason_translations,title,id'],
            'translations.it.title' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:report_reason_translations,title,id'],
        ];
    }

    public function attributes()
    {
        return [
            'translations.en.title' => 'Report reason in English',
            'translations.fr.title' => 'Report reason in French',
            'translations.de.title' => 'Report reason in German',
            'translations.it.title' => 'Report reason in Italian',
        ];
    }
}
