<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class SalonImage
 * 
 * @property int $id_salon_image
 * @property int $id_salon
 * @property string $image_url
 * @property string $public_id
 * @property string|null $alt_text
 * @property string|null $description
 * @property int $display_order
 * @property bool $is_logo
 * @property bool $is_cover
 * @property int $view_count
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Salon $salon
 *
 * @package App\Models
 */
class SalonImage extends Model
{
    protected $table = 'salon_images';
    protected $primaryKey = 'id_salon_image';

    protected $casts = [
        'id_salon' => 'int',
        'display_order' => 'int',
        'is_logo' => 'bool',
        'is_cover' => 'bool',
        'view_count' => 'int'
    ];

    protected $fillable = [
        'id_salon',
        'image_url',
        'public_id',
        'alt_text',
        'description',
        'display_order',
        'is_logo',
        'is_cover',
        'view_count'
    ];

    public function salon()
    {
        return $this->belongsTo(Salon::class, 'id_salon');
    }
}
