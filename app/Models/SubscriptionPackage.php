<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'short_description',
        'description',
        'price',
        'price_incl_tax',
        'price_excl_tax',
        'tax_amount',
        'currency',
        'period',
        'period_type',
        'duration_label',
        'product_limit',
        'featured_limit',
        'commission_rate',
        'commission_type',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'price_incl_tax' => 'decimal:2',
        'price_excl_tax' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'status' => 'boolean',
        'period' => 'integer',
        'product_limit' => 'integer',
        'featured_limit' => 'integer',
    ];
}
