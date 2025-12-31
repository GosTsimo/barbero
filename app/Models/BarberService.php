<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class BarberService
 * 
 * @property int $id_barber
 * @property int $id_service
 * @property float|null $rating
 * @property int $review_count
 * @property bool $is_preferred
 * @property string $proficiency_level
 * @property Carbon $created_at
 * 
 * @property Barber $barber
 * @property Service $service
 *
 * @package App\Models
 */
class BarberService extends Model
{
	protected $table = 'barber_services';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id_barber' => 'int',
		'id_service' => 'int',
		'rating' => 'float',
		'review_count' => 'int',
		'is_preferred' => 'bool'
	];

	protected $fillable = [
		'rating',
		'review_count',
		'is_preferred',
		'proficiency_level'
	];

	public function barber()
	{
		return $this->belongsTo(Barber::class, 'id_barber');
	}

	public function service()
	{
		return $this->belongsTo(Service::class, 'id_service');
	}
}
