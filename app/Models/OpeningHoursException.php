<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpeningHoursException extends Model
{
    use HasFactory;

    protected $table = 'opening_hours_exceptions';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'salon_id',
        'date',
        'type',
        'opening_time',
        'closing_time',
        'reason',
    ];

    protected $casts = [
        'date' => 'date',
        'opening_time' => 'datetime',
        'closing_time' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the salon
     */
    public function salon(): BelongsTo
    {
        return $this->belongsTo(Salon::class, 'salon_id', 'id_salon');
    }
}
