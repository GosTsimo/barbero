<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BarberHoliday extends Model
{
    use SoftDeletes;

    protected $table = 'barber_holidays';
    protected $primaryKey = 'id_barber_holiday';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_barber',
        'start_date',
        'end_date',
        'reason',
        'description',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Relation: Le barber qui a ce congé
     */
    public function barber()
    {
        return $this->belongsTo(Barber::class, 'id_barber', 'id_barber');
    }
}
