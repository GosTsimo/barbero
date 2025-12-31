<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class SalonDashboardStat
 * 
 * @property int $id_salon
 * @property string $name
 * @property float $rating
 * @property int $total_reviews
 * @property int $total_reservations
 * @property int $unique_clients
 * @property float|null $total_revenue
 * @property float|null $avg_reservation_value
 * @property int $total_barbers
 * @property Carbon|null $first_reservation_date
 * @property Carbon|null $last_reservation_date
 *
 * @package App\Models
 */
class SalonDashboardStat extends Model
{
	protected $table = 'salon_dashboard_stats';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id_salon' => 'int',
		'rating' => 'float',
		'total_reviews' => 'int',
		'total_reservations' => 'int',
		'unique_clients' => 'int',
		'total_revenue' => 'float',
		'avg_reservation_value' => 'float',
		'total_barbers' => 'int',
		'first_reservation_date' => 'datetime',
		'last_reservation_date' => 'datetime'
	];

	protected $fillable = [
		'id_salon',
		'name',
		'rating',
		'total_reviews',
		'total_reservations',
		'unique_clients',
		'total_revenue',
		'avg_reservation_value',
		'total_barbers',
		'first_reservation_date',
		'last_reservation_date'
	];
}
