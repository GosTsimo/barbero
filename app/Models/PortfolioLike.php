<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PortfolioLike extends Model
{
    protected $table = 'portfolio_likes';

    protected $fillable = [
        'portfolio_id',
        'id_user',
    ];

    public $timestamps = false;

    /**
     * Get the portfolio that was liked
     */
    public function portfolio(): BelongsTo
    {
        return $this->belongsTo(Portfolio::class, 'portfolio_id');
    }

    /**
     * Get the user who liked
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
