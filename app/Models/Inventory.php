<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Inventory
 * 
 * @property int $id_inventory
 * @property int $id_product
 * @property int $id_salon
 * @property int $quantity
 * @property int $low_stock_threshold
 * @property int $reorder_quantity
 * @property Carbon|null $last_restocked
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Product $product
 * @property Salon $salon
 * @property Collection|StockMovement[] $stock_movements
 *
 * @package App\Models
 */
class Inventory extends Model
{
	protected $table = 'inventory';
	protected $primaryKey = 'id_inventory';

	protected $casts = [
		'id_product' => 'int',
		'id_salon' => 'int',
		'quantity' => 'int',
		'low_stock_threshold' => 'int',
		'reorder_quantity' => 'int',
		'last_restocked' => 'datetime'
	];

	protected $fillable = [
		'id_product',
		'id_salon',
		'quantity',
		'low_stock_threshold',
		'reorder_quantity',
		'last_restocked'
	];

	public function product()
	{
		return $this->belongsTo(Product::class, 'id_product');
	}

	public function salon()
	{
		return $this->belongsTo(Salon::class, 'id_salon');
	}

	public function stock_movements()
	{
		return $this->hasMany(StockMovement::class, 'id_inventory');
	}
}
