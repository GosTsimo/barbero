<?php

namespace App\Http\Requests\API\V1\SalonOwner;

use Illuminate\Foundation\Http\FormRequest;

class SetSpecialHoursRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'date' => 'required|date_format:Y-m-d|after_or_equal:today',
            'opening_time' => 'nullable|date_format:H:i',
            'closing_time' => 'nullable|date_format:H:i',
            'type' => 'required|in:special_hours,reduced_hours',
            'reason' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'date.required' => 'La date est obligatoire',
            'date.date_format' => 'La date doit être au format YYYY-mm-dd',
            'date.after_or_equal' => 'La date doit être aujourd\'hui ou dans le futur',
            
            'opening_time.date_format' => 'L\'heure d\'ouverture doit être au format HH:mm',
            'closing_time.date_format' => 'L\'heure de fermeture doit être au format HH:mm',
            
            'type.required' => 'Le type d\'horaire est obligatoire',
            'type.in' => 'Le type doit être special_hours ou reduced_hours',
            
            'reason.string' => 'La raison doit être du texte',
            'reason.max' => 'La raison ne doit pas dépasser 255 caractères',
            
            'description.string' => 'La description doit être du texte',
            'description.max' => 'La description ne doit pas dépasser 1000 caractères',
        ];
    }
}
