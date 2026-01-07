<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSalonAvailabilityRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'day_of_week' => 'sometimes|required|integer|min:0|max:6',
            'opening_time' => 'sometimes|required|date_format:H:i:s',
            'closing_time' => 'sometimes|required|date_format:H:i:s|after:opening_time',
            'is_closed' => 'sometimes|boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'day_of_week.required' => 'Le jour de la semaine est requis',
            'day_of_week.integer' => 'Le jour de la semaine doit être un nombre',
            'day_of_week.min' => 'Le jour de la semaine doit être entre 0 et 6',
            'day_of_week.max' => 'Le jour de la semaine doit être entre 0 et 6',
            'opening_time.required' => 'L\'heure d\'ouverture est requise',
            'opening_time.date_format' => 'L\'heure d\'ouverture doit être au format HH:mm:ss',
            'closing_time.required' => 'L\'heure de fermeture est requise',
            'closing_time.date_format' => 'L\'heure de fermeture doit être au format HH:mm:ss',
            'closing_time.after' => 'L\'heure de fermeture doit être après l\'heure d\'ouverture',
            'is_closed.boolean' => 'Le statut fermé doit être un booléen',
        ];
    }
}
