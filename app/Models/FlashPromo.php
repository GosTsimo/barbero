<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlashPromo extends Model
{
    use HasFactory;

    protected $table = 'flash_promos';
    protected $primaryKey = 'id_flash_promo';
    protected $fillable = [
        'id_barber',
        'discount_percentage',
        'services',
        'valid_until',
        'description',
        'status',
    ];

    protected $casts = [
        'services' => 'array',
        'valid_until' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationship: FlashPromo belongs to Barber
     */
    public function barber()
    {
        return $this->belongsTo(Barber::class, 'id_barber', 'id_barber');
    }
}
