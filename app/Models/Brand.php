<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image_url',
        'trademark_number',
        'website_link',
        'status',
        'seller_id',
    ];

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function associatedSellers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'brand_seller', 'brand_id', 'seller_id')
                    ->withPivot('status')
                    ->withTimestamps();
    }

    public function videos(): HasMany
    {
        return $this->hasMany(Video::class, 'brand_id');
    }

    public function getImageUrlAttribute($value)
    {
        if (empty($value)) {
            return '';
        }

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            $parsed = parse_url($value);
            if (!$parsed || empty($parsed['path'])) {
                return $value;
            }

            if (str_contains($parsed['path'], '/public/storage/')) {
                $normalizedPath = str_replace('/public/storage/', '/storage/', $parsed['path']);
            } else {
                $normalizedPath = $parsed['path'];
            }

            $rebuilt = ($parsed['scheme'] ?? 'https') . '://' . $parsed['host'];
            if (!empty($parsed['port'])) {
                $rebuilt .= ':' . $parsed['port'];
            }
            $rebuilt .= $normalizedPath;
            if (!empty($parsed['query'])) {
                $rebuilt .= '?' . $parsed['query'];
            }
            if (!empty($parsed['fragment'])) {
                $rebuilt .= '#' . $parsed['fragment'];
            }

            return $rebuilt;
        }

        return public_asset(ltrim($value, '/'));
    }

    protected static function booted()
    {
        static::created(function ($brand) {
            $seller = $brand->seller;
            if ($seller && $seller->role === 'seller') {
                $admins = User::whereIn('role', ['administrator', 'admin'])->get();
                foreach ($admins as $admin) {
                    Notification::create([
                        'user_id' => $admin->id,
                        'type' => 'info',
                        'title' => 'New Brand Request',
                        'message' => "Seller \"{$seller->name}\" has requested to add a new brand \"{$brand->name}\".",
                        'icon' => 'fa-solid fa-tag',
                        'action_url' => "/brands?search=" . urlencode($brand->name),
                        'action_label' => 'Review Brand',
                        'is_read' => false,
                    ]);
                }
            }
        });

        static::updated(function ($brand) {
            if ($brand->wasChanged('status') && $brand->status === 'publish') {
                $seller = $brand->seller;
                if ($seller) {
                    // 1. Create a notification in database
                    Notification::create([
                        'user_id' => $seller->id,
                        'type' => 'success',
                        'title' => 'Brand Approved',
                        'message' => "Your brand request for \"{$brand->name}\" has been approved.",
                        'icon' => 'fa-solid fa-circle-check',
                        'action_url' => '/brands',
                        'action_label' => 'View Brands',
                        'is_read' => false,
                    ]);

                    // 2. Send email to the seller
                    try {
                        configureMailSettings();
                        \Illuminate\Support\Facades\Mail::raw(
                            "Hello {$seller->name},\n\nWe are pleased to inform you that your brand request for \"{$brand->name}\" has been approved by the administrator. You can now use this brand for your product listings and videos.\n\nBest regards,\nThe SHNOUP Team",
                            function ($message) use ($seller, $brand) {
                                $message->to($seller->email)
                                        ->subject("Your Brand \"{$brand->name}\" Has Been Approved!");
                            }
                        );
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('Failed to send brand approval email: ' . $e->getMessage());
                    }

                    // 3. Send Push Notification to the seller
                    try {
                        \App\Services\NotificationService::send(
                            $seller->id,
                            'Brand Approved',
                            "Your brand request for \"{$brand->name}\" has been approved."
                        );
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('Failed to send brand approval push notification: ' . $e->getMessage());
                    }
                }
            }
        });
    }
}
