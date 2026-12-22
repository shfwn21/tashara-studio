<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    protected $fillable = ['name', 'type', 'description', 'features', 'price', 'duration_hours', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'foto' => 'Foto',
            'video' => 'Video',
            default => 'Foto + Video',
        };
    }

    public function needsPhotographer(): bool
    {
        return in_array($this->type, ['foto', 'foto_video'], true);
    }

    public function needsVideographer(): bool
    {
        return in_array($this->type, ['video', 'foto_video'], true);
    }

    public function featureList(): array
    {
        $lines = preg_split('/\r?\n/', (string) $this->features) ?: [];
        return array_values(array_filter(array_map('trim', $lines), fn ($l) => $l !== ''));
    }

    public function dpAmount(): int
    {
        return (int) round($this->price * config('tashara.dp_percent') / 100);
    }
}
