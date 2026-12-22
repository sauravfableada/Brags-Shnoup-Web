<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartnerPayout extends Model
{
    use HasFactory;

    protected $table = 'partner_payouts';

    protected $fillable = [
        'partner_id',
        'amount',
        'invoice_reference',
        'paid_at',
        'admin_id',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function partner()
    {
        return $this->belongsTo(GrowthPartner::class, 'partner_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function commissions()
    {
        return $this->hasMany(PartnerCommission::class, 'payout_id');
    }
}
