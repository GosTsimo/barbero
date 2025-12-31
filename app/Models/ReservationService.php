<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ReservationService
 * 
 * @property int $id_res_service
 * @property int $id_reservation
 * @property int $id_service
 * @property int $id_barber
 * @property int|null $id_promotion
 * @property float $price_at_booking
 * @property float|null $discounted_price
 * @property int $duration_at_booking
 * @property int $order_index
 * @property string $status
 * @property Carbon|null $start_time
 * @property Carbon|null $end_time
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Barber $barber
 * @property Promotion|null $promotion
 * @property Reservation $reservation
 * @property Service $service
 * @property Collection|BarberEarning[] $barber_earnings
 * @property Collection|ReservationProduct[] $reservation_products
 *
 * @package App\Models
 */
class ReservationService extends Model
{
	protected $table = 'reservation_services';
	protected $primaryKey = 'id_res_service';

	protected $casts = [
		'id_reservation' => 'int',
		'id_service' => 'int',
		'id_barber' => 'int',
		'id_promotion' => 'int',
		'price_at_booking' => 'float',
		'discounted_price' => 'float',
		'duration_at_booking' => 'int',
		'order_index' => 'int',
		'start_time' => 'datetime',
		'end_time' => 'datetime'
	];

	protected $fillable = [
		'id_reservation',
		'id_service',
		'id_barber',
		'id_promotion',
		'price_at_booking',
		'discounted_price',
		'duration_at_booking',
		'order_index',
		'status',
		'start_time',
		'end_time'
	];

	public function barber()
	{
		return $this->belongsTo(Barber::class, 'id_barber');
	}

	public function promotion()
	{
		return $this->belongsTo(Promotion::class, 'id_promotion');
	}

	public function reservation()
	{
		return $this->belongsTo(Reservation::class, 'id_reservation');
	}

	public function service()
	{
		return $this->belongsTo(Service::class, 'id_service');
	}

	public function barber_earnings()
	{
		return $this->hasMany(BarberEarning::class, 'id_res_service');
	}

	public function reservation_products()
	{
		return $this->hasMany(ReservationProduct::class, 'id_res_service');
	}
}
