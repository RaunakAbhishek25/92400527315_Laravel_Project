<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Service extends Model
{
    use HasFactory;

    /**
     * Exact four garden/lawn size tiers supported across booking and admin pricing.
     */
    public const GARDEN_SIZES = [
        'small' => 'Small Garden (< 500 sq ft)',
        'medium' => 'Medium Garden (500 - 2,000 sq ft)',
        'large' => 'Large Garden / Estate (> 2,000 sq ft)',
        'commercial' => 'Commercial / Institutional Property',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'slug',
        'name',
        'subtitle',
        'category',
        'icon',
        'icon_color',
        'icon_bg',
        'image',
        'price',
        'small_price',
        'medium_price',
        'large_price',
        'commercial_price',
        'pricing_estimate',
        'estimated_duration',
        'recommended_frequency',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'small_price' => 'decimal:2',
        'medium_price' => 'decimal:2',
        'large_price' => 'decimal:2',
        'commercial_price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Bookings that include this service.
     */
    public function bookings(): BelongsToMany
    {
        return $this->belongsToMany(Booking::class, 'booking_services')
            ->withPivot(['price', 'is_price_on_inspection'])
            ->withTimestamps();
    }

    /**
     * Scope to filter active services.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Format an INR price value cleanly, or show 'Price on Inspection' if null.
     */
    public static function formatInr(?float $amount): string
    {
        if ($amount === null) {
            return 'Price on Inspection';
        }

        return '₹' . (fmod($amount, 1.0) == 0.0 ? number_format($amount, 0) : number_format($amount, 2));
    }

    /**
     * Calculate the authoritative price for a specific garden size.
     * Returns null when 'Price on Inspection' applies (default for commercial unless configured).
     */
    public function getPriceForSize(string $size): ?float
    {
        $baseSmall = (float) ($this->small_price ?? $this->price);

        return match (strtolower(trim($size))) {
            'small' => round($baseSmall, 2),
            'medium' => $this->medium_price !== null
                ? round((float) $this->medium_price, 2)
                : round($baseSmall * 1.5, 2),
            'large' => $this->large_price !== null
                ? round((float) $this->large_price, 2)
                : round($baseSmall * 2.0, 2),
            'commercial' => $this->commercial_price !== null
                ? round((float) $this->commercial_price, 2)
                : null,
            default => round($baseSmall, 2),
        };
    }

    /**
     * Return associative array of configured prices keyed by garden size.
     *
     * @return array<string, float|null>
     */
    public function getSizePricingMapAttribute(): array
    {
        return [
            'small' => $this->getPriceForSize('small'),
            'medium' => $this->getPriceForSize('medium'),
            'large' => $this->getPriceForSize('large'),
            'commercial' => $this->getPriceForSize('commercial'),
        ];
    }

    /**
     * Format base (Small Garden) price in Indian Rupees (₹).
     */
    public function getFormattedPriceAttribute(): string
    {
        return self::formatInr($this->getPriceForSize('small'));
    }
}
