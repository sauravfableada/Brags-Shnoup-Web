<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Video extends Model
{
    public const MEDIA_TYPE_VIDEO = 'video';
    public const MEDIA_TYPE_IMAGE = 'image';
    public const MEDIA_TYPE_WEB   = 'web';

    protected $fillable = [
        'seller_id',
        'brand_id',
        'media_type',
        'website_name',
        'website_domain',
        'search_query',
        'source_attribution',
        'category_id',
        'child_category_id',
        'age_restriction',
        'destination_link',
        'whatsapp_number',
        'price',
        'currency',
        'keywords',
        'location',
        'location_type',
        'location_lat',
        'location_lng',
        'location_radius',
        'brags_tag',
        'shnoupon_code',
        'amazon_asin',
        'text_overlay',
        'caption',
        'description',
        'video_url',
        'thumbnail_url',
        'video_media_id',
        'thumbnail_media_id',
        'image_attachment_ids',
        'item_reference',
        'product_reviews_link',
        'audio_type',
        'audio_title',
        'audio_url',
        'audio_track_id',
        'audio_rights_confirmed',
        'product_ids',
        'status',
        'views',
        'unique_views',
        'likes',
        'shares',
        'clicks',
        'link_clicks',
        'saves',
        'comments_count',
        'shnoupon_claims_count',
        'comments_enabled',
        'is_onboarding_demo',
        'onboarding_order',
        'watch_time_seconds',
    ];

    protected $casts = [
        'price'                  => 'decimal:2',
        'location_lat'           => 'decimal:8',
        'location_lng'           => 'decimal:8',
        'location_radius'        => 'integer',
        'product_ids'            => 'array',
        'watch_time_seconds'     => 'double',
        'views'                  => 'integer',
        'unique_views'           => 'integer',
        'likes'                  => 'integer',
        'shares'                 => 'integer',
        'clicks'                 => 'integer',
        'link_clicks'            => 'integer',
        'saves'                  => 'integer',
        'comments_count'         => 'integer',
        'shnoupon_claims_count'  => 'integer',
        'comments_enabled'       => 'boolean',
        'is_onboarding_demo'     => 'boolean',
        'onboarding_order'       => 'integer',
        'audio_track_id'         => 'integer',
        'audio_rights_confirmed' => 'boolean',
        'image_attachment_ids'   => 'array',
    ];

    public function royaltyFreeTrack(): BelongsTo
    {
        return $this->belongsTo(RoyaltyFreeMusic::class, 'audio_track_id');
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function childCategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'child_category_id');
    }

    public function reports(): \Illuminate\Database\Eloquent\Relations\MorphMany
    {
        return $this->morphMany(ContentReport::class, 'reportable');
    }

    public function videoViews(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(VideoView::class);
    }

    public function linkClicks(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(VideoLinkClick::class);
    }

    public function wishlists(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function shnouponClaims(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ShnouponClaim::class);
    }

    public function comments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(VideoComment::class);
    }

    public function approvedComments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(VideoComment::class)->where('is_approved', true);
    }

    public function videoLikes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(VideoLike::class);
    }

    /**
     * Check if a specific user has liked this video.
     */
    public function isLikedBy(int $userId): bool
    {
        if ($userId <= 0) {
            return false;
        }
        return $this->hasMany(VideoLike::class)->where('user_id', $userId)->exists();
    }

    /**
     * Determine if this record is a Web Card.
     */
    public function isWebCard(): bool
    {
        return ($this->media_type ?? self::MEDIA_TYPE_VIDEO) === self::MEDIA_TYPE_WEB;
    }

    /**
     * Determine if this record is an Image Card.
     */
    public function isImageCard(): bool
    {
        return ($this->media_type ?? self::MEDIA_TYPE_VIDEO) === self::MEDIA_TYPE_IMAGE;
    }

    /**
     * Determine if this record is a Video.
     */
    public function isVideo(): bool
    {
        return ($this->media_type ?? self::MEDIA_TYPE_VIDEO) === self::MEDIA_TYPE_VIDEO;
    }

    /**
     * Resolve ordered image URLs for Image Card (or fallback to thumbnail).
     *
     * @return array<string>
     */
    public function getImageUrls(): array
    {
        if (!$this->isImageCard()) {
            return $this->thumbnail_url ? [$this->thumbnail_url] : [];
        }

        $ids = $this->image_attachment_ids;
        if (is_string($ids)) {
            $ids = json_decode($ids, true) ?: [];
        }

        if (is_array($ids) && !empty($ids)) {
            $mediaRecords = MediaUpload::whereIn('id', $ids)->get()->keyBy('id');
            $urls = [];
            foreach ($ids as $id) {
                if (isset($mediaRecords[$id]) && !empty($mediaRecords[$id]->url)) {
                    $urls[] = $mediaRecords[$id]->url;
                }
            }
            if (!empty($urls)) {
                return array_values($urls);
            }
        }

        return $this->thumbnail_url ? [$this->thumbnail_url] : [];
    }

    /**
     * Resolve structured image items for Image Card management (ID, URL, name, size).
     *
     * @return array<array{id: int|null, url: string, name: string, size: string}>
     */
    public function getImageItems(): array
    {
        if (!$this->isImageCard()) {
            return $this->thumbnail_url ? [[
                'id'   => $this->thumbnail_media_id ? (int) $this->thumbnail_media_id : null,
                'url'  => $this->thumbnail_url,
                'name' => 'Thumbnail',
                'size' => '',
            ]] : [];
        }

        $ids = $this->image_attachment_ids;
        if (is_string($ids)) {
            $ids = json_decode($ids, true) ?: [];
        }

        $items = [];
        if (is_array($ids) && !empty($ids)) {
            $mediaRecords = MediaUpload::whereIn('id', $ids)->get()->keyBy('id');
            foreach ($ids as $id) {
                if (isset($mediaRecords[$id]) && !empty($mediaRecords[$id]->url)) {
                    $items[] = [
                        'id'   => (int) $id,
                        'url'  => $mediaRecords[$id]->url,
                        'name' => $mediaRecords[$id]->original_name ?: basename($mediaRecords[$id]->url),
                        'size' => $mediaRecords[$id]->file_size ? round($mediaRecords[$id]->file_size / 1024 / 1024, 2) . ' MB' : '',
                    ];
                }
            }
        }

        // Fallback to images JSON column if items is empty
        if (empty($items)) {
            $urls = $this->images;
            if (is_string($urls)) {
                $urls = json_decode($urls, true) ?: [];
            }
            if (is_array($urls) && !empty($urls)) {
                foreach ($urls as $idx => $u) {
                    if (is_string($u) && !empty($u)) {
                        $items[] = [
                            'id'   => null,
                            'url'  => $u,
                            'name' => 'Image ' . ($idx + 1),
                            'size' => '',
                        ];
                    }
                }
            }
        }

        // Final fallback to thumbnail_url
        if (empty($items) && $this->thumbnail_url) {
            $items[] = [
                'id'   => $this->thumbnail_media_id ? (int) $this->thumbnail_media_id : null,
                'url'  => $this->thumbnail_url,
                'name' => 'Thumbnail Image',
                'size' => '',
            ];
        }

        return $items;
    }

    protected static function booted()
    {
        static::created(function ($video) {
            if ($video->status === 'pending') {
                $seller = $video->seller;
                if ($seller && $seller->role === 'seller') {
                    $admins = User::whereIn('role', ['administrator', 'admin'])->get();
                    foreach ($admins as $admin) {
                        $exists = Notification::where('user_id', $admin->id)
                            ->where('action_url', "/videos/{$video->id}")
                            ->exists();
                        if (!$exists) {
                            Notification::create([
                                'user_id' => $admin->id,
                                'type' => 'info',
                                'title' => 'New Video Approval Request',
                                'message' => "Seller \"{$seller->name}\" has submitted a new video for approval.",
                                'icon' => 'fa-solid fa-circle-play',
                                'action_url' => "/videos/{$video->id}",
                                'action_label' => 'Review Video',
                                'is_read' => false,
                            ]);
                        }
                    }
                }
            }
        });

        static::updated(function ($video) {
            if ($video->wasChanged('status') && $video->status === 'pending') {
                $seller = $video->seller;
                if ($seller && $seller->role === 'seller') {
                    $admins = User::whereIn('role', ['administrator', 'admin'])->get();
                    foreach ($admins as $admin) {
                        $exists = Notification::where('user_id', $admin->id)
                            ->where('action_url', "/videos/{$video->id}")
                            ->exists();
                        if (!$exists) {
                            Notification::create([
                                'user_id' => $admin->id,
                                'type' => 'info',
                                'title' => 'New Video Approval Request',
                                'message' => "Seller \"{$seller->name}\" has submitted a new video for approval.",
                                'icon' => 'fa-solid fa-circle-play',
                                'action_url' => "/videos/{$video->id}",
                                'action_label' => 'Review Video',
                                'is_read' => false,
                            ]);
                        }
                    }
                }
            }
        });
    }
}
