<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class StockReport
 * 
 * @property int $id_report
 * @property int $id_product
 * @property int $id_salon
 * @property int $id_reported_by
 * @property string $reason
 * @property string $status
 * @property Carbon $reported_at
 * @property Carbon|null $resolved_at
 * @property string|null $notes
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Product $product
 * @property Salon $salon
 * @property User $reportedBy
 *
 * @package App\Models
 */
class StockReport extends Model
{
	protected $table = 'stock_reports';
	protected $primaryKey = 'id_report';

	protected $casts = [
		'id_product' => 'int',
		'id_salon' => 'int',
		'id_reported_by' => 'int',
		'reported_at' => 'datetime',
		'resolved_at' => 'datetime',
		'created_at' => 'datetime',
		'updated_at' => 'datetime',
	];

	protected $fillable = [
		'id_product',
		'id_salon',
		'id_reported_by',
		'reason',
		'status',
		'reported_at',
		'resolved_at',
		'notes',
	];

	public function product()
	{
		return $this->belongsTo(Product::class, 'id_product');
	}

	public function salon()
	{
		return $this->belongsTo(Salon::class, 'id_salon');
	}

	public function reportedBy()
	{
		return $this->belongsTo(User::class, 'id_reported_by');
	}
}
