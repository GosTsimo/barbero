<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Review
 * 
 * @property int $id_review
 * @property int $id_reservation
 * @property int $id_client
 * @property int|null $id_barber
 * @property int $id_salon
 * @property int $rating
 * @property int|null $service_rating
 * @property int|null $cleanliness_rating
 * @property int|null $ambiance_rating
 * @property int|null $staff_rating
 * @property string|null $comment
 * @property string|null $staff_reply
 * @property Carbon|null $reply_at
 * @property bool $is_verified
 * @property int $helpful_count
 * @property int $report_count
 * @property bool $is_visible
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Barber|null $barber
 * @property Client $client
 * @property Reservation $reservation
 * @property Salon $salon
 * @property Collection|ReviewPhoto[] $review_photos
 *
 * @package App\Models
 */
class Review extends Model
{
	protected $table = 'reviews';
	protected $primaryKey = 'id_review';

	protected $casts = [
		'id_reservation' => 'int',
		'id_client' => 'int',
		'id_barber' => 'int',
		'id_salon' => 'int',
		'rating' => 'int',
		'service_rating' => 'int',
		'cleanliness_rating' => 'int',
		'ambiance_rating' => 'int',
		'staff_rating' => 'int',
		'reply_at' => 'datetime',
		'is_verified' => 'bool',
		'helpful_count' => 'int',
		'report_count' => 'int',
		'is_visible' => 'bool'
	];

	protected $fillable = [
		'id_reservation',
		'id_client',
		'id_barber',
		'id_salon',
		'rating',
		'service_rating',
		'cleanliness_rating',
		'ambiance_rating',
		'staff_rating',
		'comment',
		'staff_reply',
		'reply_at',
		'is_verified',
		'helpful_count',
		'report_count',
		'is_visible'
	];

	public function barber()
	{
		return $this->belongsTo(Barber::class, 'id_barber');
	}

	public function client()
	{
		return $this->belongsTo(Client::class, 'id_client');
	}

	public function reservation()
	{
		return $this->belongsTo(Reservation::class, 'id_reservation');
	}

	public function salon()
	{
		return $this->belongsTo(Salon::class, 'id_salon');
	}

	public function review_photos()
	{
		return $this->hasMany(ReviewPhoto::class, 'id_review');
	}
}
