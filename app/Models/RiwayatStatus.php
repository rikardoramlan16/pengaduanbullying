<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatStatus extends Model
{
    protected $table = 'riwayat_status';

    protected $fillable = [
        'pengaduan_id',
        'changed_by',
        'status',
        'catatan',
    ];

    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function statusLabel(): string
    {
        return Pengaduan::statusOptions()[$this->status] ?? ucfirst($this->status);
    }

    public function statusColor(): string
    {
        return Pengaduan::statusColors()[$this->status] ?? 'bg-slate-50 text-slate-700 ring-slate-600/20';
    }

    public function statusIcon(): string
    {
        return Pengaduan::statusIcons()[$this->status] ?? 'circle';
    }
}
