<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'booking_id', 'type', 'amount', 'method', 'sender_name',
        'proof_path', 'status', 'admin_note', 'paid_at',
    ];

    protected function casts(): array
    {
        return ['paid_at' => 'datetime'];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function typeLabel(): string
    {
        return $this->type === 'dp' ? 'DP' : 'Pelunasan';
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'terverifikasi' => 'Terverifikasi',
            'ditolak' => 'Ditolak',
            default => 'Menunggu verifikasi',
        };
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            'terverifikasi' => 'success',
            'ditolak' => 'danger',
            default => 'warning',
        };
    }
}
