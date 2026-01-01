<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class PasswordResetToken extends Model
{
    protected $table = 'password_reset_tokens';
    protected $primaryKey = 'id_token';
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'token_type',
        'token_hash',
        'otp_code',
        'verification_method',
        'contact_info',
        'purpose',
        'attempts_count',
        'max_attempts',
        'is_used',
        'is_revoked',
        'created_at',
        'expires_at',
        'used_at',
        'revoked_at',
        'ip_address',
        'user_agent',
        'device_fingerprint',
        'location_data',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'attempts_count' => 'integer',
        'max_attempts' => 'integer',
        'is_used' => 'boolean',
        'is_revoked' => 'boolean',
        'created_at' => 'datetime',
        'expires_at' => 'datetime',
        'used_at' => 'datetime',
        'revoked_at' => 'datetime',
        'location_data' => 'json',
    ];

    /**
     * Relation avec User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    /**
     * Vérifier si le token est expiré
     */
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Vérifier si le token est valide
     */
    public function isValid(): bool
    {
        return !$this->is_used 
            && !$this->is_revoked 
            && !$this->isExpired() 
            && $this->attempts_count < $this->max_attempts;
    }

    /**
     * Vérifier si les tentatives sont épuisées
     */
    public function hasMaxAttemptsReached(): bool
    {
        return $this->attempts_count >= $this->max_attempts;
    }

    /**
     * Incrémenter le compteur de tentatives
     */
    public function incrementAttempts(): void
    {
        $this->increment('attempts_count');
    }

    /**
     * Marquer comme utilisé
     */
    public function markAsUsed(): void
    {
        $this->update([
            'is_used' => true,
            'used_at' => Carbon::now(),
        ]);
    }

    /**
     * Révoquer le token
     */
    public function revoke(): void
    {
        $this->update([
            'is_revoked' => true,
            'revoked_at' => Carbon::now(),
        ]);
    }

    /**
     * Scope: Tokens valides (non expirés, non utilisés, tentatives OK)
     */
    public function scopeValid($query)
    {
        return $query->where('is_used', false)
                     ->where('is_revoked', false)
                     ->where('expires_at', '>', Carbon::now())
                     ->whereRaw('attempts_count < max_attempts');
    }

    /**
     * Scope: Tokens non utilisés
     */
    public function scopeUnused($query)
    {
        return $query->where('is_used', false);
    }

    /**
     * Scope: Tokens d'un type spécifique
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('token_type', $type);
    }

    /**
     * Scope: Tokens pour un utilisateur
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope: Tokens par email
     */
    public function scopeByContact($query, $contact)
    {
        return $query->where('contact_info', $contact);
    }
}
