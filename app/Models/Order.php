<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'qr_token',
        'user_id',
        'surplus_offer_id',
        'quantity',
        'total_amount',
        'status',
        'picked_up_at',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'float',
            'quantity' => 'integer',
            'picked_up_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function surplusOffer(): BelongsTo
    {
        return $this->belongsTo(SurplusOffer::class)->withTrashed();
    }

    public function dispute(): HasOne
    {
        return $this->hasOne(Dispute::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function canBePickedUp(): bool
    {
        return in_array($this->status, ['paid_ready_for_pickup', 'pending_payment']);
    }

    public function isPickedUp(): bool
    {
        return $this->status === 'picked_up';
    }

    public function canBeDisputed(): bool
    {
        return in_array($this->status, ['paid_ready_for_pickup', 'picked_up', 'no_show']) && !$this->dispute;
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['paid_ready_for_pickup', 'pending_payment']);
    }

    public function canBeReviewed(): bool
    {
        return $this->status === 'picked_up' && !$this->review;
    }

    public function getStatusLabelAttribute(): string
    {
        if ($this->relationLoaded('dispute') && $this->dispute) {
            if (in_array($this->dispute->resolution_status, ['resolved_refund', 'resolved_rejected'])) {
                return 'Sengketa Selesai';
            }
            if ($this->status === 'disputed' || in_array($this->dispute->resolution_status, ['open', 'in_review'])) {
                return 'Dalam Sengketa';
            }
        }

        return match ($this->status) {
            'pending_payment' => 'Menunggu Pembayaran',
            'paid_ready_for_pickup' => 'Siap Diambil di Usaha',
            'picked_up' => 'Sudah Diambil',
            'no_show', 'cancelled' => 'Dibatalkan',
            'disputed' => 'Dalam Sengketa',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        if ($this->relationLoaded('dispute') && $this->dispute) {
            if (in_array($this->dispute->resolution_status, ['resolved_refund', 'resolved_rejected'])) {
                return 'bg-indigo-100 text-indigo-800 border-indigo-300';
            }
        }

        return match ($this->status) {
            'paid_ready_for_pickup' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            'picked_up' => 'bg-blue-100 text-blue-800 border-blue-300',
            'pending_payment' => 'bg-amber-100 text-amber-800 border-amber-300',
            'no_show', 'cancelled' => 'bg-rose-100 text-rose-800 border-rose-300',
            'disputed' => 'bg-purple-100 text-purple-800 border-purple-300',
            default => 'bg-slate-100 text-slate-800 border-slate-300',
        };
    }
}
