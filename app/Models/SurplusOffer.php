<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class SurplusOffer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'merchant_id',
        'category_id',
        'title',
        'image_path',
        'offer_type',
        'original_price',
        'discounted_price',
        'total_qty',
        'remaining_qty',
        'pickup_start_at',
        'pickup_end_at',
        'allergen_notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'original_price' => 'float',
            'discounted_price' => 'float',
            'pickup_start_at' => 'datetime',
            'pickup_end_at' => 'datetime',
            'total_qty' => 'integer',
            'remaining_qty' => 'integer',
        ];
    }

    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Scope only active and available offers.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('surplus_offers.status', 'active')
            ->where('surplus_offers.remaining_qty', '>', 0)
            ->where('surplus_offers.pickup_end_at', '>=', now());
    }

    /**
     * Scope to calculate distance using Haversine formula in MySQL.
     * Formula: 6371 * acos(cos(radians($lat)) * cos(radians(merchants.latitude)) * cos(radians(merchants.longitude) - radians($lng)) + sin(radians($lat)) * sin(radians(merchants.latitude)))
     */
    public function scopeNearLocation(Builder $query, float $latitude, float $longitude, ?float $radiusKm = null): Builder
    {
        // Join merchants if not joined
        if (!collect($query->getQuery()->joins)->pluck('table')->contains('merchants')) {
            $query->join('merchants', 'surplus_offers.merchant_id', '=', 'merchants.id');
        }

        $haversine = "(6371 * acos(least(1.0, greatest(-1.0, cos(radians(?)) * cos(radians(merchants.latitude)) * cos(radians(merchants.longitude) - radians(?)) + sin(radians(?)) * sin(radians(merchants.latitude))))))";

        $query->select('surplus_offers.*')
            ->selectRaw("{$haversine} AS distance", [$latitude, $longitude, $latitude]);

        if ($radiusKm !== null && $radiusKm > 0) {
            $query->whereRaw("{$haversine} <= ?", [$latitude, $longitude, $latitude, $radiusKm]);
        }

        return $query;
    }

    public function discountPercentage(): int
    {
        if ($this->original_price <= 0) {
            return 0;
        }
        return (int) round((1 - ($this->discounted_price / $this->original_price)) * 100);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'active'
            && $this->remaining_qty > 0
            && now()->lte($this->pickup_end_at)
            && (!$this->relationLoaded('merchant') || ($this->merchant?->isApproved() ?? false));
    }

    /**
     * Resolve the public URL for the uploaded surplus food image.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image_path)) {
            return null;
        }

        if (Str::startsWith($this->image_path, ['http://', 'https://'])) {
            return $this->image_path;
        }

        return asset('storage/' . ltrim($this->image_path, '/'));
    }

    public function isPickupWindowActive(): bool
    {
        $now = now();
        return $now->between($this->pickup_start_at, $this->pickup_end_at);
    }

    public function formattedPickupWindow(): string
    {
        $start = Carbon::parse($this->pickup_start_at);
        $end = Carbon::parse($this->pickup_end_at);

        if ($start->isSameDay($end)) {
            return $start->translatedFormat('d M Y') . ', ' . $start->format('H:i') . ' - ' . $end->format('H:i') . ' WIB';
        }

        return $start->translatedFormat('d M H:i') . ' - ' . $end->translatedFormat('d M H:i') . ' WIB';
    }
}
