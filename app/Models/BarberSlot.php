<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarberSlot extends Model
{
    use HasFactory;

    protected $table = 'barber_slots';
    protected $primaryKey = 'id_barber_slot';
    protected $fillable = [
        'id_barber',
        'slot_date',
        'start_time',
        'end_time',
        'is_urgent',
        'status',
    ];

    protected $casts = [
        'slot_date' => 'date',
        'is_urgent' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationship: BarberSlot belongs to Barber
     */
    public function barber()
    {
        return $this->belongsTo(Barber::class, 'id_barber', 'id_barber');
    }
}
