<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ReasonCode
 * 
 * @property int $id_reason
 * @property string $label
 * @property string $category
 * @property bool $is_active
 * @property Carbon $created_at
 * 
 * @property Collection|Reservation[] $reservations
 *
 * @package App\Models
 */
class ReasonCode extends Model
{
	protected $table = 'reason_codes';
	protected $primaryKey = 'id_reason';
	public $timestamps = false;

	protected $casts = [
		'is_active' => 'bool'
	];

	protected $fillable = [
		'label',
		'category',
		'is_active'
	];

	public function reservations()
	{
		return $this->hasMany(Reservation::class, 'id_reason');
	}
}
