<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Conversation
 * 
 * @property int $id_conversation
 * @property int $participant_one
 * @property int $participant_two
 * @property Carbon $last_message_at
 * @property int $unread_count_one
 * @property int $unread_count_two
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property User $user
 * @property Collection|Message[] $messages
 *
 * @package App\Models
 */
class Conversation extends Model
{
	protected $table = 'conversations';
	protected $primaryKey = 'id_conversation';

	protected $casts = [
		'participant_one' => 'int',
		'participant_two' => 'int',
		'last_message_at' => 'datetime',
		'unread_count_one' => 'int',
		'unread_count_two' => 'int'
	];

	protected $fillable = [
		'participant_one',
		'participant_two',
		'last_message_at',
		'unread_count_one',
		'unread_count_two'
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'participant_two');
	}

	public function messages()
	{
		return $this->hasMany(Message::class, 'id_conversation');
	}
}
