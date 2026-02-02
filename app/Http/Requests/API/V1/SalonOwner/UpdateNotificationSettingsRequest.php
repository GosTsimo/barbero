<?php

namespace App\Http\Requests\API\V1\SalonOwner;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNotificationSettingsRequest extends FormRequest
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
            // Email notifications
            'emailNotifications.enabled' => 'nullable|boolean',
            'emailNotifications.categories.newBooking' => 'nullable|boolean',
            'emailNotifications.categories.bookingCancelled' => 'nullable|boolean',
            'emailNotifications.categories.bookingRescheduled' => 'nullable|boolean',
            'emailNotifications.categories.reminderBefore' => 'nullable|boolean',
            'emailNotifications.categories.clientMessage' => 'nullable|boolean',
            'emailNotifications.categories.promotions' => 'nullable|boolean',
            
            // SMS notifications
            'smsNotifications.enabled' => 'nullable|boolean',
            'smsNotifications.categories.newBooking' => 'nullable|boolean',
            'smsNotifications.categories.bookingCancelled' => 'nullable|boolean',
            'smsNotifications.categories.bookingRescheduled' => 'nullable|boolean',
            'smsNotifications.categories.reminderBefore' => 'nullable|boolean',
            'smsNotifications.categories.clientMessage' => 'nullable|boolean',
            'smsNotifications.categories.promotions' => 'nullable|boolean',
            
            // Push notifications
            'pushNotifications.enabled' => 'nullable|boolean',
            'pushNotifications.categories.newBooking' => 'nullable|boolean',
            'pushNotifications.categories.bookingCancelled' => 'nullable|boolean',
            'pushNotifications.categories.bookingRescheduled' => 'nullable|boolean',
            'pushNotifications.categories.reminderBefore' => 'nullable|boolean',
            'pushNotifications.categories.clientMessage' => 'nullable|boolean',
            'pushNotifications.categories.promotions' => 'nullable|boolean',
            
            // In-app notifications
            'inAppNotifications.enabled' => 'nullable|boolean',
            'inAppNotifications.soundEnabled' => 'nullable|boolean',
            'inAppNotifications.vibrationEnabled' => 'nullable|boolean',
            
            // Quiet hours
            'quietHours.enabled' => 'nullable|boolean',
            'quietHours.startTime' => 'nullable|date_format:H:i',
            'quietHours.endTime' => 'nullable|date_format:H:i',
            
            // Notification frequency and timing
            'reminderTimeBeforeHours' => 'nullable|integer|min:1|max:72',
            'notificationFrequency' => 'nullable|string|in:immediately,hourly,daily,weekly',
            'doNotDisturbEnabled' => 'nullable|boolean',
            'doNotDisturbStartTime' => 'nullable|date_format:H:i',
            'doNotDisturbEndTime' => 'nullable|date_format:H:i',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'emailNotifications.enabled.boolean' => 'Les notifications par email doivent être vrai ou faux',
            'emailNotifications.categories.newBooking.boolean' => 'La catégorie nouvelle réservation doit être vrai ou faux',
            'emailNotifications.categories.bookingCancelled.boolean' => 'La catégorie réservation annulée doit être vrai ou faux',
            'emailNotifications.categories.bookingRescheduled.boolean' => 'La catégorie réservation reprogrammée doit être vrai ou faux',
            'emailNotifications.categories.reminderBefore.boolean' => 'La catégorie rappel doit être vrai ou faux',
            'emailNotifications.categories.clientMessage.boolean' => 'La catégorie message client doit être vrai ou faux',
            'emailNotifications.categories.promotions.boolean' => 'La catégorie promotions doit être vrai ou faux',
            
            'smsNotifications.enabled.boolean' => 'Les notifications par SMS doivent être vrai ou faux',
            'smsNotifications.categories.newBooking.boolean' => 'La catégorie SMS nouvelle réservation doit être vrai ou faux',
            'smsNotifications.categories.bookingCancelled.boolean' => 'La catégorie SMS annulée doit être vrai ou faux',
            'smsNotifications.categories.bookingRescheduled.boolean' => 'La catégorie SMS reprogrammée doit être vrai ou faux',
            'smsNotifications.categories.reminderBefore.boolean' => 'La catégorie SMS rappel doit être vrai ou faux',
            'smsNotifications.categories.clientMessage.boolean' => 'La catégorie SMS message doit être vrai ou faux',
            'smsNotifications.categories.promotions.boolean' => 'La catégorie SMS promotions doit être vrai ou faux',
            
            'pushNotifications.enabled.boolean' => 'Les notifications push doivent être vrai ou faux',
            'pushNotifications.categories.newBooking.boolean' => 'La catégorie push nouvelle réservation doit être vrai ou faux',
            'pushNotifications.categories.bookingCancelled.boolean' => 'La catégorie push annulée doit être vrai ou faux',
            'pushNotifications.categories.bookingRescheduled.boolean' => 'La catégorie push reprogrammée doit être vrai ou faux',
            'pushNotifications.categories.reminderBefore.boolean' => 'La catégorie push rappel doit être vrai ou faux',
            'pushNotifications.categories.clientMessage.boolean' => 'La catégorie push message doit être vrai ou faux',
            'pushNotifications.categories.promotions.boolean' => 'La catégorie push promotions doit être vrai ou faux',
            
            'inAppNotifications.enabled.boolean' => 'Les notifications in-app doivent être vrai ou faux',
            'inAppNotifications.soundEnabled.boolean' => 'Le son in-app doit être vrai ou faux',
            'inAppNotifications.vibrationEnabled.boolean' => 'La vibration in-app doit être vrai ou faux',
            
            'quietHours.enabled.boolean' => 'Les heures calmes doivent être vrai ou faux',
            'quietHours.startTime.date_format' => 'L\'heure de début doit être au format HH:mm',
            'quietHours.endTime.date_format' => 'L\'heure de fin doit être au format HH:mm',
            
            'reminderTimeBeforeHours.integer' => 'Le temps de rappel doit être un nombre entier',
            'reminderTimeBeforeHours.min' => 'Le temps de rappel doit être au minimum 1 heure',
            'reminderTimeBeforeHours.max' => 'Le temps de rappel ne peut pas dépasser 72 heures',
            
            'notificationFrequency.in' => 'La fréquence doit être: immediately, hourly, daily ou weekly',
            
            'doNotDisturbEnabled.boolean' => 'Ne pas déranger doit être vrai ou faux',
            'doNotDisturbStartTime.date_format' => 'L\'heure de début du NDD doit être au format HH:mm',
            'doNotDisturbEndTime.date_format' => 'L\'heure de fin du NDD doit être au format HH:mm',
        ];
    }
}
