<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class SalonOwner
 * 
 * @property int $id_owner
 * @property int $id_user
 * @property string $business_name
 * @property bool $verified
 * @property Carbon|null $verification_date
 * @property string|null $tax_id
 * @property string|null $bank_account_info
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property User $user
 * @property Collection|Salon[] $salons
 *
 * @package App\Models
 */
class SalonOwner extends Model
{
	protected $table = 'salon_owners';
	protected $primaryKey = 'id_owner';

	protected $casts = [
		'id_user' => 'int',
		'verified' => 'bool',
		'verification_date' => 'datetime'
	];

	protected $fillable = [
		'id_user',
		'business_name',
		'verified',
		'verification_date',
		'tax_id',
		'bank_account_info'
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'id_user');
	}

	public function salons()
	{
		return $this->hasMany(Salon::class, 'id_owner');
	}
}
