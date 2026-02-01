<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReservationServiceItem extends Model
{
    use HasFactory, SoftDeletes;

    // This is the renamed table from reservation_services
    protected $table = 'reservation_service_items';
    protected $primaryKey = 'id_res_service';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_reservation',
        'id_barber',
        'id_service',
        'price',
        'currency',
        'status',
        'notes',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the reservation
     */
    public function reservation()
    {
        return $this->belongsTo(Reservation::class, 'id_reservation', 'id_reservation');
    }

    /**
     * Get the barber
     */
    public function barber()
    {
        return $this->belongsTo(Barber::class, 'id_barber', 'id_barber');
    }

    /**
     * Get the service
     */
    public function service()
    {
        return $this->belongsTo(Service::class, 'id_service', 'id_service');
    }
}
