<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PortfolioTag extends Model
{
    protected $table = 'portfolio_tags';

    protected $fillable = [
        'portfolio_id',
        'tag_name',
    ];

    /**
     * Get the portfolio that owns this tag
     */
    public function portfolio(): BelongsTo
    {
        return $this->belongsTo(Portfolio::class, 'portfolio_id');
    }
}
