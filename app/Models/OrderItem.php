<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class OrderItem
 * 
 * @property int $id_order_item
 * @property int $id_order
 * @property int $id_product
 * @property int $quantity
 * @property float $unit_price
 * @property float $total_price
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property InventoryOrder $order
 * @property Product $product
 *
 * @package App\Models
 */
class OrderItem extends Model
{
	protected $table = 'order_items';
	protected $primaryKey = 'id_order_item';

	protected $casts = [
		'id_order' => 'int',
		'id_product' => 'int',
		'quantity' => 'int',
		'unit_price' => 'float',
		'total_price' => 'float',
		'created_at' => 'datetime',
		'updated_at' => 'datetime',
	];

	protected $fillable = [
		'id_order',
		'id_product',
		'quantity',
		'unit_price',
		'total_price',
	];

	public function order()
	{
		return $this->belongsTo(InventoryOrder::class, 'id_order');
	}

	public function product()
	{
		return $this->belongsTo(Product::class, 'id_product');
	}
}
