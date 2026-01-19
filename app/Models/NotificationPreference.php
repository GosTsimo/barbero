<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class NotificationPreference
 *
 * @property int $id_notification_preference
 * @property int $id_user
 * @property bool $email_enabled
 * @property bool $email_new_booking
 * @property bool $email_booking_cancelled
 * @property bool $email_booking_rescheduled
 * @property bool $email_reminder_before
 * @property bool $email_client_message
 * @property bool $email_promotions
 * @property bool $sms_enabled
 * @property bool $sms_new_booking
 * @property bool $sms_booking_cancelled
 * @property bool $sms_booking_rescheduled
 * @property bool $sms_reminder_before
 * @property bool $sms_client_message
 * @property bool $sms_promotions
 * @property bool $push_enabled
 * @property bool $push_new_booking
 * @property bool $push_booking_cancelled
 * @property bool $push_booking_rescheduled
 * @property bool $push_reminder_before
 * @property bool $push_client_message
 * @property bool $push_promotions
 * @property bool $in_app_enabled
 * @property bool $in_app_sound_enabled
 * @property bool $in_app_vibration_enabled
 * @property bool $quiet_hours_enabled
 * @property string|null $quiet_hours_start_time
 * @property string|null $quiet_hours_end_time
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 *
 * @property User $user
 *
 * @package App\Models
 */
class NotificationPreference extends Model
{
    protected $table = 'notification_preferences';
    protected $primaryKey = 'id_notification_preference';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $casts = [
        'id_user' => 'int',
        'email_enabled' => 'bool',
        'email_new_booking' => 'bool',
        'email_booking_cancelled' => 'bool',
        'email_booking_rescheduled' => 'bool',
        'email_reminder_before' => 'bool',
        'email_client_message' => 'bool',
        'email_promotions' => 'bool',
        'sms_enabled' => 'bool',
        'sms_new_booking' => 'bool',
        'sms_booking_cancelled' => 'bool',
        'sms_booking_rescheduled' => 'bool',
        'sms_reminder_before' => 'bool',
        'sms_client_message' => 'bool',
        'sms_promotions' => 'bool',
        'push_enabled' => 'bool',
        'push_new_booking' => 'bool',
        'push_booking_cancelled' => 'bool',
        'push_booking_rescheduled' => 'bool',
        'push_reminder_before' => 'bool',
        'push_client_message' => 'bool',
        'push_promotions' => 'bool',
        'in_app_enabled' => 'bool',
        'in_app_sound_enabled' => 'bool',
        'in_app_vibration_enabled' => 'bool',
        'quiet_hours_enabled' => 'bool',
        'reminder_time_hours' => 'int',
    ];

    protected $fillable = [
        'id_user',
        'email_enabled',
        'email_new_booking',
        'email_booking_cancelled',
        'email_booking_rescheduled',
        'email_reminder_before',
        'email_client_message',
        'email_promotions',
        'sms_enabled',
        'sms_new_booking',
        'sms_booking_cancelled',
        'sms_booking_rescheduled',
        'sms_reminder_before',
        'sms_client_message',
        'sms_promotions',
        'push_enabled',
        'push_new_booking',
        'push_booking_cancelled',
        'push_booking_rescheduled',
        'push_reminder_before',
        'push_client_message',
        'push_promotions',
        'in_app_enabled',
        'in_app_sound_enabled',
        'in_app_vibration_enabled',
        'quiet_hours_enabled',
        'quiet_hours_start_time',
        'quiet_hours_end_time',
        'reminder_time_hours',
    ];

    /**
     * Relationship: User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    /**
     * Convert to API response format
     */
    public function toArray()
    {
        return [
            'id_notification_preference' => $this->id_notification_preference,
            'id_user' => $this->id_user,
            'emailNotifications' => [
                'enabled' => $this->email_enabled,
                'categories' => [
                    'newBooking' => $this->email_new_booking,
                    'bookingCancelled' => $this->email_booking_cancelled,
                    'bookingRescheduled' => $this->email_booking_rescheduled,
                    'reminderBefore' => $this->email_reminder_before,
                    'clientMessage' => $this->email_client_message,
                    'promotions' => $this->email_promotions,
                ]
            ],
            'smsNotifications' => [
                'enabled' => $this->sms_enabled,
                'categories' => [
                    'newBooking' => $this->sms_new_booking,
                    'bookingCancelled' => $this->sms_booking_cancelled,
                    'bookingRescheduled' => $this->sms_booking_rescheduled,
                    'reminderBefore' => $this->sms_reminder_before,
                    'clientMessage' => $this->sms_client_message,
                    'promotions' => $this->sms_promotions,
                ]
            ],
            'pushNotifications' => [
                'enabled' => $this->push_enabled,
                'categories' => [
                    'newBooking' => $this->push_new_booking,
                    'bookingCancelled' => $this->push_booking_cancelled,
                    'bookingRescheduled' => $this->push_booking_rescheduled,
                    'reminderBefore' => $this->push_reminder_before,
                    'clientMessage' => $this->push_client_message,
                    'promotions' => $this->push_promotions,
                ]
            ],
            'inAppNotifications' => [
                'enabled' => $this->in_app_enabled,
                'soundEnabled' => $this->in_app_sound_enabled,
                'vibrationEnabled' => $this->in_app_vibration_enabled,
            ],
            'quietHours' => [
                'enabled' => $this->quiet_hours_enabled,
                'startTime' => $this->quiet_hours_start_time,
                'endTime' => $this->quiet_hours_end_time,
            ]
        ];
    }
}
