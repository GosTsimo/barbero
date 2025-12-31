<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Message
 * 
 * @property int $id_message
 * @property int $id_conversation
 * @property int $sender_id
 * @property string $content
 * @property string $message_type
 * @property string|null $media_url
 * @property bool $is_read
 * @property Carbon|null $read_at
 * @property Carbon|null $delivered_at
 * @property Carbon $created_at
 * 
 * @property Conversation $conversation
 * @property User $user
 *
 * @package App\Models
 */
class Message extends Model
{
	protected $table = 'messages';
	protected $primaryKey = 'id_message';
	public $timestamps = false;

	protected $casts = [
		'id_conversation' => 'int',
		'sender_id' => 'int',
		'is_read' => 'bool',
		'read_at' => 'datetime',
		'delivered_at' => 'datetime'
	];

	protected $fillable = [
		'id_conversation',
		'sender_id',
		'content',
		'message_type',
		'media_url',
		'is_read',
		'read_at',
		'delivered_at'
	];

	public function conversation()
	{
		return $this->belongsTo(Conversation::class, 'id_conversation');
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'sender_id');
	}
}
