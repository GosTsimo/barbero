<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ClientGallery
 * 
 * @property int $id_gallery
 * @property int $id_client
 * @property int|null $id_reservation
 * @property int|null $id_barber
 * @property string $image_url
 * @property string|null $thumbnail_url
 * @property string|null $title
 * @property string|null $notes
 * @property string|null $hair_length
 * @property string|null $hair_style
 * @property string|null $beard_style
 * @property string|null $clipper_settings
 * @property bool $is_shared_with_barbers
 * @property bool $is_favorite
 * @property int $view_count
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Barber|null $barber
 * @property Client $client
 * @property Reservation|null $reservation
 *
 * @package App\Models
 */
class ClientGallery extends Model
{
	protected $table = 'client_gallery';
	protected $primaryKey = 'id_gallery';

	protected $casts = [
		'id_client' => 'int',
		'id_reservation' => 'int',
		'id_barber' => 'int',
		'is_shared_with_barbers' => 'bool',
		'is_favorite' => 'bool',
		'view_count' => 'int'
	];

	protected $fillable = [
		'id_client',
		'id_reservation',
		'id_barber',
		'image_url',
		'thumbnail_url',
		'title',
		'notes',
		'hair_length',
		'hair_style',
		'beard_style',
		'clipper_settings',
		'is_shared_with_barbers',
		'is_favorite',
		'view_count'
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
}
