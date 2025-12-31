<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class SystemLog
 * 
 * @property int $id_log
 * @property int|null $id_user
 * @property string $action_type
 * @property string|null $table_name
 * @property int|null $record_id
 * @property string|null $old_value
 * @property string|null $new_value
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property Carbon $created_at
 * 
 * @property User|null $user
 *
 * @package App\Models
 */
class SystemLog extends Model
{
	protected $table = 'system_logs';
	protected $primaryKey = 'id_log';
	public $timestamps = false;

	protected $casts = [
		'id_user' => 'int',
		'record_id' => 'int'
	];

	protected $fillable = [
		'id_user',
		'action_type',
		'table_name',
		'record_id',
		'old_value',
		'new_value',
		'ip_address',
		'user_agent'
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'id_user');
	}
}
