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
 * @property int $id_client
 * @property int $id_salon
 * @property Carbon $reservation_date
 * @property Carbon $start_time
 * @property Carbon $end_time
 * @property float $total_price
 * @property string $status
 * @property int|null $id_reason
 * @property string|null $status_notes
 * @property bool $is_walk_in
 * @property string $source
 * @property string|null $google_event_id
 * @property string|null $outlook_event_id
 * @property string|null $apple_event_id
 * @property Carbon|null $external_sync_last_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Client $client
 * @property ReasonCode|null $reason_code
 * @property Salon $salon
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
		'id_client' => 'int',
		'id_salon' => 'int',
		'reservation_date' => 'datetime',
		'start_time' => 'datetime',
		'end_time' => 'datetime',
		'total_price' => 'float',
		'id_reason' => 'int',
		'is_walk_in' => 'bool',
		'external_sync_last_at' => 'datetime'
	];

	protected $fillable = [
		'id_client',
		'id_salon',
		'reservation_date',
		'start_time',
		'end_time',
		'total_price',
		'status',
		'id_reason',
		'status_notes',
		'is_walk_in',
		'source',
		'google_event_id',
		'outlook_event_id',
		'apple_event_id',
		'external_sync_last_at'
	];

	public function client()
	{
		return $this->belongsTo(Client::class, 'id_client');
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
		return $this->belongsToMany(Service::class, 'reservation_services', 'id_reservation', 'id_service')
					->withPivot('id_res_service', 'id_barber', 'id_promotion', 'price_at_booking', 'discounted_price', 'duration_at_booking', 'order_index', 'status', 'start_time', 'end_time')
					->withTimestamps();
	}

	public function review()
	{
		return $this->hasOne(Review::class, 'id_reservation');
	}
}
