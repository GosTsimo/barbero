<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAvailabilitySettingsRequest extends FormRequest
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
            'min_booking_delay_hours' => 'sometimes|integer|min:0|max:168',
            'max_daily_appointments' => 'sometimes|integer|min:1|max:100',
            'walk_in_enabled' => 'sometimes|boolean',
            'buffer_before_minutes' => 'nullable|integer|min:0|max:180',
            'buffer_after_minutes' => 'nullable|integer|min:0|max:180',
            'auto_confirmation_enabled' => 'sometimes|boolean',
            'advance_booking_limit_days' => 'nullable|integer|min:1|max:365',
            'allow_same_day_booking' => 'sometimes|boolean',
            'require_client_confirmation' => 'sometimes|boolean'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'min_booking_delay_hours.integer' => 'Le délai minimum de réservation doit être un nombre entier',
            'min_booking_delay_hours.min' => 'Le délai minimum de réservation doit être >= 0',
            'min_booking_delay_hours.max' => 'Le délai minimum de réservation ne peut pas dépasser 168 heures',
            'max_daily_appointments.integer' => 'Le nombre maximum de rendez-vous par jour doit être un entier',
            'max_daily_appointments.min' => 'Le nombre maximum de rendez-vous par jour doit être >= 1',
            'max_daily_appointments.max' => 'Le nombre maximum de rendez-vous par jour ne peut pas dépasser 100',
            'walk_in_enabled.boolean' => 'Le paramètre walk-in doit être true ou false',
            'buffer_before_minutes.integer' => 'Le délai avant doit être un nombre entier de minutes',
            'buffer_before_minutes.min' => 'Le délai avant doit être >= 0',
            'buffer_before_minutes.max' => 'Le délai avant ne peut pas dépasser 180 minutes',
            'buffer_after_minutes.integer' => 'Le délai après doit être un nombre entier de minutes',
            'buffer_after_minutes.min' => 'Le délai après doit être >= 0',
            'buffer_after_minutes.max' => 'Le délai après ne peut pas dépasser 180 minutes',
            'auto_confirmation_enabled.boolean' => 'La confirmation automatique doit être true ou false',
            'advance_booking_limit_days.integer' => 'La limite de réservation anticipée doit être un nombre entier',
            'advance_booking_limit_days.min' => 'La limite de réservation anticipée doit être >= 1',
            'advance_booking_limit_days.max' => 'La limite de réservation anticipée ne peut pas dépasser 365 jours',
            'allow_same_day_booking.boolean' => 'L\'autorisation de réservation le même jour doit être true ou false',
            'require_client_confirmation.boolean' => 'L\'exigence de confirmation client doit être true ou false'
        ];
    }
}
