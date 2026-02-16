
<?php

namespace App\Domain\Offers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Offer extends Model
{
    protected $fillable = [
        'menu_item_id',
        'discount_type',
        'discount_value',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'discount_value' => 'decimal:2',
    ];

    /**
     * Relationship to the MenuItem.
     */
    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }

    /**
     * Scope to only include currently active offers.
     */
    public function scopeActive(Builder $query): void
    {
        $now = now();
        $query->where('is_active', true)
              ->where('start_date', '<=', $now)
              ->where('end_date', '>=', $now);
    }

    /**
     * Calculate the discounted price for a given base price.
     */
    public function getDiscountedPrice(float $basePrice): float
    {
        if ($this->discount_type === 'percent') {
            $discount = ($basePrice * ($this->discount_value / 100));
        } else {
            $discount = $this->discount_value;
        }

        return (float) max(0, $basePrice - $discount);
    }
}
