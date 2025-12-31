<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class LookbookPost
 * 
 * @property int $id_post
 * @property int $id_barber
 * @property int $id_service
 * @property string $image_url
 * @property string $title
 * @property string|null $description
 * @property int $likes_count
 * @property bool $is_visible
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Barber $barber
 * @property Service $service
 *
 * @package App\Models
 */
class LookbookPost extends Model
{
	protected $table = 'lookbook_posts';
	protected $primaryKey = 'id_post';

	protected $casts = [
		'id_barber' => 'int',
		'id_service' => 'int',
		'likes_count' => 'int',
		'is_visible' => 'bool'
	];

	protected $fillable = [
		'id_barber',
		'id_service',
		'image_url',
		'title',
		'description',
		'likes_count',
		'is_visible'
	];

	public function barber()
	{
		return $this->belongsTo(Barber::class, 'id_barber');
	}

	public function service()
	{
		return $this->belongsTo(Service::class, 'id_service');
	}
}
