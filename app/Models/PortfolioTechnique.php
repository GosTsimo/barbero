<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PortfolioTechnique extends Model
{
    protected $table = 'portfolio_techniques';

    protected $fillable = [
        'portfolio_id',
        'technique_name',
    ];

    /**
     * Get the portfolio that owns this technique
     */
    public function portfolio(): BelongsTo
    {
        return $this->belongsTo(Portfolio::class, 'portfolio_id');
    }
}
