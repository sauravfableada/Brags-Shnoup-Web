<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoyaltyFreeMusic extends Model
{
    protected $table = 'royalty_free_music';

    protected $fillable = [
        'title',
        'artist',
        'category',
        'duration_seconds',
        'audio_url',
        'file_path',
        'cover_image_url',
        'is_active',
    ];

    protected $casts = [
        'duration_seconds' => 'integer',
        'is_active'        => 'boolean',
    ];
}
