<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePreferencesRequest extends FormRequest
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
            'hair_style' => 'nullable|string|max:100',
            'clipper_size' => 'nullable|string|max:50',
            'fade_style' => 'nullable|string|max:100',
            'line_up' => 'nullable|boolean',
            'beard_trim' => 'nullable|boolean',
            'special_instructions' => 'nullable|string|max:1000',
            'allergies' => 'nullable|string|max:500',
            'language' => 'nullable|in:FR,EN,ES,DE,IT,PT',
            'custom_preferences' => 'nullable|array'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'hair_style.max' => 'Le style de cheveux ne peut pas dépasser 100 caractères',
            'clipper_size.max' => 'La taille de tondeuse ne peut pas dépasser 50 caractères',
            'fade_style.max' => 'Le style de dégradé ne peut pas dépasser 100 caractères',
            'line_up.boolean' => 'Le trait net doit être un booléen',
            'beard_trim.boolean' => 'La taille de barbe doit être un booléen',
            'special_instructions.max' => 'Les instructions spéciales ne peuvent pas dépasser 1000 caractères',
            'allergies.max' => 'Les allergies ne peuvent pas dépasser 500 caractères',
            'language.in' => 'La langue doit être: FR, EN, ES, DE, IT ou PT'
        ];
    }
}
