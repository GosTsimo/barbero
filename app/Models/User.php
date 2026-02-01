<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Auth\Authenticatable as AuthenticatableTrait;
use Laravel\Sanctum\HasApiTokens;

/**
 * Class User
 * 
 * @property int $id_user
 * @property string $email
 * @property string|null $phone_number
 * @property string $password_hash
 * @property string $primary_role
 * @property string $name
 * @property string|null $profile_picture_url
 * @property string|null $active_roles
 * @property string|null $roles_data
 * @property bool $is_active
 * @property bool $is_deleted
 * @property string $language
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon|null $last_login
 * 
 * @property Collection|AnalyticsEvent[] $analytics_events
 * @property Barber|null $barber
 * @property Client|null $client
 * @property Collection|Conversation[] $conversations
 * @property Collection|Message[] $messages
 * @property Collection|Notification[] $notifications
 * @property SalonOwner|null $salon_owner
 * @property Collection|SalonStatusHistory[] $salon_status_histories
 * @property Collection|StockMovement[] $stock_movements
 * @property Collection|SystemLog[] $system_logs
 * @property Collection|UserDevice[] $user_devices
 * @property Collection|UserExternalAccount[] $user_external_accounts
 *
 * @package App\Models
 */
class User extends Model implements Authenticatable
{
	use HasApiTokens, AuthenticatableTrait;

	protected $table = 'users';
	protected $primaryKey = 'id_user';
	public $timestamps = true;

	// Authentication configuration
	protected $hidden = ['password_hash'];
	protected $authPassword = 'password_hash';
	protected $keyName = 'id_user';

	protected $casts = [
		'is_active' => 'bool',
		'is_deleted' => 'bool',
		'last_login' => 'datetime'
	];

	protected $fillable = [
		'email',
		'phone_number',
		'password_hash',
		'primary_role',
		'name',
		'profile_picture_url',
		'active_roles',
		'roles_data',
		'is_active',
		'is_deleted',
		'language',
		'last_login'
	];

	public function analytics_events()
	{
		return $this->hasMany(AnalyticsEvent::class);
	}

	public function barber()
	{
		return $this->hasOne(Barber::class, 'id_user');
	}

	public function client()
	{
		return $this->hasOne(Client::class, 'id_user');
	}

	public function conversations()
	{
		return $this->hasMany(Conversation::class, 'participant_two');
	}

	public function messages()
	{
		return $this->hasMany(Message::class, 'sender_id');
	}

	public function notifications()
	{
		return $this->hasMany(Notification::class, 'id_user');
	}

	public function salon_owner()
	{
		return $this->hasOne(SalonOwner::class, 'id_user');
	}

	public function salon_status_histories()
	{
		return $this->hasMany(SalonStatusHistory::class, 'changed_by_id_user');
	}

	public function stock_movements()
	{
		return $this->hasMany(StockMovement::class, 'id_user');
	}

	public function system_logs()
	{
		return $this->hasMany(SystemLog::class, 'id_user');
	}

	public function user_devices()
	{
		return $this->hasMany(UserDevice::class, 'id_user');
	}

	public function user_external_accounts()
	{
		return $this->hasMany(UserExternalAccount::class, 'id_user');
	}

	public function user_favorites()
	{
		return $this->hasMany(UserFavorite::class, 'user_id', 'id_user');
	}

	public function favorite_salons()
	{
		return $this->belongsToMany(
			Salon::class,
			'user_favorites',
			'user_id',
			'salon_id',
			'id_user',
			'id_salon'
		)->withPivot('category', 'notes', 'rating_personal', 'visit_count', 'last_visited', 'is_notified')
		->withTimestamps();
	}

	public function notification_preference()
	{
		return $this->hasOne(NotificationPreference::class, 'id_user');
	}

	public function user_preference()
	{
		return $this->hasOne(UserPreference::class, 'id_user');
	}

	public function security_settings()
	{
		return $this->hasOne(SecuritySetting::class, 'id_user');
	}

	public function roles()
	{
		return $this->belongsToMany(
			Role::class,
			'role_user',
			'user_id',
			'role_id',
			'id_user',
			'id_role'
		)->withTimestamps();
	}
}
