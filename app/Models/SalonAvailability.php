<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class SalonAvailability
 * 
 * @property int $id_salon_availability
 * @property int $id_salon
 * @property int $day_of_week
 * @property Carbon $opening_time
 * @property Carbon $closing_time
 * @property bool $is_closed
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Salon $salon
 *
 * @package App\Models
 */
class SalonAvailability extends Model
{
	protected $table = 'salon_availabilities';
	protected $primaryKey = 'id_salon_availability';

	protected $casts = [
		'id_salon' => 'int',
		'day_of_week' => 'int',
		'opening_time' => 'datetime',
		'closing_time' => 'datetime',
		'is_closed' => 'bool'
	];

	protected $fillable = [
		'id_salon',
		'day_of_week',
		'opening_time',
		'closing_time',
		'is_closed'
	];

	public function salon()
	{
		return $this->belongsTo(Salon::class, 'id_salon');
	}
}
