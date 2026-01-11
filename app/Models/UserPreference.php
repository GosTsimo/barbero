<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class UserPreference
 *
 * @property int $id_preference
 * @property int $id_user
 * @property bool $notifications
 * @property bool $email_updates
 * @property bool $sms_reminders
 * @property bool $promotional_offers
 * @property string $theme_mode
 * @property string $language
 * @property string $timezone
 * @property string $color_scheme
 * @property string $date_format
 * @property string $time_format
 * @property bool $auto_booking_confirmation
 * @property string $profile_visibility
 * @property bool $show_online_status
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property User $user
 *
 * @package App\Models
 */
class UserPreference extends Model
{
    protected $table = 'user_preferences';
    protected $primaryKey = 'id_preference';

    protected $casts = [
        'notifications' => 'bool',
        'email_updates' => 'bool',
        'sms_reminders' => 'bool',
        'promotional_offers' => 'bool',
        'auto_booking_confirmation' => 'bool',
        'show_online_status' => 'bool',
    ];

    protected $fillable = [
        'id_user',
        'notifications',
        'email_updates',
        'sms_reminders',
        'promotional_offers',
        'theme_mode',
        'language',
        'timezone',
        'color_scheme',
        'date_format',
        'time_format',
        'auto_booking_confirmation',
        'profile_visibility',
        'show_online_status',
    ];

    /**
     * Relationship: User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
