<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class LoyaltyPoint
 * 
 * @property int $id_loyalty
 * @property int $id_client
 * @property int|null $id_reservation
 * @property string $transaction_type
 * @property string $source_type
 * @property int $points
 * @property int $current_balance
 * @property Carbon|null $expires_at
 * @property string $status
 * @property string|null $notes
 * @property Carbon $created_at
 * 
 * @property Client $client
 * @property Reservation|null $reservation
 *
 * @package App\Models
 */
class LoyaltyPoint extends Model
{
	protected $table = 'loyalty_points';
	protected $primaryKey = 'id_loyalty';
	public $timestamps = false;

	protected $casts = [
		'id_client' => 'int',
		'id_reservation' => 'int',
		'points' => 'int',
		'current_balance' => 'int',
		'expires_at' => 'datetime'
	];

	protected $fillable = [
		'id_client',
		'id_reservation',
		'transaction_type',
		'source_type',
		'points',
		'current_balance',
		'expires_at',
		'status',
		'notes'
	];

	public function client()
	{
		return $this->belongsTo(Client::class, 'id_client');
	}

	public function reservation()
	{
		return $this->belongsTo(Reservation::class, 'id_reservation');
	}
}
