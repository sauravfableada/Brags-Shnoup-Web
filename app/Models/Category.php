<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'parent',
        'description',
        'count',
        'image',
        'icon',
    ];

    public function parentCategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent');
    }

    public function getIndentedNameAttribute(): string
    {
        $indent = '';
        $parent = $this->parentCategory;
        while ($parent) {
            $indent .= '— ';
            $parent = $parent->parentCategory;
        }
        return $indent . $this->name;
    }

    public function getTotalVideosAttribute($value)
    {
        if ($value !== null) {
            return $value;
        }
        return \App\Models\Video::where('category_id', $this->id)
            ->orWhere('child_category_id', $this->id)
            ->count();
    }
}
