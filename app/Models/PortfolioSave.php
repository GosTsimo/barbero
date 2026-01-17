<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PortfolioSave extends Model
{
    protected $table = 'portfolio_saves';

    protected $fillable = [
        'portfolio_id',
        'id_user',
    ];

    public $timestamps = false;

    /**
     * Get the portfolio that was saved
     */
    public function portfolio(): BelongsTo
    {
        return $this->belongsTo(Portfolio::class, 'portfolio_id');
    }

    /**
     * Get the user who saved
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
