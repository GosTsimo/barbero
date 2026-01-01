<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserFavorite extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'user_favorites';

    /**
     * The primary key associated with the model.
     *
     * @var string
     */
    protected $primaryKey = 'id_favorite';

    /**
     * Indicates if the model's ID is auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'salon_id',
        'category',
        'notes',
        'rating_personal',
        'visit_count',
        'last_visited',
        'is_notified',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'category' => 'string',
        'rating_personal' => 'integer',
        'visit_count' => 'integer',
        'is_notified' => 'boolean',
        'last_visited' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that owns this favorite.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    /**
     * Get the salon that is favorited.
     */
    public function salon(): BelongsTo
    {
        return $this->belongsTo(Salon::class, 'salon_id', 'id_salon');
    }

    /**
     * Get favorites by category
     */
    public static function byCategory($category)
    {
        return self::where('category', $category);
    }

    /**
     * Get active favorites (where is_notified is true)
     */
    public function scopeActive($query)
    {
        return $query->where('is_notified', true);
    }

    /**
     * Get recently visited salons
     */
    public function scopeRecentlyVisited($query, $days = 30)
    {
        return $query->where('last_visited', '>=', now()->subDays($days))
            ->orderBy('last_visited', 'desc');
    }

    /**
     * Get top rated salons by personal rating
     */
    public function scopeTopRated($query)
    {
        return $query->whereNotNull('rating_personal')
            ->orderBy('rating_personal', 'desc');
    }

    /**
     * Get most visited salons
     */
    public function scopeMostVisited($query)
    {
        return $query->orderBy('visit_count', 'desc');
    }

    /**
     * Update last visit timestamp
     */
    public function recordVisit()
    {
        $this->update([
            'last_visited' => now(),
            'visit_count' => $this->visit_count + 1,
        ]);
    }
}
