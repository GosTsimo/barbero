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
        'client_ids',
        'is_bulk_promo',
        'valid_until',
        'description',
        'status',
    ];

    protected $casts = [
        'services' => 'array',
        'client_ids' => 'array',
        'is_bulk_promo' => 'bool',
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

    /**
     * Get clients associated with this promo
     */
    public function getClientsAttribute()
    {
        if (empty($this->client_ids)) {
            return collect();
        }
        return Client::whereIn('id_clients', $this->client_ids)->get();
    }
}
