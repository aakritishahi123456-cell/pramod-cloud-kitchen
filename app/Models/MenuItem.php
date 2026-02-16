<?php

namespace App\Models;

use App\Traits\BelongsToKitchen;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MenuItem extends Model
{
    use BelongsToKitchen;

    protected $fillable = [
        'kitchen_id',
        'name',
        'short_description',
        'full_description',
        'ingredients',
        'price',
        'category',
        'spice_level',
        'is_veg',
        'allergens',
        'is_available',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'is_veg' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function reviews(): HasMany
    {
        return $this->hasMany(\App\Domain\Reviews\Review::class)->latest();
    }

    /**
     * Accessor for average rating
     */
    public function getAvgRatingAttribute(): float
    {
        return (float) round($this->reviews()->avg('rating') ?? 0, 1);
    }

    /**
     * Accessor for total review count
     */
    public function getReviewCountAttribute(): int
    {
        return $this->reviews()->count();
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rs. ' . number_format($this->price);
    }

    public function getSpiceInfoAttribute(): array
    {
        return match($this->spice_level) {
            'mild' => ['label' => 'Mild', 'color' => '#BCD9A2', 'count' => 1],
            'medium' => ['label' => 'Medium', 'color' => '#FF9760', 'count' => 2],
            'hot' => ['label' => 'Hot', 'color' => '#ef4444', 'count' => 3],
        };
    }

    public function images(): HasMany
    {
        return $this->hasMany(MenuItemImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(MenuItemImage::class)->where('is_primary', true);
    }

    public function currentOffer(): HasOne
    {
        return $this->hasOne(\App\Domain\Offers\Offer::class)
            ->where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->latest();
    }

    public function getThumbnailUrlAttribute(): string
    {
        $image = $this->primaryImage ?? $this->images()->first();
        return $image ? $image->thumbnail_url : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=400&q=80';
    }
}