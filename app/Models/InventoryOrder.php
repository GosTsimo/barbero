<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class InventoryOrder
 * 
 * @property int $id_order
 * @property int $id_supplier
 * @property int $id_salon
 * @property Carbon $order_date
 * @property string $status
 * @property float $total_amount
 * @property string|null $notes
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Supplier $supplier
 * @property Salon $salon
 * @property Collection|OrderItem[] $items
 *
 * @package App\Models
 */
class InventoryOrder extends Model
{
	protected $table = 'inventory_orders';
	protected $primaryKey = 'id_order';

	protected $casts = [
		'id_supplier' => 'int',
		'id_salon' => 'int',
		'order_date' => 'datetime',
		'total_amount' => 'float',
		'created_at' => 'datetime',
		'updated_at' => 'datetime',
	];

	protected $fillable = [
		'id_supplier',
		'id_salon',
		'order_date',
		'status',
		'total_amount',
		'notes',
	];

	public function supplier()
	{
		return $this->belongsTo(Supplier::class, 'id_supplier');
	}

	public function salon()
	{
		return $this->belongsTo(Salon::class, 'id_salon');
	}

	public function items()
	{
		return $this->hasMany(OrderItem::class, 'id_order');
	}
}
