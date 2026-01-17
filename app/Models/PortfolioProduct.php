<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PortfolioProduct extends Model
{
    protected $table = 'portfolio_products';

    protected $fillable = [
        'portfolio_id',
        'product_name',
    ];

    /**
     * Get the portfolio that owns this product
     */
    public function portfolio(): BelongsTo
    {
        return $this->belongsTo(Portfolio::class, 'portfolio_id');
    }
}
