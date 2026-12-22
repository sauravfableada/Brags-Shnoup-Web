<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Tracks wishlist save events for analytics.
 * The primary wishlist storage remains in users.shnoup_wishlist (JSON) — unchanged.
 * This table provides proper relational querying for reporting and counts.
 */
class Wishlist extends Model
{
    protected $fillable = [
        'user_id',
        'video_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function video(): BelongsTo
    {
        return $this->belongsTo(Video::class);
    }
}
