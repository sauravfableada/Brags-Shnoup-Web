<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartnerCommission extends Model
{
    use HasFactory;

    protected $table = 'partner_commissions';

    protected $fillable = [
        'partner_id',
        'business_user_id',
        'order_id',
        'subscription_amount_ex_vat',
        'commission_percentage',
        'commission_amount',
        'status',
        'paid_at',
        'payout_id',
    ];

    protected $casts = [
        'subscription_amount_ex_vat' => 'decimal:2',
        'commission_percentage' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function partner()
    {
        return $this->belongsTo(GrowthPartner::class, 'partner_id');
    }

    public function business()
    {
        return $this->belongsTo(User::class, 'business_user_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function payout()
    {
        return $this->belongsTo(PartnerPayout::class, 'payout_id');
    }
}
