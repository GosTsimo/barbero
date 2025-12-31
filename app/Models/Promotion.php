<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Promotion
 * 
 * @property int $id_promotion
 * @property string $name
 * @property string|null $description
 * @property string $code
 * @property string $discount_type
 * @property float $discount_value
 * @property float|null $min_purchase_amount
 * @property Carbon $start_date
 * @property Carbon $end_date
 * @property int|null $usage_limit
 * @property int $used_count
 * @property bool $is_active
 * @property string|null $applicable_services
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Collection|ReservationService[] $reservation_services
 *
 * @package App\Models
 */
class Promotion extends Model
{
	protected $table = 'promotions';
	protected $primaryKey = 'id_promotion';

	protected $casts = [
		'discount_value' => 'float',
		'min_purchase_amount' => 'float',
		'start_date' => 'datetime',
		'end_date' => 'datetime',
		'usage_limit' => 'int',
		'used_count' => 'int',
		'is_active' => 'bool'
	];

	protected $fillable = [
		'name',
		'description',
		'code',
		'discount_type',
		'discount_value',
		'min_purchase_amount',
		'start_date',
		'end_date',
		'usage_limit',
		'used_count',
		'is_active',
		'applicable_services'
	];

	public function reservation_services()
	{
		return $this->hasMany(ReservationService::class, 'id_promotion');
	}
}
