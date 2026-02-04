<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Reservation
 * 
 * @property int $id_reservation
 * @property int $id_user
 * @property int $id_client
 * @property int $id_salon
 * @property int $id_barber
 * @property Carbon $reservation_date
 * @property Carbon|string $start_time
 * @property Carbon|string $end_time
 * @property float $total_price
 * @property string $status
 * @property int|null $id_reason
 * @property int|null $reason_code_id
 * @property string|null $status_notes
 * @property string|null $notes
 * @property string|null $cancellation_reason
 * @property string|null $rescheduled_reason
 * @property bool $reminder_enabled
 * @property bool $is_walk_in
 * @property string $source
 * @property string|null $google_event_id
 * @property string|null $outlook_event_id
 * @property string|null $apple_event_id
 * @property Carbon|null $external_sync_last_at
 * @property Carbon|null $cancelled_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property User $user
 * @property Client $client
 * @property ReasonCode|null $reason_code
 * @property Salon $salon
 * @property Barber $barber
 * @property Collection|ClientGallery[] $client_galleries
 * @property Collection|LoyaltyPoint[] $loyalty_points
 * @property Collection|Service[] $services
 * @property Review|null $review
 *
 * @package App\Models
 */
class Reservation extends Model
{
	protected $table = 'reservations';
	protected $primaryKey = 'id_reservation';

	protected $casts = [
		'id_user' => 'int',
		'id_client' => 'int',
		'id_salon' => 'int',
		'id_barber' => 'int',
		'reservation_date' => 'date',
		'total_price' => 'float',
		'id_reason' => 'int',
		'reason_code_id' => 'int',
		'is_walk_in' => 'bool',
		'reminder_enabled' => 'bool',
		'external_sync_last_at' => 'datetime',
		'cancelled_at' => 'datetime'
	];

	protected $fillable = [
		'id_user',
		'id_client',
		'id_salon',
		'id_barber',
		'reservation_date',
		'start_time',
		'end_time',
		'total_price',
		'status',
		'id_reason',
		'reason_code_id',
		'status_notes',
		'notes',
		'cancellation_reason',
		'rescheduled_reason',
		'reminder_enabled',
		'is_walk_in',
		'source',
		'google_event_id',
		'outlook_event_id',
		'apple_event_id',
		'external_sync_last_at',
		'cancelled_at'
	];

	public function client()
	{
		return $this->belongsTo(Client::class, 'id_client');
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'id_user');
	}

	public function barber()
	{
		return $this->belongsTo(Barber::class, 'id_barber');
	}

	public function reason_code()
	{
		return $this->belongsTo(ReasonCode::class, 'id_reason');
	}

	public function salon()
	{
		return $this->belongsTo(Salon::class, 'id_salon');
	}

	public function client_galleries()
	{
		return $this->hasMany(ClientGallery::class, 'id_reservation');
	}

	public function loyalty_points()
	{
		return $this->hasMany(LoyaltyPoint::class, 'id_reservation');
	}

	public function services()
	{
		return $this->belongsToMany(Service::class, 'reservation_service_items', 'id_reservation', 'id_service')
					->withPivot('id_res_service', 'id_barber', 'id_promotion', 'price_at_booking', 'discounted_price', 'duration_at_booking', 'order_index', 'status', 'start_time', 'end_time')
					->withTimestamps();
	}

	public function review()
	{
		return $this->hasOne(Review::class, 'id_reservation');
	}
}
