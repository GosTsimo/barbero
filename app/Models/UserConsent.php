<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserConsent extends Model
{
    use SoftDeletes;

    protected $table = 'user_consents';

    protected $fillable = [
        'id_user',
        'id_salon',
        'consent_type',
        'consent_description',
        'status',
        'consent_date',
        'revoked_date',
        'version',
        'ip_address',
        'user_agent',
        'channel',
        'revocation_reason',
        'is_explicit',
        'metadata',
        'notes',
    ];

    protected $casts = [
        'consent_date' => 'datetime',
        'revoked_date' => 'datetime',
        'is_explicit' => 'boolean',
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relation: User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    /**
     * Relation: Salon (optional)
     */
    public function salon()
    {
        return $this->belongsTo(Salon::class, 'id_salon', 'id_salon');
    }

    /**
     * Scope: Filter by consent type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('consent_type', $type);
    }

    /**
     * Scope: Active consents
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'accepted')
            ->whereNull('revoked_date');
    }

    /**
     * Scope: Revoked consents
     */
    public function scopeRevoked($query)
    {
        return $query->where('status', 'revoked')
            ->orWhereNotNull('revoked_date');
    }

    /**
     * Scope: Declined consents
     */
    public function scopeDeclined($query)
    {
        return $query->where('status', 'declined');
    }

    /**
     * Scope: Pending consents
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Check if consent is active
     */
    public function isActive(): bool
    {
        return $this->status === 'accepted' && is_null($this->revoked_date);
    }

    /**
     * Check if consent is revoked
     */
    public function isRevoked(): bool
    {
        return $this->status === 'revoked' || !is_null($this->revoked_date);
    }

    /**
     * Revoke consent
     */
    public function revoke($reason = null): void
    {
        $this->update([
            'status' => 'revoked',
            'revoked_date' => now(),
            'revocation_reason' => $reason,
        ]);
    }

    /**
     * Accept consent
     */
    public function accept(): void
    {
        $this->update([
            'status' => 'accepted',
            'consent_date' => now(),
            'is_explicit' => true,
        ]);
    }

    /**
     * Decline consent
     */
    public function decline(): void
    {
        $this->update([
            'status' => 'declined',
            'consent_date' => now(),
            'is_explicit' => true,
        ]);
    }
}
