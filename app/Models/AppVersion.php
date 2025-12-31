<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AppVersion
 * 
 * @property int $id
 * @property string $version
 * @property string $platform
 * @property int $build_number
 * @property string|null $min_supported_version
 * @property bool|null $force_update
 * @property string|null $release_notes
 * @property string|null $download_url
 * @property bool|null $is_active
 * @property Carbon|null $released_at
 * @property Carbon|null $created_at
 *
 * @package App\Models
 */
class AppVersion extends Model
{
	protected $table = 'app_versions';
	public $timestamps = false;

	protected $casts = [
		'build_number' => 'int',
		'force_update' => 'bool',
		'is_active' => 'bool',
		'released_at' => 'datetime'
	];

	protected $fillable = [
		'version',
		'platform',
		'build_number',
		'min_supported_version',
		'force_update',
		'release_notes',
		'download_url',
		'is_active',
		'released_at'
	];
}
