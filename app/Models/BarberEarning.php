<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class BarberEarning
 * 
 * @property int $id_earnings
 * @property int $id_barber
 * @property int $id_res_service
 * @property float $commission_rate
 * @property float $amount_earned
 * @property string $status
 * @property Carbon|null $payment_date
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Barber $barber
 * @property ReservationService $reservation_service
 *
 * @package App\Models
 */
class BarberEarning extends Model
{
	protected $table = 'barber_earnings';
	protected $primaryKey = 'id_earnings';

	protected $casts = [
		'id_barber' => 'int',
		'id_res_service' => 'int',
		'commission_rate' => 'float',
		'amount_earned' => 'float',
		'payment_date' => 'datetime'
	];

	protected $fillable = [
		'id_barber',
		'id_res_service',
		'commission_rate',
		'amount_earned',
		'status',
		'payment_date'
	];

	public function barber()
	{
		return $this->belongsTo(Barber::class, 'id_barber');
	}

	public function reservation_service()
	{
		return $this->belongsTo(ReservationService::class, 'id_res_service');
	}
}
