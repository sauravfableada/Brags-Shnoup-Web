<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignCheckout extends Model
{
    protected $fillable = [
        'seller_id',
        'boost_plan_id',
        'campaign_name',
        'boost_plan_name',
        'video_ids',
        'category_ids',
        'shnoupon_code',
        'start_date',
        'end_date',
        'subtotal',
        'vat_amount',
        'total',
        'stripe_session_id',
        'success_scheme',
        'source',
        'status',
    ];

    protected $casts = [
        'video_ids'    => 'array',
        'category_ids' => 'array',
        'subtotal'     => 'decimal:2',
        'vat_amount'   => 'decimal:2',
        'total'        => 'decimal:2',
        'start_date'   => 'date',
        'end_date'     => 'date',
    ];

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}
