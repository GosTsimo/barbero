<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Client
 * 
 * @property int $id_clients
 * @property int $id_user
 * @property string|null $hair_type
 * @property string|null $beard_type
 * @property string|null $preferences
 * @property Carbon|null $date_of_birth
 * @property string|null $address
 * @property string|null $city
 * @property string|null $country
 * @property float|null $latitude
 * @property float|null $longitude
 * @property float $total_spent
 * @property bool $is_vip
 * @property int $number_of_visits
 * @property Carbon|null $last_visit_date
 * @property string|null $referral_code
 * @property int $referrals_count
 * 
 * @property User $user
 * @property Collection|ClientGallery[] $client_galleries
 * @property Collection|LoyaltyPoint[] $loyalty_points
 * @property Collection|Reservation[] $reservations
 * @property Collection|Review[] $reviews
 *
 * @package App\Models
 */
class Client extends Model
{
	protected $table = 'clients';
	protected $primaryKey = 'id_clients';
	public $timestamps = false;

	protected $casts = [
		'id_user' => 'int',
		'date_of_birth' => 'datetime',
		'latitude' => 'float',
		'longitude' => 'float',
		'total_spent' => 'float',
		'is_vip' => 'bool',
		'number_of_visits' => 'int',
		'last_visit_date' => 'datetime',
		'referrals_count' => 'int'
	];

	protected $fillable = [
		'id_user',
		'hair_type',
		'beard_type',
		'preferences',
		'date_of_birth',
		'address',
		'city',
		'country',
		'latitude',
		'longitude',
		'total_spent',
		'is_vip',
		'number_of_visits',
		'last_visit_date',
		'referral_code',
		'referrals_count'
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'id_user');
	}

	public function client_galleries()
	{
		return $this->hasMany(ClientGallery::class, 'id_client');
	}

	public function loyalty_points()
	{
		return $this->hasMany(LoyaltyPoint::class, 'id_client');
	}

	public function reservations()
	{
		return $this->hasMany(Reservation::class, 'id_client');
	}

	public function reviews()
	{
		return $this->hasMany(Review::class, 'id_client');
	}
}
