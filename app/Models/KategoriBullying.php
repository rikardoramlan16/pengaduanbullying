<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class KategoriBullying extends Model
{
    use HasFactory;

    protected $table = 'kategori_bullying';

    protected $fillable = [
        'nama',
        'slug',
        'deskripsi',
        'warna',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (KategoriBullying $kategori) {
            if (blank($kategori->slug)) {
                $kategori->slug = Str::slug($kategori->nama).'-'.Str::lower(Str::random(4));
            }
        });
    }

    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class, 'kategori_id');
    }

    public function badgeClass(): string
    {
        return match ($this->warna) {
            'red' => 'bg-red-50 text-red-700 ring-red-600/20',
            'amber' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'emerald' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'violet' => 'bg-violet-50 text-violet-700 ring-violet-600/20',
            'sky' => 'bg-sky-50 text-sky-700 ring-sky-600/20',
            default => 'bg-blue-50 text-blue-700 ring-blue-600/20',
        };
    }

    public static function warnaOptions(): array
    {
        return [
            'blue' => 'Biru',
            'red' => 'Merah',
            'amber' => 'Kuning',
            'emerald' => 'Hijau',
            'violet' => 'Ungu',
            'sky' => 'Langit',
        ];
    }
}
