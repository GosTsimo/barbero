<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class UserDevice
 * 
 * @property int $id_device
 * @property int $id_user
 * @property string|null $expo_push_token
 * @property string|null $device_type
 * @property string|null $device_id
 * @property Carbon $last_active
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property User $user
 *
 * @package App\Models
 */
class UserDevice extends Model
{
	protected $table = 'user_devices';
	protected $primaryKey = 'id_device';

	protected $casts = [
		'id_user' => 'int',
		'last_active' => 'datetime'
	];

	protected $hidden = [
		'expo_push_token'
	];

	protected $fillable = [
		'id_user',
		'expo_push_token',
		'device_type',
		'device_id',
		'last_active'
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'id_user');
	}
}
