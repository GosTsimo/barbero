<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ReservationProduct
 * 
 * @property int $id_reservation_product
 * @property int $id_product
 * @property int $id_res_service
 * @property int $quantity
 * @property float $unit_price
 * @property float $total_price
 * @property Carbon $created_at
 * 
 * @property Product $product
 * @property ReservationService $reservation_service
 *
 * @package App\Models
 */
class ReservationProduct extends Model
{
	protected $table = 'reservation_products';
	protected $primaryKey = 'id_reservation_product';
	public $timestamps = false;

	protected $casts = [
		'id_product' => 'int',
		'id_res_service' => 'int',
		'quantity' => 'int',
		'unit_price' => 'float',
		'total_price' => 'float'
	];

	protected $fillable = [
		'id_product',
		'id_res_service',
		'quantity',
		'unit_price',
		'total_price'
	];

	public function product()
	{
		return $this->belongsTo(Product::class, 'id_product');
	}

	public function reservation_service()
	{
		return $this->belongsTo(ReservationService::class, 'id_res_service');
	}
}
