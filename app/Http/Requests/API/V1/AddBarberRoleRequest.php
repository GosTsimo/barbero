<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class AddBarberRoleRequest extends FormRequest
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
            'id_salon' => 'required|integer|exists:salons,id_salon',
            'years_of_experience' => 'nullable|integer|min:0|max:70',
            'specialization' => 'nullable|string|max:255',
            'biography' => 'nullable|string|max:1000',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'max_daily_appointments' => 'nullable|integer|min:1|max:100',
            'min_booking_delay_hours' => 'nullable|integer|min:0|max:168',
            'walk_in_enabled' => 'nullable|boolean',
            'daily_objective_amount' => 'nullable|numeric|min:0',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'id_user.required' => 'L\'ID utilisateur est requis',
            'id_user.integer' => 'L\'ID utilisateur doit être un nombre entier',
            'id_user.exists' => 'L\'utilisateur spécifié n\'existe pas',

            'id_salon.required' => 'L\'ID salon est requis',
            'id_salon.integer' => 'L\'ID salon doit être un nombre entier',
            'id_salon.exists' => 'Le salon spécifié n\'existe pas',

            'years_of_experience.integer' => 'Les années d\'expérience doivent être un nombre entier',
            'years_of_experience.min' => 'Les années d\'expérience ne peuvent pas être négatives',
            'years_of_experience.max' => 'Les années d\'expérience ne peuvent pas dépasser 70',

            'specialization.string' => 'La spécialisation doit être une chaîne de caractères',
            'specialization.max' => 'La spécialisation ne peut pas dépasser 255 caractères',

            'biography.string' => 'La biographie doit être une chaîne de caractères',
            'biography.max' => 'La biographie ne peut pas dépasser 1000 caractères',

            'commission_rate.numeric' => 'Le taux de commission doit être un nombre',
            'commission_rate.min' => 'Le taux de commission ne peut pas être négatif',
            'commission_rate.max' => 'Le taux de commission ne peut pas dépasser 100',

            'max_daily_appointments.integer' => 'Le nombre maximal de rendez-vous doit être un nombre entier',
            'max_daily_appointments.min' => 'Le nombre maximal de rendez-vous doit être au moins 1',
            'max_daily_appointments.max' => 'Le nombre maximal de rendez-vous ne peut pas dépasser 100',

            'min_booking_delay_hours.integer' => 'Le délai de réservation minimal doit être un nombre entier',
            'min_booking_delay_hours.min' => 'Le délai de réservation minimal ne peut pas être négatif',
            'min_booking_delay_hours.max' => 'Le délai de réservation minimal ne peut pas dépasser 168 heures',

            'walk_in_enabled.boolean' => 'L\'option de client occasionnel doit être vrai ou faux',

            'daily_objective_amount.numeric' => 'L\'objectif quotidien doit être un nombre',
            'daily_objective_amount.min' => 'L\'objectif quotidien ne peut pas être négatif',
        ];
    }
}
