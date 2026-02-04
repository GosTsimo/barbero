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
 * @property int|null $id_user
 * @property bool $is_guest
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
 * @property string|null $guest_phone
 * @property Carbon|null $guest_created_at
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
		'is_guest' => 'bool',
		'date_of_birth' => 'datetime',
		'latitude' => 'float',
		'longitude' => 'float',
		'total_spent' => 'float',
		'is_vip' => 'bool',
		'number_of_visits' => 'int',
		'last_visit_date' => 'datetime',
		'referrals_count' => 'int',
		'guest_created_at' => 'datetime'
	];

	protected $fillable = [
		'name',
		'phone',
		'email',
		'id_user',
		'is_guest',
		'gender',
		'hair_type',
		'beard_type',
		'preferences',
		'date_of_birth',
		'preferred_service',
		'profile_picture_url',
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
		'referrals_count',
		'guest_phone',
		'guest_created_at'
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

	/**
	 * Scope: Get only guest profiles (walk-in)
	 */
	public function scopeGuests($query)
	{
		return $query->where('is_guest', true);
	}

	/**
	 * Scope: Get only registered clients (non-guest)
	 */
	public function scopeRegistered($query)
	{
		return $query->where('is_guest', false);
	}

	/**
	 * Check if client is a guest (walk-in)
	 */
	public function isGuest(): bool
	{
		return $this->is_guest;
	}

	/**
	 * Check if client is registered
	 */
	public function isRegistered(): bool
	{
		return !$this->is_guest;
	}
}
