<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class SalonStatusHistory
 * 
 * @property int $id_status_history
 * @property int $id_salon
 * @property string|null $old_status
 * @property string $new_status
 * @property string|null $reason
 * @property int $changed_by_id_user
 * @property Carbon $created_at
 * 
 * @property Salon $salon
 * @property User $user
 *
 * @package App\Models
 */
class SalonStatusHistory extends Model
{
	protected $table = 'salon_status_history';
	protected $primaryKey = 'id_status_history';
	public $timestamps = false;

	protected $casts = [
		'id_salon' => 'int',
		'changed_by_id_user' => 'int'
	];

	protected $fillable = [
		'id_salon',
		'old_status',
		'new_status',
		'reason',
		'changed_by_id_user'
	];

	public function salon()
	{
		return $this->belongsTo(Salon::class, 'id_salon');
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'changed_by_id_user');
	}
}
