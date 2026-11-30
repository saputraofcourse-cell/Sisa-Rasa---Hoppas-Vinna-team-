<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dispute extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'user_id',
        'previous_order_status',
        'reason_category',
        'description',
        'resolution_status',
        'admin_notes',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->resolution_status) {
            'open' => 'Menunggu Review Admin',
            'in_review' => 'Sedang Ditinjau Admin',
            'resolved_refund' => 'Disetujui (Refund)',
            'resolved_rejected' => 'Ditolak Admin',
            default => ucfirst(str_replace('_', ' ', $this->resolution_status)),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->resolution_status) {
            'open' => 'bg-amber-100 text-amber-800 border-amber-300',
            'in_review' => 'bg-blue-100 text-blue-800 border-blue-300',
            'resolved_refund' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            'resolved_rejected' => 'bg-rose-100 text-rose-800 border-rose-300',
            default => 'bg-slate-100 text-slate-800 border-slate-300',
        };
    }
}
