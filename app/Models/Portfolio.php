<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Portfolio extends Model
{
    use SoftDeletes;
    protected $table = 'portfolios';

    protected $fillable = [
        'id_barber',
        'title',
        'description',
        'short_description',
        'main_image',
        'category',
        'style',
        'hair_type',
        'service_id',
        'client_id',
        'duration_minutes',
        'is_public',
        'in_lookbook',
        'views_count',
        'likes_count',
        'saves_count',
        'shares_count',
        'average_rating',
        'published_at',
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'in_lookbook' => 'boolean',
        'views_count' => 'integer',
        'likes_count' => 'integer',
        'saves_count' => 'integer',
        'shares_count' => 'integer',
        'average_rating' => 'float',
        'published_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the barber that owns this portfolio
     */
    public function barber(): BelongsTo
    {
        return $this->belongsTo(Barber::class, 'id_barber', 'id_barber');
    }

    /**
     * Get the service associated with this portfolio
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id', 'id_service');
    }

    /**
     * Get the client associated with this portfolio
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id', 'id_clients');
    }

    /**
     * Get the images for this portfolio
     */
    public function images(): HasMany
    {
        return $this->hasMany(PortfolioImage::class, 'portfolio_id');
    }

    /**
     * Get the techniques for this portfolio
     */
    public function techniques(): HasMany
    {
        return $this->hasMany(PortfolioTechnique::class, 'portfolio_id');
    }

    /**
     * Get the products used in this portfolio
     */
    public function products(): HasMany
    {
        return $this->hasMany(PortfolioProduct::class, 'portfolio_id');
    }

    /**
     * Get the tools used in this portfolio
     */
    public function tools(): HasMany
    {
        return $this->hasMany(PortfolioTool::class, 'portfolio_id');
    }

    /**
     * Get the tags for this portfolio
     */
    public function tags(): HasMany
    {
        return $this->hasMany(PortfolioTag::class, 'portfolio_id');
    }
}
