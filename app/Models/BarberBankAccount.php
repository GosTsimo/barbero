<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BarberBankAccount extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'barber_bank_accounts';
    protected $primaryKey = 'id_account';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'barber_id',
        'account_holder_name',
        'bank_name',
        'account_number',
        'iban',
        'swift_code',
        'account_type',
        'is_primary',
        'is_verified',
        'verified_at',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the barber
     */
    public function barber(): BelongsTo
    {
        return $this->belongsTo(Barber::class, 'barber_id', 'id_barber');
    }

    /**
     * Get primary bank account for a barber
     */
    public function scopePrimary($query)
    {
        return $query->where('is_primary', true);
    }

    /**
     * Get verified accounts
     */
    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }
}
