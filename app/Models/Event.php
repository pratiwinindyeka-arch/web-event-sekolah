<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Event extends Model
{
    protected $fillable = ['title', 'description', 'location', 'start_at', 'end_at', 'quota', 'image'];
    protected $casts = ['start_at' => 'datetime', 'end_at' => 'datetime'];

    public function registrations() { return $this->hasMany(Registration::class); }

    // upcoming | ongoing | finished
    public function getStatusAttribute(): string
    {
        $now = now();
        if ($now->lt($this->start_at)) return 'upcoming';
        if ($now->gt($this->end_at)) return 'finished';
        return 'ongoing';
    }

    public function getStatusLabelAttribute(): string
    {
        return ['upcoming' => 'Akan Datang', 'ongoing' => 'Berlangsung', 'finished' => 'Selesai'][$this->status];
    }

    // warna badge sesuai palet: oranye = berlangsung, biru = akan datang, abu = selesai
    public function getStatusColorAttribute(): string
    {
        return ['upcoming' => 'info', 'ongoing' => 'primary', 'finished' => 'secondary'][$this->status];
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    public function getExcerptAttribute(): string
    {
        return Str::limit(strip_tags((string) $this->description), 140);
    }

    public function scopeOngoing($q)  { return $q->where('start_at', '<=', now())->where('end_at', '>=', now()); }
    public function scopeUpcoming($q) { return $q->where('start_at', '>', now()); }
    public function scopeFinished($q) { return $q->where('end_at', '<', now()); }

    /** Filter daftar event: all | ongoing | finished */
    public static function normalizeFilter(?string $filter): string
    {
        return in_array($filter, ['ongoing', 'finished'], true) ? $filter : 'all';
    }

    public function scopeByFilter($q, string $filter)
    {
        return match ($filter) {
            'ongoing'  => $q->ongoing()->orderBy('start_at'),
            'finished' => $q->finished()->orderByDesc('end_at'),
            default    => $q->orderByDesc('start_at'),
        };
    }

    public static function filterCounts(): array
    {
        return [
            'all'      => static::count(),
            'ongoing'  => static::ongoing()->count(),
            'finished' => static::finished()->count(),
        ];
    }
}
