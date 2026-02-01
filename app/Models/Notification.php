<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Notification
 * 
 * @property int $id_notification
 * @property int $id_user
 * @property string $title
 * @property string $message
 * @property string $type
 * @property string|null $data
 * @property Carbon|null $read_at
 * @property Carbon|null $sent_at
 * @property Carbon|null $delivered_at
 * @property Carbon $created_at
 * 
 * @property User $user
 *
 * @package App\Models
 */
class Notification extends Model
{
	protected $table = 'notifications';
	protected $primaryKey = 'id_notification';
	public $timestamps = true;

	protected $casts = [
		'id_user' => 'int',
		'read_at' => 'datetime',
		'sent_at' => 'datetime',
		'delivered_at' => 'datetime',
		'created_at' => 'datetime',
		'updated_at' => 'datetime',
	];

	protected $fillable = [
		'id_user',
		'title',
		'message',
		'type',
		'data',
		'read_at',
		'sent_at',
		'delivered_at',
		'created_at',
		'updated_at',
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'id_user');
	}
}
