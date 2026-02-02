<?php

namespace App\Http\Requests\API\V1\SalonOwner;

use Illuminate\Foundation\Http\FormRequest;

class AddExceptionRequest extends FormRequest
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
            'type' => 'required|in:closed,holiday,special_hours,reduced_hours',
            'opening_time' => 'nullable|date_format:H:i',
            'closing_time' => 'nullable|date_format:H:i',
            'reason' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'affects_all_staff' => 'nullable|boolean',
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
            
            'type.required' => 'Le type d\'exception est obligatoire',
            'type.in' => 'Le type doit être closed, holiday, special_hours ou reduced_hours',
            
            'opening_time.date_format' => 'L\'heure d\'ouverture doit être au format HH:mm',
            'closing_time.date_format' => 'L\'heure de fermeture doit être au format HH:mm',
            
            'reason.string' => 'La raison doit être du texte',
            'reason.max' => 'La raison ne doit pas dépasser 255 caractères',
            
            'description.string' => 'La description doit être du texte',
            'description.max' => 'La description ne doit pas dépasser 1000 caractères',
            
            'affects_all_staff.boolean' => 'Le paramètre affects_all_staff doit être un booléen',
        ];
    }
}
