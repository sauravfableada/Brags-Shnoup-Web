<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BoostPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'duration_days',
        'description',
        'allowed_categories',
        'status'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'duration_days' => 'integer',
        'allowed_categories' => 'integer',
        'status' => 'boolean'
    ];

    public function allowsAllCategories(): bool
    {
        return $this->allowed_categories === 0;
    }

    public function canSelectCategories(array $categoryIds): bool
    {
        if ($this->allowsAllCategories()) {
            return true;
        }

        return count($categoryIds) <= $this->allowed_categories;
    }
}
