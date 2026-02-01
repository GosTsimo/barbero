<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNotificationPreferencesRequest extends FormRequest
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
            // Email notifications
            'email_enabled' => 'nullable|boolean',
            'email_new_booking' => 'nullable|boolean',
            'email_booking_cancelled' => 'nullable|boolean',
            'email_booking_rescheduled' => 'nullable|boolean',
            'email_reminder_before' => 'nullable|boolean',
            'email_client_message' => 'nullable|boolean',
            'email_promotions' => 'nullable|boolean',

            // SMS notifications
            'sms_enabled' => 'nullable|boolean',
            'sms_new_booking' => 'nullable|boolean',
            'sms_booking_cancelled' => 'nullable|boolean',
            'sms_booking_rescheduled' => 'nullable|boolean',
            'sms_reminder_before' => 'nullable|boolean',
            'sms_client_message' => 'nullable|boolean',
            'sms_promotions' => 'nullable|boolean',

            // Push notifications
            'push_enabled' => 'nullable|boolean',
            'push_new_booking' => 'nullable|boolean',
            'push_booking_cancelled' => 'nullable|boolean',
            'push_booking_rescheduled' => 'nullable|boolean',
            'push_reminder_before' => 'nullable|boolean',
            'push_client_message' => 'nullable|boolean',
            'push_promotions' => 'nullable|boolean',

            // In-app notifications
            'in_app_enabled' => 'nullable|boolean',
            'in_app_sound_enabled' => 'nullable|boolean',
            'in_app_vibration_enabled' => 'nullable|boolean',

            // Quiet hours
            'quiet_hours_enabled' => 'nullable|boolean',
            'quiet_hours_start_time' => 'nullable|date_format:H:i',
            'quiet_hours_end_time' => 'nullable|date_format:H:i',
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
            'quiet_hours_start_time.date_format' => 'L\'heure de début doit être au format HH:mm',
            'quiet_hours_end_time.date_format' => 'L\'heure de fin doit être au format HH:mm',
        ];
    }
}
