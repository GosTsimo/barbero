<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class SalonClosure
 * 
 * @property int $id_closure
 * @property int $id_salon
 * @property Carbon $closure_date
 * @property Carbon|null $start_time
 * @property Carbon|null $end_time
 * @property string $reason
 * @property string|null $description
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Salon $salon
 *
 * @package App\Models
 */
class SalonClosure extends Model
{
	protected $table = 'salon_closures';
	protected $primaryKey = 'id_closure';

	protected $casts = [
		'id_salon' => 'int',
		'closure_date' => 'datetime',
		'start_time' => 'datetime',
		'end_time' => 'datetime'
	];

	protected $fillable = [
		'id_salon',
		'closure_date',
		'start_time',
		'end_time',
		'reason',
		'description'
	];

	public function salon()
	{
		return $this->belongsTo(Salon::class, 'id_salon');
	}
}
