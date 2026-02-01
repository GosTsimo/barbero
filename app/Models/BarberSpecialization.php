<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BarberSpecialization extends Model
{
    use HasFactory;

    protected $table = 'barber_specializations';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'barber_id',
        'name',
        'description',
        'experience_years',
        'is_certified',
        'certification_number',
        'is_featured',
    ];

    protected $casts = [
        'is_certified' => 'boolean',
        'is_featured' => 'boolean',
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
}
