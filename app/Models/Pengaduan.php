<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_DITINJAU = 'ditinjau';
    public const STATUS_DIPROSES = 'diproses';
    public const STATUS_PERLU_TINDAK_LANJUT = 'perlu_tindak_lanjut';
    public const STATUS_SELESAI = 'selesai';

    protected $table = 'pengaduan';

    protected $fillable = [
        'nomor_pengaduan',
        'user_id',
        'kategori_id',
        'assigned_guru_id',
        'is_anonymous',
        'is_urgent',
        'tanggal_kejadian',
        'lokasi',
        'kronologi',
        'pihak_terlibat',
        'status',
        'ditinjau_at',
        'selesai_at',
    ];

    protected function casts(): array
    {
        return [
            'is_anonymous' => 'boolean',
            'is_urgent' => 'boolean',
            'tanggal_kejadian' => 'date',
            'ditinjau_at' => 'datetime',
            'selesai_at' => 'datetime',
        ];
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_MENUNGGU => 'Menunggu',
            self::STATUS_DITINJAU => 'Ditinjau',
            self::STATUS_DIPROSES => 'Diproses',
            self::STATUS_PERLU_TINDAK_LANJUT => 'Perlu Tindak Lanjut',
            self::STATUS_SELESAI => 'Selesai',
        ];
    }

    public static function statusColors(): array
    {
        return [
            self::STATUS_MENUNGGU => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            self::STATUS_DITINJAU => 'bg-sky-50 text-sky-700 ring-sky-600/20',
            self::STATUS_DIPROSES => 'bg-blue-50 text-blue-700 ring-blue-600/20',
            self::STATUS_PERLU_TINDAK_LANJUT => 'bg-orange-50 text-orange-700 ring-orange-600/20',
            self::STATUS_SELESAI => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        ];
    }

    public static function statusIcons(): array
    {
        return [
            self::STATUS_MENUNGGU => 'clock',
            self::STATUS_DITINJAU => 'search',
            self::STATUS_DIPROSES => 'loader-circle',
            self::STATUS_PERLU_TINDAK_LANJUT => 'alert-triangle',
            self::STATUS_SELESAI => 'check-circle-2',
        ];
    }

    public static function generateNomor(): string
    {
        $prefix = 'PGD-'.now()->format('Ymd').'-';
        $last = static::where('nomor_pengaduan', 'like', $prefix.'%')
            ->orderByDesc('nomor_pengaduan')
            ->value('nomor_pengaduan');

        $sequence = 1;
        if ($last) {
            $sequence = (int) substr($last, -4) + 1;
        }

        do {
            $nomor = $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
            $sequence++;
        } while (static::where('nomor_pengaduan', $nomor)->exists());

        return $nomor;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriBullying::class, 'kategori_id');
    }

    public function assignedGuru()
    {
        return $this->belongsTo(User::class, 'assigned_guru_id');
    }

    public function bukti()
    {
        return $this->hasMany(BuktiPengaduan::class);
    }

    public function riwayatStatus()
    {
        return $this->hasMany(RiwayatStatus::class)->latest();
    }

    public function penanganan()
    {
        return $this->hasMany(Penanganan::class)->latest('tanggal')->latest('id');
    }

    public function pesan()
    {
        return $this->hasMany(Pesan::class)->oldest();
    }

    public function statusLabel(): string
    {
        return self::statusOptions()[$this->status] ?? ucfirst($this->status);
    }

    public function statusColor(): string
    {
        return self::statusColors()[$this->status] ?? 'bg-slate-50 text-slate-700 ring-slate-600/20';
    }

    public function statusIcon(): string
    {
        return self::statusIcons()[$this->status] ?? 'circle';
    }

    public function isSelesai(): bool
    {
        return $this->status === self::STATUS_SELESAI;
    }

    public function pelaporLabel(?User $viewer = null): string
    {
        if (! $this->is_anonymous || ($viewer && $viewer->isAdmin())) {
            return $this->user?->name ?? 'Tidak diketahui';
        }

        return 'Anonim';
    }

    public function canBeViewedBy(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isSiswa()) {
            return $this->user_id === $user->id;
        }

        if ($user->isGuruBk()) {
            return $this->assigned_guru_id === $user->id
                || $this->assigned_guru_id === null;
        }

        return false;
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }

        if ($user->isGuruBk()) {
            return $query->where(function (Builder $q) use ($user) {
                $q->where('assigned_guru_id', $user->id)
                    ->orWhereNull('assigned_guru_id');
            });
        }

        return $query->where('user_id', $user->id);
    }

    public function scopeUrgent(Builder $query): Builder
    {
        return $query->where('is_urgent', true)->where('status', '!=', self::STATUS_SELESAI);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('nomor_pengaduan', 'like', "%{$term}%")
                ->orWhere('lokasi', 'like', "%{$term}%")
                ->orWhere('kronologi', 'like', "%{$term}%")
                ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'like', "%{$term}%"))
                ->orWhereHas('kategori', fn (Builder $k) => $k->where('nama', 'like', "%{$term}%"));
        });
    }

    public function unreadMessagesFor(User $user): int
    {
        return $this->pesan()
            ->where('receiver_id', $user->id)
            ->whereNull('dibaca_at')
            ->count();
    }
}
