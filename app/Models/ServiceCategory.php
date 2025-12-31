<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ServiceCategory
 * 
 * @property int $id_category
 * @property string $name
 * @property string|null $description
 * @property string|null $icon_url
 * @property int $display_order
 * @property bool $is_active
 * @property Carbon $created_at
 * 
 * @property Collection|Service[] $services
 *
 * @package App\Models
 */
class ServiceCategory extends Model
{
	protected $table = 'service_categories';
	protected $primaryKey = 'id_category';
	public $timestamps = false;

	protected $casts = [
		'display_order' => 'int',
		'is_active' => 'bool'
	];

	protected $fillable = [
		'name',
		'description',
		'icon_url',
		'display_order',
		'is_active'
	];

	public function services()
	{
		return $this->hasMany(Service::class, 'id_category');
	}
}
