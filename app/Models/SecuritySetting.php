<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SecuritySetting
 *
 * @property int $id_security_setting
 * @property int $id_user
 * @property bool $two_factor_enabled
 * @property string $two_factor_method - "sms", "email", or "app"
 * @property string|null $two_factor_secret
 * @property bool $login_notifications
 * @property bool $profile_public
 * @property bool $show_phone
 * @property bool $show_email
 * @property \Carbon\Carbon|null $last_2fa_verification
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 *
 * @property User $user
 *
 * @package App\Models
 */
class SecuritySetting extends Model
{
    protected $table = 'security_settings';
    protected $primaryKey = 'id_security_setting';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $casts = [
        'id_user' => 'int',
        'two_factor_enabled' => 'bool',
        'login_notifications' => 'bool',
        'profile_public' => 'bool',
        'show_phone' => 'bool',
        'show_email' => 'bool',
        'last_2fa_verification' => 'datetime',
    ];

    protected $fillable = [
        'id_user',
        'two_factor_enabled',
        'two_factor_method',
        'two_factor_secret',
        'login_notifications',
        'profile_public',
        'show_phone',
        'show_email',
        'last_2fa_verification',
    ];

    protected $hidden = [
        'two_factor_secret',
    ];

    /**
     * Relationship: User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
