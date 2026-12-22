<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'social_provider',
        'social_id',
        'avatar',
        'role',
        'phone',
        'billing_phone',
        'country',
        'country_code',
        'fcm_token',
        'registration_stage',
        'is_onboarding_completed',
        'pw_user_status',
        'seller_status',
        'dokan_enable_selling',
        'dokan_custom_account_type',
        'dokan_custom_business_name',
        'dokan_custom_business_type',
        'dokan_custom_tax_id',
        'dokan_custom_product_categories',
        'uk_only_shipping',
        'dokan_store_name',
        'dokan_profile_settings',
        'dokan_custom_business_registration_proof',
        'dokan_custom_selling_branded_products',
        'dokan_custom_brands_to_sell',
        'is_unbranded',
        'trademark_numbers',
        'postal_address',
        'vat_location',
        'vat_number',
        'brand_ownership_tc_agree',
        'tc_agree',
        'dokan_custom_brand_ownership_proof',
        'shnoup_wishlist',
        'shnoup_basket',
        'shnoup_swiped_videos',
        'user_interests',
        'followed_brands',
        'vendor_subscription_active',
        'vendor_subscription_plan',
        'vendor_subscription_payment_method',
        'vendor_subscription_expiry',
        'stripe_customer_id',
        'stripe_subscription_id',
        'applied_coupon',
        'saved_sellers',
        'suspension_reason',
        'health_score',
        'warnings_count',
        'ban_reason',
        'recent_searches',
        'recent_categories',
        'latitude',
        'longitude',
        'referred_by_partner_id',
        'partner_referral_code',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'dokan_custom_product_categories' => 'array',
            'dokan_profile_settings' => 'array',
            'dokan_custom_brand_ownership_proof' => 'array',
            'shnoup_wishlist' => 'array',
            'shnoup_basket' => 'array',
            'shnoup_swiped_videos' => 'array',
            'user_interests' => 'array',
            'followed_brands' => 'array',
            'saved_sellers' => 'array',
            'vendor_subscription_expiry' => 'datetime',
            'registration_stage' => 'integer',
            'is_onboarding_completed' => 'boolean',
            'is_unbranded' => 'boolean',
            'trademark_numbers' => 'array',
            'recent_searches' => 'array',
            'recent_categories' => 'array',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }


    public function supportTickets(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SupportTicket::class, 'user_id');
    }

    public function supportChatConversations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SupportChatConversation::class, 'user_id');
    }

    public function messagesSent(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function messagesReceived(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function proposedBrands(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Brand::class, 'seller_id');
    }

    public function associatedBrands(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Brand::class, 'brand_seller', 'seller_id', 'brand_id')
                    ->withPivot('status')
                    ->withTimestamps();
    }

    public function campaigns(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Campaign::class, 'seller_id');
    }

    public function videos(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Video::class, 'seller_id');
    }

    public function orders(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Order::class, 'user_id');
    }

    public function notifications(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Notification::class, 'user_id');
    }

    public function unreadNotificationsCount(): int
    {
        return $this->notifications()->where('is_read', false)->count();
    }

    /**
     * Check if the user has an active vendor subscription (including cancelled but not yet expired plans).
     *
     * @return bool
     */
    public function isSubscriptionActive(): bool
    {
        if (!in_array($this->vendor_subscription_active, ['active', 'yes'])) {
            return false;
        }

        if (!$this->vendor_subscription_expiry) {
            return true;
        }

        return now()->lt($this->vendor_subscription_expiry);
    }

    /**
     * The Growth Partner that referred this user/seller.
     */
    public function referredByPartner(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(GrowthPartner::class, 'referred_by_partner_id');
    }

    /**
     * The Growth Partner profile for this user (when role is partner).
     */
    public function partnerProfile(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(GrowthPartner::class, 'user_id');
    }
    
    /**
     * The Growth Partner profile for this user.
     */
    public function growthPartner(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(GrowthPartner::class, 'user_id');
    }

    protected static function booted()
    {
        static::updated(function ($user) {
            if ($user->role === 'seller' && 
                $user->wasChanged('seller_status') && 
                $user->seller_status === 'approved') {
                
                // 1. Create a notification in database
                try {
                    Notification::create([
                        'user_id' => $user->id,
                        'type' => 'success',
                        'title' => 'Store Approved',
                        'message' => "Congratulations! Your store/seller account has been approved.",
                        'icon' => 'fa-solid fa-circle-check',
                        'action_url' => '/dashboard',
                        'action_label' => 'Go to Dashboard',
                        'is_read' => false,
                    ]);
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Failed to create store approval DB notification: ' . $e->getMessage());
                }

                // 2. Send email to the seller
                try {
                    configureMailSettings();
                    \Illuminate\Support\Facades\Mail::raw(
                        "Congratulations {$user->name}!\n\nYour seller account on SHNOUP has been approved by the administrator. You can now log in to your dashboard and start uploading products/videos.\n\nBest regards,\nThe SHNOUP Team",
                        function ($message) use ($user) {
                            $message->to($user->email)
                                    ->subject('Your SHNOUP Seller Account Has Been Approved!');
                        }
                    );
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Failed to send seller approval email: ' . $e->getMessage());
                }

                // 3. Send Push Notification to the seller
                try {
                    \App\Services\NotificationService::send(
                        $user->id,
                        'Store Approved',
                        'Congratulations! Your store/seller account has been approved.'
                    );
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Failed to send store approval push notification: ' . $e->getMessage());
                }
            }
        });
    }
        /**
     * Get the avatar URL attribute.
     */
    // public function getAvatarUrlAttribute()
    // {
    //     if (empty($this->avatar)) {
    //         return 'https://secure.gravatar.com/avatar/' . md5(strtolower(trim($this->email)));
    //     }

    //     if (str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://')) {
    //         return $this->avatar;
    //     }

    //     return url('storage/' . ltrim($this->avatar, '/'));
    // }
    public function getAvatarUrlAttribute()
    {
        $avatar = $this->avatar;

        if (empty($avatar) && !empty($this->dokan_profile_settings) && is_array($this->dokan_profile_settings)) {
            $avatar = $this->dokan_profile_settings['avatar_url'] 
                   ?? $this->dokan_profile_settings['store_logo'] 
                   ?? $this->dokan_profile_settings['customer_avatar'] 
                   ?? null;
        }

        if (empty($avatar)) {
            return null;
        }

        if (str_starts_with($avatar, 'http://') || str_starts_with($avatar, 'https://')) {
            return $avatar;
        }

        return url('storage/' . ltrim($avatar, '/'));
    }
}
