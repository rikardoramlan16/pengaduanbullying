<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GuruBk extends Model
{
    use HasFactory;

    protected $table = 'guru_bk';

    protected $fillable = [
        'user_id',
        'nip',
        'jabatan',
        'alamat',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
