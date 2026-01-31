<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Barber
 * 
 * @property int $id_barber
 * @property int $id_user
 * @property int $id_salon
 * @property int|null $years_of_experience
 * @property string|null $biography
 * @property string|null $specialization
 * @property float $average_rating
 * @property int $number_of_reviews
 * @property string $status
 * @property bool $is_owner
 * @property string|null $qr_code_url
 * @property float $commission_rate
 * @property int $max_daily_appointments
 * @property int $min_booking_delay_hours
 * @property bool $walk_in_enabled
 * @property float $daily_objective_amount
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Salon $salon
 * @property User $user
 * @property Collection|BarberAvailability[] $barber_availabilities
 * @property Collection|BarberEarning[] $barber_earnings
 * @property Collection|Service[] $services
 * @property Collection|BlockedTime[] $blocked_times
 * @property Collection|ClientGallery[] $client_galleries
 * @property Collection|LookbookPost[] $lookbook_posts
 * @property Collection|ReservationService[] $reservation_services
 * @property Collection|Review[] $reviews
 *
 * @package App\Models
 */
class Barber extends Model
{
	protected $table = 'barbers';
	protected $primaryKey = 'id_barber';

	protected $casts = [
		'id_user' => 'int',
		'id_salon' => 'int',
		'years_of_experience' => 'int',
		'average_rating' => 'float',
		'number_of_reviews' => 'int',
		'is_owner' => 'bool',
		'commission_rate' => 'float',
		'max_daily_appointments' => 'int',
		'min_booking_delay_hours' => 'int',
		'walk_in_enabled' => 'bool',
		'daily_objective_amount' => 'float'
	];

	protected $fillable = [
		'id_user',
		'id_salon',
		'years_of_experience',
		'biography',
		'specialization',
		'average_rating',
		'number_of_reviews',
		'status',
		'is_owner',
		'qr_code_url',
		'commission_rate',
		'max_daily_appointments',
		'min_booking_delay_hours',
		'walk_in_enabled',
		'daily_objective_amount'
	];

	public function salon()
	{
		return $this->belongsTo(Salon::class, 'id_salon');
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'id_user');
	}

	public function barber_availabilities()
	{
		return $this->hasMany(BarberAvailability::class, 'id_barber');
	}

	public function availabilities()
	{
		return $this->barber_availabilities();
	}

	public function barber_holidays()
	{
		return $this->hasMany(BarberHoliday::class, 'id_barber');
	}

	public function holidays()
	{
		return $this->barber_holidays();
	}

	public function barber_earnings()
	{
		return $this->hasMany(BarberEarning::class, 'id_barber');
	}

	public function services()
	{
		return $this->belongsToMany(Service::class, 'barber_services', 'id_barber', 'id_service')
					->select('services.id_service', 'services.name', 'services.description', 'services.price', 'services.duration', 'services.id_salon', 'services.is_active', 'services.created_at', 'services.updated_at')
					->withPivot('rating', 'review_count', 'is_preferred', 'proficiency_level');
	}

	public function blocked_times()
	{
		return $this->hasMany(BlockedTime::class, 'id_barber');
	}

	public function client_galleries()
	{
		return $this->hasMany(ClientGallery::class, 'id_barber');
	}

	public function lookbook_posts()
	{
		return $this->hasMany(LookbookPost::class, 'id_barber');
	}

	public function reservation_services()
	{
		return $this->hasMany(ReservationService::class, 'id_barber');
	}

	public function reviews()
	{
		return $this->hasMany(Review::class, 'id_barber');
	}
}
