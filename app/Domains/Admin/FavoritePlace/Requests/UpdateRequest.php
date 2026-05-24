<?php

namespace App\Domains\Admin\FavoritePlace\Requests;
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
        $id = $this->route('favorite_place')->id;
        return [
            'translations' => ['required', 'array'],
            'translations.en.name' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:favorite_place_translations,name,' . $id . ',favorite_place_id,locale,en'],
            'translations.fr.name' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:favorite_place_translations,name,' . $id . ',favorite_place_id,locale,fr'],
            'translations.de.name' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:favorite_place_translations,name,' . $id . ',favorite_place_id,locale,de'],
            'translations.it.name' => ['required', 'string','max:255', new NoMultipleSpacesRule, 'unique:favorite_place_translations,name,' . $id . ',favorite_place_id,locale,it'],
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
