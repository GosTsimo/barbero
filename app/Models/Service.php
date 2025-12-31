<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Service
 * 
 * @property int $id_service
 * @property int $id_salon
 * @property string $name
 * @property string|null $description
 * @property int $duration
 * @property float $price
 * @property int $id_category
 * @property string $gender_target
 * @property string $skill_level_required
 * @property int $buffer_before_minutes
 * @property int $buffer_after_minutes
 * @property bool $is_active
 * @property int $popularity_score
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Salon $salon
 * @property ServiceCategory $service_category
 * @property Collection|Barber[] $barbers
 * @property Collection|LookbookPost[] $lookbook_posts
 * @property Collection|Reservation[] $reservations
 *
 * @package App\Models
 */
class Service extends Model
{
	protected $table = 'services';
	protected $primaryKey = 'id_service';

	protected $casts = [
		'id_salon' => 'int',
		'duration' => 'int',
		'price' => 'float',
		'id_category' => 'int',
		'buffer_before_minutes' => 'int',
		'buffer_after_minutes' => 'int',
		'is_active' => 'bool',
		'popularity_score' => 'int'
	];

	protected $fillable = [
		'id_salon',
		'name',
		'description',
		'duration',
		'price',
		'id_category',
		'gender_target',
		'skill_level_required',
		'buffer_before_minutes',
		'buffer_after_minutes',
		'is_active',
		'popularity_score'
	];

	public function salon()
	{
		return $this->belongsTo(Salon::class, 'id_salon');
	}

	public function service_category()
	{
		return $this->belongsTo(ServiceCategory::class, 'id_category');
	}

	public function barbers()
	{
		return $this->belongsToMany(Barber::class, 'barber_services', 'id_service', 'id_barber')
					->withPivot('rating', 'review_count', 'is_preferred', 'proficiency_level');
	}

	public function lookbook_posts()
	{
		return $this->hasMany(LookbookPost::class, 'id_service');
	}

	public function reservations()
	{
		return $this->belongsToMany(Reservation::class, 'reservation_services', 'id_service', 'id_reservation')
					->withPivot('id_res_service', 'id_barber', 'id_promotion', 'price_at_booking', 'discounted_price', 'duration_at_booking', 'order_index', 'status', 'start_time', 'end_time')
					->withTimestamps();
	}
}
