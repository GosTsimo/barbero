<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ReviewPhoto
 * 
 * @property int $id_photo
 * @property int $id_review
 * @property string $photo_url
 * @property int $display_order
 * @property Carbon $created_at
 * 
 * @property Review $review
 *
 * @package App\Models
 */
class ReviewPhoto extends Model
{
	protected $table = 'review_photos';
	protected $primaryKey = 'id_photo';
	public $timestamps = false;

	protected $casts = [
		'id_review' => 'int',
		'display_order' => 'int'
	];

	protected $fillable = [
		'id_review',
		'photo_url',
		'display_order'
	];

	public function review()
	{
		return $this->belongsTo(Review::class, 'id_review');
	}
}
