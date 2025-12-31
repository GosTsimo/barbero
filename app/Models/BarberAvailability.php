<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class BarberAvailability
 * 
 * @property int $id_barber_availability
 * @property int $id_barber
 * @property int $day_of_week
 * @property Carbon $start_time
 * @property Carbon $end_time
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Barber $barber
 *
 * @package App\Models
 */
class BarberAvailability extends Model
{
	protected $table = 'barber_availabilities';
	protected $primaryKey = 'id_barber_availability';

	protected $casts = [
		'id_barber' => 'int',
		'day_of_week' => 'int',
		'start_time' => 'datetime',
		'end_time' => 'datetime'
	];

	protected $fillable = [
		'id_barber',
		'day_of_week',
		'start_time',
		'end_time'
	];

	public function barber()
	{
		return $this->belongsTo(Barber::class, 'id_barber');
	}
}
