<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';

    protected $fillable = [
        'user_id',
        'pengaduan_id',
        'judul',
        'pesan',
        'tipe',
        'url',
        'dibaca_at',
    ];

    protected function casts(): array
    {
        return [
            'dibaca_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class);
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->whereNull('dibaca_at');
    }

    public function icon(): string
    {
        return match ($this->tipe) {
            'success' => 'check-circle-2',
            'warning' => 'alert-triangle',
            'danger' => 'siren',
            'message' => 'message-circle',
            default => 'bell',
        };
    }

    public function iconColor(): string
    {
        return match ($this->tipe) {
            'success' => 'bg-emerald-50 text-emerald-600',
            'warning' => 'bg-amber-50 text-amber-600',
            'danger' => 'bg-red-50 text-red-600',
            'message' => 'bg-violet-50 text-violet-600',
            default => 'bg-blue-50 text-blue-600',
        };
    }
}
