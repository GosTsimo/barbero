<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class StockMovement
 * 
 * @property int $id_movement
 * @property int $id_inventory
 * @property int $id_user
 * @property int $quantity_change
 * @property string $movement_type
 * @property int|null $reference_id
 * @property string|null $reference_type
 * @property string|null $notes
 * @property Carbon $created_at
 * 
 * @property Inventory $inventory
 * @property User $user
 *
 * @package App\Models
 */
class StockMovement extends Model
{
	protected $table = 'stock_movements';
	protected $primaryKey = 'id_movement';
	public $timestamps = false;

	protected $casts = [
		'id_inventory' => 'int',
		'id_user' => 'int',
		'quantity_change' => 'int',
		'reference_id' => 'int'
	];

	protected $fillable = [
		'id_inventory',
		'id_user',
		'quantity_change',
		'movement_type',
		'reference_id',
		'reference_type',
		'notes'
	];

	public function inventory()
	{
		return $this->belongsTo(Inventory::class, 'id_inventory');
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'id_user');
	}
}
