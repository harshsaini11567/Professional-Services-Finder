<?php

namespace App\Domains\Admin\FavoritePlace\Requests;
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
            'translations.en.name' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:favorite_place_translations,name,id'],
            'translations.fr.name' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:favorite_place_translations,name,id'],
            'translations.de.name' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:favorite_place_translations,name,id'],
            'translations.it.name' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:favorite_place_translations,name,id'],
        ];
    }

    public function attributes()
    {
        return [
            'translations.en.name' => 'Favorite Place name in English',
            'translations.fr.name' => 'Favorite Place name in French',
            'translations.de.name' => 'Favorite Place name in German',
            'translations.it.name' => 'Favorite Place name in Italian',
            // Add more as needed
        ];
    }
}
