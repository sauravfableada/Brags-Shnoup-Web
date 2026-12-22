<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportFaq extends Model
{
    use HasFactory;

    protected $table = 'support_faqs';

    protected $fillable = [
        'topic_slug',
        'title',
        'keywords',
        'reply',
        'quick_replies',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Get keywords as an array.
     */
    public function getKeywordsArrayAttribute(): array
    {
        if (empty($this->keywords)) {
            return [];
        }

        if (str_starts_with(trim($this->keywords), '[')) {
            $decoded = json_decode($this->keywords, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->keywords))));
    }

    /**
     * Get quick replies as an array.
     */
    public function getQuickRepliesArrayAttribute(): array
    {
        if (empty($this->quick_replies)) {
            return [];
        }

        if (str_starts_with(trim($this->quick_replies), '[')) {
            $decoded = json_decode($this->quick_replies, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->quick_replies))));
    }
}
