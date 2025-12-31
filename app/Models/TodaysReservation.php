<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TodaysReservation
 * 
 * @property int $id_reservation
 * @property int $id_client
 * @property int $id_salon
 * @property Carbon $reservation_date
 * @property Carbon $start_time
 * @property Carbon $end_time
 * @property float $total_price
 * @property string $status
 * @property int $client_user_id
 * @property string $client_name
 * @property string|null $client_phone
 * @property string $salon_name
 * @property string $barber_name
 * @property string $service_name
 * @property Carbon|null $service_start_time
 * @property Carbon|null $service_end_time
 * @property string $service_status
 *
 * @package App\Models
 */
class TodaysReservation extends Model
{
	protected $table = 'todays_reservations';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id_reservation' => 'int',
		'id_client' => 'int',
		'id_salon' => 'int',
		'reservation_date' => 'datetime',
		'start_time' => 'datetime',
		'end_time' => 'datetime',
		'total_price' => 'float',
		'client_user_id' => 'int',
		'service_start_time' => 'datetime',
		'service_end_time' => 'datetime'
	];

	protected $fillable = [
		'id_reservation',
		'id_client',
		'id_salon',
		'reservation_date',
		'start_time',
		'end_time',
		'total_price',
		'status',
		'client_user_id',
		'client_name',
		'client_phone',
		'salon_name',
		'barber_name',
		'service_name',
		'service_start_time',
		'service_end_time',
		'service_status'
	];
}
