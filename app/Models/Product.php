<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Product
 * 
 * @property int $id_product
 * @property string $name
 * @property string|null $brand
 * @property string|null $description
 * @property string $sku
 * @property float $price
 * @property float|null $cost_price
 * @property string|null $category
 * @property bool $is_active
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Collection|Inventory[] $inventories
 * @property Collection|ReservationProduct[] $reservation_products
 *
 * @package App\Models
 */
class Product extends Model
{
	protected $table = 'products';
	protected $primaryKey = 'id_product';

	protected $casts = [
		'price' => 'float',
		'cost_price' => 'float',
		'is_active' => 'bool'
	];

	protected $fillable = [
		'name',
		'brand',
		'description',
		'sku',
		'price',
		'cost_price',
		'category',
		'is_active'
	];

	public function inventories()
	{
		return $this->hasMany(Inventory::class, 'id_product');
	}

	public function reservation_products()
	{
		return $this->hasMany(ReservationProduct::class, 'id_product');
	}
}
