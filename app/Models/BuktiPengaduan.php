<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BuktiPengaduan extends Model
{
    protected $table = 'bukti_pengaduan';

    protected $fillable = [
        'pengaduan_id',
        'path',
        'nama_file',
        'mime_type',
        'ukuran',
    ];

    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class);
    }

    public function isImage(): bool
    {
        return str_starts_with((string) $this->mime_type, 'image/');
    }

    public function ukuranLabel(): string
    {
        $kb = $this->ukuran / 1024;

        return $kb >= 1024
            ? number_format($kb / 1024, 1, ',', '.').' MB'
            : number_format($kb, 0, ',', '.').' KB';
    }
}
