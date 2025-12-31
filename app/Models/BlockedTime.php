<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class BlockedTime
 * 
 * @property int $id_block
 * @property int $id_barber
 * @property Carbon $block_date
 * @property Carbon $start_time
 * @property Carbon $end_time
 * @property string $reason
 * @property string|null $description
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Barber $barber
 *
 * @package App\Models
 */
class BlockedTime extends Model
{
	protected $table = 'blocked_times';
	protected $primaryKey = 'id_block';

	protected $casts = [
		'id_barber' => 'int',
		'block_date' => 'datetime',
		'start_time' => 'datetime',
		'end_time' => 'datetime'
	];

	protected $fillable = [
		'id_barber',
		'block_date',
		'start_time',
		'end_time',
		'reason',
		'description'
	];

	public function barber()
	{
		return $this->belongsTo(Barber::class, 'id_barber');
	}
}
