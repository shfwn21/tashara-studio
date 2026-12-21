<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Crew extends Model
{
    protected $fillable = ['name', 'role', 'specialty', 'bio', 'instagram', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function roleLabel(): string
    {
        return $this->role === 'videografer' ? 'Videografer' : 'Fotografer';
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name));
        $first = mb_substr($parts[0] ?? '', 0, 1);
        $second = isset($parts[1]) ? mb_substr($parts[1], 0, 1) : '';
        return mb_strtoupper($first . $second);
    }

    public function hasBookings(): bool
    {
        return Booking::where('photographer_id', $this->id)
            ->orWhere('videographer_id', $this->id)
            ->exists();
    }
}
