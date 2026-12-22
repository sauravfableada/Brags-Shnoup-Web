<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MediaUpload extends Model
{
    public const TYPE_VIDEO = 'video';
    public const TYPE_THUMBNAIL = 'thumbnail';
    public const TYPE_IMAGE = 'image';
    
    protected $fillable = [
        'user_id',
        'type',
        'url',
        'rel_path',
    ];
}
