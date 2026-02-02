<?php

namespace App\Http\Requests\API\V1\SalonOwner;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookingSettingsRequest extends FormRequest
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
            // Booking lead time and advance booking
            'booking_lead_time_hours' => 'nullable|integer|min:0|max:720',
            'cancellation_window_hours' => 'nullable|integer|min:0|max:336',
            
            // Auto confirmation
            'auto_confirm_bookings' => 'nullable|boolean',
            
            // Walk-in settings
            'walk_in_enabled' => 'nullable|boolean',
            'min_booking_delay_hours' => 'nullable|integer|min:0|max:168',
            
            // Slot duration and capacity
            'slot_duration_minutes' => 'nullable|integer|in:15,30,45,60',
            'max_bookings_per_slot' => 'nullable|integer|min:1|max:50',
            'max_bookings_per_day' => 'nullable|integer|min:1|max:200',
            
            // Appointment settings
            'same_day_booking_allowed' => 'nullable|boolean',
            'consecutive_bookings_allowed' => 'nullable|boolean',
            'require_client_confirmation' => 'nullable|boolean',
            
            // Reminder settings
            'send_auto_reminder_before_hours' => 'nullable|integer|min:1|max:72',
            'send_reminder_sms' => 'nullable|boolean',
            'send_reminder_email' => 'nullable|boolean',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'booking_lead_time_hours.integer' => 'Le délai de réservation doit être un nombre entier',
            'booking_lead_time_hours.min' => 'Le délai de réservation doit être au minimum 0 heures',
            'booking_lead_time_hours.max' => 'Le délai de réservation ne peut pas dépasser 720 heures (30 jours)',
            
            'cancellation_window_hours.integer' => 'La fenêtre d\'annulation doit être un nombre entier',
            'cancellation_window_hours.min' => 'La fenêtre d\'annulation doit être au minimum 0 heures',
            'cancellation_window_hours.max' => 'La fenêtre d\'annulation ne peut pas dépasser 336 heures (14 jours)',
            
            'auto_confirm_bookings.boolean' => 'La confirmation automatique doit être vrai ou faux',
            
            'walk_in_enabled.boolean' => 'Les clients occasionnels doivent être vrai ou faux',
            
            'min_booking_delay_hours.integer' => 'Le délai de réservation minimum doit être un nombre entier',
            'min_booking_delay_hours.min' => 'Le délai de réservation minimum doit être au minimum 0 heures',
            'min_booking_delay_hours.max' => 'Le délai de réservation minimum ne peut pas dépasser 168 heures (7 jours)',
            
            'slot_duration_minutes.in' => 'La durée des créneaux doit être 15, 30, 45 ou 60 minutes',
            
            'max_bookings_per_slot.integer' => 'Le nombre maximal de réservations par créneau doit être un nombre entier',
            'max_bookings_per_slot.min' => 'Le nombre maximal de réservations par créneau doit être au minimum 1',
            'max_bookings_per_slot.max' => 'Le nombre maximal de réservations par créneau ne peut pas dépasser 50',
            
            'max_bookings_per_day.integer' => 'Le nombre maximal de réservations par jour doit être un nombre entier',
            'max_bookings_per_day.min' => 'Le nombre maximal de réservations par jour doit être au minimum 1',
            'max_bookings_per_day.max' => 'Le nombre maximal de réservations par jour ne peut pas dépasser 200',
            
            'same_day_booking_allowed.boolean' => 'La réservation le jour même doit être vrai ou faux',
            
            'consecutive_bookings_allowed.boolean' => 'Les réservations consécutives doivent être vrai ou faux',
            
            'require_client_confirmation.boolean' => 'L\'exigence de confirmation du client doit être vrai ou faux',
            
            'send_auto_reminder_before_hours.integer' => 'Le rappel automatique doit être un nombre entier',
            'send_auto_reminder_before_hours.min' => 'Le rappel automatique doit être au minimum 1 heure',
            'send_auto_reminder_before_hours.max' => 'Le rappel automatique ne peut pas dépasser 72 heures',
            
            'send_reminder_sms.boolean' => 'L\'envoi de SMS de rappel doit être vrai ou faux',
            
            'send_reminder_email.boolean' => 'L\'envoi d\'email de rappel doit être vrai ou faux',
        ];
    }
}
