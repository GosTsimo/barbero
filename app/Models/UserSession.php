<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class UserSession
 *
 * @property int $id_session
 * @property int $id_user
 * @property string $token_hash
 * @property string|null $device_name
 * @property string|null $browser
 * @property string|null $os
 * @property string|null $ip_address
 * @property \Carbon\Carbon|null $last_activity
 * @property \Carbon\Carbon|null $expires_at
 * @property bool $is_active
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 *
 * @property User $user
 *
 * @package App\Models
 */
class UserSession extends Model
{
    protected $table = 'user_sessions';
    protected $primaryKey = 'id_session';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $casts = [
        'id_user' => 'int',
        'last_activity' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'bool',
    ];

    protected $fillable = [
        'id_user',
        'token_hash',
        'device_name',
        'browser',
        'os',
        'ip_address',
        'last_activity',
        'expires_at',
        'is_active',
    ];

    protected $hidden = [
        'token_hash',
    ];

    /**
     * Relationship: User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    /**
     * Scope: Active sessions only
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });
    }
}
