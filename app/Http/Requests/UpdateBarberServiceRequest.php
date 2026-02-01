<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBarberServiceRequest extends FormRequest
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
            'proficiency_level' => 'sometimes|string|in:junior,regular,senior,expert',
            'is_preferred' => 'sometimes|boolean',
            'rating' => 'sometimes|numeric|min:0|max:5',
            'review_count' => 'sometimes|integer|min:0',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'proficiency_level.string' => 'Le niveau de compétence doit être une chaîne de caractères.',
            'proficiency_level.in' => 'Le niveau de compétence doit être junior, regular, senior ou expert.',
            'is_preferred.boolean' => 'Le champ préféré doit être un booléen.',
            'rating.numeric' => 'La note doit être un nombre.',
            'rating.min' => 'La note doit être au minimum 0.',
            'rating.max' => 'La note doit être au maximum 5.',
            'review_count.integer' => 'Le nombre d\'avis doit être un nombre entier.',
            'review_count.min' => 'Le nombre d\'avis doit être au minimum 0.',
        ];
    }
}
