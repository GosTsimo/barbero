<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioStyleCategory extends Model
{
    protected $table = 'portfolio_style_categories';

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'name',
        'icon',
        'color',
    ];

    public $timestamps = false;
}
