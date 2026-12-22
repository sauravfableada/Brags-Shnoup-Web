<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'status',
        'total',
        'currency',
        'stripe_session_id',
        'stripe_payment_intent_id',
        'type',
        'billing_address',
        'shipping_address',
        'coupon_code',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'billing_address' => 'array',
        'shipping_address' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::saved(function ($order) {
            if ($order->status === 'completed') {
                // Send email if it transitioned to completed or is newly created
                $wasStatusChanged = $order->wasChanged('status') || $order->wasRecentlyCreated;

                if ($wasStatusChanged) {
                    try {
                        if ($order->type === 'subscription') {
                            $order->sendSubscriptionSuccessEmail();
                        } else {
                            $order->sendOrderSuccessEmail();
                        }
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('Failed to send order email: ' . $e->getMessage());
                    }
                }

                // Automatically record Growth Partner commission for completed subscription orders
                if ($order->type === 'subscription') {
                    try {
                        \App\Services\PartnerCommissionService::recordCommissionForOrder($order);
                    } catch (\Throwable $e) {
                        \Illuminate\Support\Facades\Log::error('Order::saved failed to record partner commission: ' . $e->getMessage());
                    }
                }
            }
        });
    }

    /**
     * Send order success confirmation email.
     */
    public function sendOrderSuccessEmail()
    {
        $user = $this->user;
        if (!$user || empty($user->email)) {
            return;
        }

        // Configure Mail dynamically using the DB credentials
        if (function_exists('configureMailSettings')) {
            configureMailSettings();
        }

        // Send Email
        \Illuminate\Support\Facades\Mail::to($user->email)
            ->send(new \App\Mail\OrderSuccessMail($this));
    }

    /**
     * Send subscription success confirmation email.
     */
    public function sendSubscriptionSuccessEmail()
    {
        $user = $this->user;
        if (!$user || empty($user->email)) {
            return;
        }

        // Configure Mail dynamically using the DB credentials
        if (function_exists('configureMailSettings')) {
            configureMailSettings();
        }

        // Send Under Review Email (Section 15 Fix)
        \Illuminate\Support\Facades\Mail::to($user->email)
            ->send(new \App\Mail\SellerApplicationUnderReviewMail($this));
    }
}
