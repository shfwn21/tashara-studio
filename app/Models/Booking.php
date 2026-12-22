<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Booking extends Model
{
    /** Status yang masih "memegang" jadwal crew. */
    public const ACTIVE = ['menunggu_dp', 'terkonfirmasi', 'lunas'];

    protected $fillable = [
        'code', 'user_id', 'package_id', 'photographer_id', 'videographer_id',
        'event_date', 'start_time', 'location', 'notes',
        'total_price', 'dp_amount', 'status', 'dp_due_at',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'dp_due_at' => 'datetime',
        ];
    }

    // ---------- Relasi ----------
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function photographer(): BelongsTo
    {
        return $this->belongsTo(Crew::class, 'photographer_id');
    }

    public function videographer(): BelongsTo
    {
        return $this->belongsTo(Crew::class, 'videographer_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->orderBy('created_at');
    }

    // ---------- Scope ----------
    public function scopeActive(Builder $q): Builder
    {
        return $q->whereIn('status', self::ACTIVE);
    }

    // ---------- Kode booking ----------
    public static function generateCode(): string
    {
        do {
            $code = 'TS-' . now()->format('ymd') . '-' . strtoupper(Str::random(4));
        } while (self::where('code', $code)->exists());

        return $code;
    }

    // ---------- Logika pembayaran ----------
    public function paidAmount(): int
    {
        return (int) $this->payments()->where('status', 'terverifikasi')->sum('amount');
    }

    public function remainingAmount(): int
    {
        return max(0, $this->total_price - $this->paidAmount());
    }

    public function pelunasanAmount(): int
    {
        return $this->total_price - $this->dp_amount;
    }

    public function dpVerified(): bool
    {
        return $this->payments()->where('type', 'dp')->where('status', 'terverifikasi')->exists();
    }

    public function pendingPayment(): ?Payment
    {
        return $this->payments()->where('status', 'menunggu_verifikasi')->first();
    }

    /** Pembayaran berikutnya yang harus dilakukan pelanggan: dp | pelunasan | null. */
    public function nextPaymentType(): ?string
    {
        if (! in_array($this->status, ['menunggu_dp', 'terkonfirmasi'], true)) {
            return null;
        }

        return $this->dpVerified() ? 'pelunasan' : 'dp';
    }

    public function nextPaymentAmount(): int
    {
        return match ($this->nextPaymentType()) {
            'dp' => $this->dp_amount,
            'pelunasan' => $this->pelunasanAmount(),
            default => 0,
        };
    }

    // ---------- Status ----------
    public function statusLabel(): string
    {
        return match ($this->status) {
            'menunggu_dp' => 'Menunggu DP',
            'terkonfirmasi' => 'Terkonfirmasi (DP lunas)',
            'lunas' => 'Lunas',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default => $this->status,
        };
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            'menunggu_dp' => 'warning',
            'terkonfirmasi' => 'info',
            'lunas' => 'success',
            'selesai' => 'secondary',
            'dibatalkan' => 'danger',
            default => 'light',
        };
    }

    public function canBeCancelledByCustomer(): bool
    {
        return $this->status === 'menunggu_dp' && ! $this->pendingPayment();
    }

    /** Batalkan otomatis booking yang DP-nya lewat batas waktu dan belum ada bukti bayar. */
    public static function expireOverdue(): void
    {
        self::where('status', 'menunggu_dp')
            ->where('dp_due_at', '<', now())
            ->whereDoesntHave('payments', fn ($q) => $q->where('status', 'menunggu_verifikasi'))
            ->update(['status' => 'dibatalkan']);
    }

    public function whatsappLink(): string
    {
        $text = "Halo Tashara Studio, saya ingin bertanya tentang booking {$this->code}.";
        return 'https://wa.me/' . config('tashara.whatsapp') . '?text=' . rawurlencode($text);
    }
}
