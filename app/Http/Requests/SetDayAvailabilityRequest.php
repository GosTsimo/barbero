<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SetDayAvailabilityRequest extends FormRequest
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
            'day_of_week' => 'required|integer|min:0|max:6',
            'opening_time' => 'nullable|date_format:H:i|required_if:is_closed,false',
            'closing_time' => 'nullable|date_format:H:i|required_if:is_closed,false',
            'is_closed' => 'required|boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'day_of_week.required' => 'Le jour de la semaine est requis.',
            'day_of_week.integer' => 'Le jour de la semaine doit être un nombre entier.',
            'day_of_week.min' => 'Le jour de la semaine doit être entre 0 et 6.',
            'day_of_week.max' => 'Le jour de la semaine doit être entre 0 et 6.',
            'opening_time.date_format' => 'L\'heure d\'ouverture doit être au format HH:mm.',
            'opening_time.required_if' => 'L\'heure d\'ouverture est requise quand le salon est ouvert.',
            'closing_time.date_format' => 'L\'heure de fermeture doit être au format HH:mm.',
            'closing_time.required_if' => 'L\'heure de fermeture est requise quand le salon est ouvert.',
            'is_closed.required' => 'Le statut d\'ouverture est requis.',
            'is_closed.boolean' => 'Le statut d\'ouverture doit être un booléen.',
        ];
    }
}
