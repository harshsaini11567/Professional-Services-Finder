<?php

namespace App\Domains\Admin\ReportReason\Requests\ReportReason;

use App\Rules\NoMultipleSpacesRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Domains\Core\ReportReason\Models\ReportReason;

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
        $uuid = $this->route('report_reason');
        $reportReason = ReportReason::where('uuid', $uuid)->first();
        $id = $reportReason?->id;
        return [
            'translations' => ['required', 'array'],
            'translations.en.title' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:report_reason_translations,title,' . $id . ',report_reason_id,locale,en'],
            'translations.fr.title' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:report_reason_translations,title,' . $id . ',report_reason_id,locale,fr'],
            'translations.de.title' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:report_reason_translations,title,' . $id . ',report_reason_id,locale,de'],
            'translations.it.title' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:report_reason_translations,title,' . $id . ',report_reason_id,locale,it'],
        ];
    }

    public function attributes()
    {
        return [
            'translations.en.title' => 'Report reason in English',
            'translations.fr.title' => 'Report Reason in French',
            'translations.de.title' => 'Report Reason in German',
            'translations.it.title' => 'Report Reason in Italian',
        ];
    }

}
