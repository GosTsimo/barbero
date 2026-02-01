<?php

namespace App\Http\Requests\API\V1\Barber;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBarberProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'years_of_experience' => 'nullable|integer|min:0|max:100',
            'specialization' => 'nullable|string|max:255',
            'status' => 'nullable|in:active,inactive,on_leave',
            'commission_rate' => 'nullable|numeric|min:0.01|max:100',
            'max_daily_appointments' => 'nullable|integer|min:1|max:100',
            'min_booking_delay_hours' => 'nullable|integer|min:0|max:168',
            'walk_in_enabled' => 'nullable|boolean',
            'daily_objective_amount' => 'nullable|numeric|min:0',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'years_of_experience.integer' => 'Les années d\'expérience doivent être un nombre entier',
            'years_of_experience.min' => 'Les années d\'expérience doivent être au minimum 0',
            'specialization.max' => 'La spécialisation ne peut pas dépasser 255 caractères',
            'status.in' => 'Le statut doit être : actif, inactif ou en congé',
            'commission_rate.numeric' => 'Le taux de commission doit être un nombre',
            'commission_rate.min' => 'Le taux de commission doit être supérieur à 0',
            'commission_rate.max' => 'Le taux de commission ne peut pas dépasser 100',
            'max_daily_appointments.integer' => 'Le nombre maximum de rendez-vous doit être un nombre entier',
            'max_daily_appointments.min' => 'Le nombre maximum de rendez-vous doit être au minimum 1',
            'min_booking_delay_hours.integer' => 'Le délai de réservation doit être un nombre entier',
            'min_booking_delay_hours.min' => 'Le délai de réservation ne peut pas être négatif',
            'walk_in_enabled.boolean' => 'La permission pour les accès directs doit être un booléen',
            'daily_objective_amount.numeric' => 'L\'objectif quotidien doit être un nombre',
            'daily_objective_amount.min' => 'L\'objectif quotidien ne peut pas être négatif',
        ];
    }
}
