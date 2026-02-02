<?php

namespace App\Http\Requests\API\V1\SalonOwner;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWeeklyHoursRequest extends FormRequest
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
            'day_of_week' => 'required|integer|between:0,6',
            'opening_time' => 'required|date_format:H:i',
            'closing_time' => 'required|date_format:H:i|after:opening_time',
            'is_closed' => 'nullable|boolean',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'day_of_week.required' => 'Le jour de la semaine est obligatoire',
            'day_of_week.integer' => 'Le jour de la semaine doit être un nombre entier',
            'day_of_week.between' => 'Le jour de la semaine doit être entre 0 et 6',
            
            'opening_time.required' => 'L\'heure d\'ouverture est obligatoire',
            'opening_time.date_format' => 'L\'heure d\'ouverture doit être au format HH:mm',
            
            'closing_time.required' => 'L\'heure de fermeture est obligatoire',
            'closing_time.date_format' => 'L\'heure de fermeture doit être au format HH:mm',
            'closing_time.after' => 'L\'heure de fermeture doit être après l\'heure d\'ouverture',
            
            'is_closed.boolean' => 'Le statut de fermeture doit être un booléen',
        ];
    }
}
