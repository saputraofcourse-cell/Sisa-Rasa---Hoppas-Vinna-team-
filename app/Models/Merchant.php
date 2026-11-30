<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Merchant extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'store_name',
        'description',
        'address',
        'province',
        'city',
        'district',
        'postal_code',
        'street_address',
        'address_detail',
        'latitude',
        'longitude',
        'operating_hours',
        'operating_days',
        'verification_status',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function surplusOffers(): HasMany
    {
        return $this->hasMany(SurplusOffer::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function isApproved(): bool
    {
        return $this->verification_status === 'approved';
    }

    public function isPending(): bool
    {
        return $this->verification_status === 'pending';
    }

    public function isNeedsRevision(): bool
    {
        return $this->verification_status === 'needs_revision';
    }

    public function isRejected(): bool
    {
        return $this->verification_status === 'rejected';
    }

    public function averageRating(): float
    {
        return round($this->reviews()->avg('rating') ?: 5.0, 1);
    }
}
