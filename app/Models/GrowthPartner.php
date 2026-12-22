<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GrowthPartner extends Model
{
    use HasFactory;

    protected $table = 'growth_partners';

    protected $fillable = [
        'user_id',
        'partner_code',
        'commission_percentage',
        'status',
        'notes',
        'agreement_path',
        'agreement_original_name',
        'agreement_file_size',
        'agreement_mime_type',
        'agreement_uploaded_at',
    ];

    protected $casts = [
        'commission_percentage' => 'decimal:2',
        'agreement_uploaded_at' => 'datetime',
        'agreement_file_size'   => 'integer',
    ];

    /**
     * Check if a signed agreement PDF has been uploaded and exists on disk.
     */
    public function hasAgreement(): bool
    {
        if (empty($this->agreement_path)) {
            return false;
        }

        return \Illuminate\Support\Facades\Storage::disk('local')->exists($this->agreement_path)
            || \Illuminate\Support\Facades\Storage::disk('public')->exists($this->agreement_path)
            || file_exists(storage_path('app/' . $this->agreement_path))
            || file_exists(storage_path('app/private/' . $this->agreement_path));
    }

    /**
     * Format agreement file size in human-readable KB/MB.
     */
    public function getFormattedAgreementSizeAttribute(): string
    {
        $bytes = (int) ($this->agreement_file_size ?? 0);
        if ($bytes <= 0) {
            return '0 KB';
        }
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        return number_format($bytes / 1024, 0) . ' KB';
    }

    /**
     * The User account associated with this partner profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Businesses (sellers/vendors) referred by this partner.
     */
    public function businesses()
    {
        return $this->hasMany(User::class, 'referred_by_partner_id');
    }

    /**
     * All commission earnings logged for this partner.
     */
    public function commissions()
    {
        return $this->hasMany(PartnerCommission::class, 'partner_id');
    }

    /**
     * All manual payouts logged for this partner.
     */
    public function payouts()
    {
        return $this->hasMany(PartnerPayout::class, 'partner_id');
    }

    /**
     * Total qualifying subscription revenue generated (ex-VAT).
     */
    public function getTotalRevenueAttribute(): float
    {
        return (float) $this->commissions()->sum('subscription_amount_ex_vat');
    }

    /**
     * Total commission earned by this partner to date.
     */
    public function getTotalCommissionEarnedAttribute(): float
    {
        return (float) $this->commissions()->sum('commission_amount');
    }

    /**
     * Total commission marked as paid to date.
     */
    public function getTotalCommissionPaidAttribute(): float
    {
        // return (float) $this->commissions()->where('status', 'paid')->sum('commission_amount');
        return (float) $this->payouts()->sum('amount');
    }

    /**
     * Outstanding commission balance waiting to be paid.
     */
    public function getOutstandingCommissionAttribute(): float
    {
        $earned = $this->total_commission_earned;
        $paid = $this->total_commission_paid;
        return max(0.0, round($earned - $paid, 2));
    }

    /**
     * Count of actively subscribed businesses referred by this partner.
     */
    public function getActiveBusinessesCountAttribute(): int
    {
        return $this->businesses()
            ->whereIn('vendor_subscription_active', ['active', 'yes'])
            ->count();
    }
}
