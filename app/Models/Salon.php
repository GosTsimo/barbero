<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Salon
 * 
 * @property int $id_salon
 * @property int $id_owner
 * @property string $name
 * @property string|null $description
 * @property string|null $logo_url
 * @property string $address
 * @property string $city
 * @property string|null $postal_code
 * @property float|null $latitude
 * @property float|null $longitude
 * @property string $phone
 * @property string $email
 * @property string|null $website
 * @property string $currency
 * @property int $cancellation_window_hours
 * @property bool $is_active
 * @property string $status
 * @property float $rating
 * @property int $total_reviews
 * @property string|null $price_range
 * @property int|null $capacity
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property SalonOwner $salon_owner
 * @property Collection|Barber[] $barbers
 * @property Collection|Inventory[] $inventories
 * @property Collection|Reservation[] $reservations
 * @property Collection|Review[] $reviews
 * @property Collection|SalonAvailability[] $salon_availabilities
 * @property Collection|SalonClosure[] $salon_closures
 * @property Collection|SalonStatusHistory[] $salon_status_histories
 * @property Collection|Service[] $services
 *
 * @package App\Models
 */
class Salon extends Model
{
	protected $table = 'salons';
	protected $primaryKey = 'id_salon';

	protected $casts = [
		'id_owner' => 'int',
		'latitude' => 'float',
		'longitude' => 'float',
		'cancellation_window_hours' => 'int',
		'is_active' => 'bool',
		'rating' => 'float',
		'total_reviews' => 'int',
		'capacity' => 'int'
	];

	protected $fillable = [
		'id_owner',
		'name',
		'description',
		'logo_url',
		'address',
		'city',
		'postal_code',
		'latitude',
		'longitude',
		'phone',
		'email',
		'website',
		'currency',
		'cancellation_window_hours',
		'is_active',
		'status',
		'rating',
		'total_reviews',
		'price_range',
		'capacity'
	];

	public function salon_owner()
	{
		return $this->belongsTo(SalonOwner::class, 'id_owner');
	}

	public function barbers()
	{
		return $this->hasMany(Barber::class, 'id_salon');
	}

	public function inventories()
	{
		return $this->hasMany(Inventory::class, 'id_salon');
	}

	public function reservations()
	{
		return $this->hasMany(Reservation::class, 'id_salon');
	}

	public function reviews()
	{
		return $this->hasMany(Review::class, 'id_salon');
	}

	public function salon_availabilities()
	{
		return $this->hasMany(SalonAvailability::class, 'id_salon');
	}

	public function salon_closures()
	{
		return $this->hasMany(SalonClosure::class, 'id_salon');
	}

	public function salon_status_histories()
	{
		return $this->hasMany(SalonStatusHistory::class, 'id_salon');
	}

	public function services()
	{
		return $this->hasMany(Service::class, 'id_salon');
	}

	public function user_favorites()
	{
		return $this->hasMany(UserFavorite::class, 'salon_id', 'id_salon');
	}

	public function favorited_by_users()
	{
		return $this->belongsToMany(
			User::class,
			'user_favorites',
			'salon_id',
			'user_id',
			'id_salon',
			'id_user'
		)->withPivot('category', 'notes', 'rating_personal', 'visit_count', 'last_visited', 'is_notified')
		->withTimestamps();
	}

	/**
	 * Get the count of users who have favorited this salon
	 */
	public function getFavoritesCountAttribute()
	{
		return $this->user_favorites()->count();
	}

	/**
	 * Get the count of unique visitors who have been to this salon
	 */
	public function getUniqueVisitorsCountAttribute()
	{
		return $this->user_favorites()->whereNotNull('last_visited')->distinct('user_id')->count();
	}
}
