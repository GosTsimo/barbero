<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class UserExternalAccount
 * 
 * @property int $id_account
 * @property int $id_user
 * @property string $provider
 * @property string $external_email
 * @property string $access_token
 * @property string|null $refresh_token
 * @property Carbon|null $expires_at
 * @property string|null $scope
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property User $user
 *
 * @package App\Models
 */
class UserExternalAccount extends Model
{
	protected $table = 'user_external_accounts';
	protected $primaryKey = 'id_account';

	protected $casts = [
		'id_user' => 'int',
		'expires_at' => 'datetime'
	];

	protected $hidden = [
		'access_token',
		'refresh_token'
	];

	protected $fillable = [
		'id_user',
		'provider',
		'external_email',
		'access_token',
		'refresh_token',
		'expires_at',
		'scope'
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'id_user');
	}
}
