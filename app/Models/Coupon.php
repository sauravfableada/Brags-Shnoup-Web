<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'description',
        'discount_type',
        'discount_value',
        'max_uses',
        'usage_count',
        'minimum_amount',
        'maximum_amount',
        'start_date',
        'end_date',
        'status',
        'created_by',
        'applicable_to',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isActive(): bool
    {
        return $this->status === 'active' 
            && now()->between($this->start_date, $this->end_date);
    }

    public function canUse(): bool
    {
        return $this->isActive();
    }

    public function incrementUsage(): void
    {
        $this->increment('usage_count');
    }

    protected static function booted()
    {
        static::created(function ($coupon) {
            $admin = $coupon->creator;
            if ($admin) {
                Notification::create([
                    'user_id' => $admin->id,
                    'type' => 'info',
                    'title' => 'Coupon Created',
                    'message' => "Coupon \"{$coupon->code}\" has been created successfully.",
                    'icon' => 'fa-solid fa-ticket',
                    'action_url' => "/coupons/{$coupon->id}",
                    'action_label' => 'View Coupon',
                    'is_read' => false,
                ]);
            }
        });
    }
}
