<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Supplier
 * 
 * @property int $id_supplier
 * @property string $name
 * @property string $contact_person
 * @property string $email
 * @property string $phone
 * @property string|null $address
 * @property string $status
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Collection|InventoryOrder[] $orders
 *
 * @package App\Models
 */
class Supplier extends Model
{
	protected $table = 'suppliers';
	protected $primaryKey = 'id_supplier';

	protected $casts = [
		'created_at' => 'datetime',
		'updated_at' => 'datetime',
	];

	protected $fillable = [
		'name',
		'contact_person',
		'email',
		'phone',
		'address',
		'status',
	];

	public function orders()
	{
		return $this->hasMany(InventoryOrder::class, 'id_supplier');
	}
}
