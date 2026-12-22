<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Campaign extends Model
{
    protected $fillable = [
        'seller_id',
        'name',
        'boost_plan',
        'boost_plan_id',
        'stripe_session_id',
        'payment_url',
        'status',
        'budget',
        'vat_amount',
        'video_ids',
        'category_ids',
        'shnoupon_code',
        'start_date',
        'end_date',
    ];

    protected $casts = [
        'budget'     => 'decimal:2',
        'vat_amount' => 'decimal:2',
        'video_ids'  => 'array',
        'category_ids' => 'array',
        'start_date' => 'datetime',
        'end_date'   => 'datetime',
    ];

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function boostPlan(): BelongsTo
    {
        return $this->belongsTo(BoostPlan::class, 'boost_plan_id');
    }
}
