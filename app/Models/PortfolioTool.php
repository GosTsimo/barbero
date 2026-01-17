<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PortfolioTool extends Model
{
    protected $table = 'portfolio_tools';

    protected $fillable = [
        'portfolio_id',
        'tool_name',
    ];

    /**
     * Get the portfolio that owns this tool
     */
    public function portfolio(): BelongsTo
    {
        return $this->belongsTo(Portfolio::class, 'portfolio_id');
    }
}
