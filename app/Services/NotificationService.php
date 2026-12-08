<?php

namespace App\Services;

use App\Models\Notifikasi;
use App\Models\Pengaduan;
use App\Models\User;

class NotificationService
{
    public function send(User $user, string $judul, string $pesan, string $tipe = 'info', ?Pengaduan $pengaduan = null, ?string $url = null): Notifikasi
    {
        return Notifikasi::create([
            'user_id' => $user->id,
            'pengaduan_id' => $pengaduan?->id,
            'judul' => $judul,
            'pesan' => $pesan,
            'tipe' => $tipe,
            'url' => $url ?? ($pengaduan ? $this->urlFor($user, $pengaduan) : null),
        ]);
    }

    public function sendToRole(string $role, string $judul, string $pesan, string $tipe = 'info', ?Pengaduan $pengaduan = null): void
    {
        User::where('role', $role)
            ->where('is_active', true)
            ->get()
            ->each(fn (User $user) => $this->send($user, $judul, $pesan, $tipe, $pengaduan));
    }

    public function newPengaduan(Pengaduan $pengaduan): void
    {
        $pengaduan->loadMissing('kategori', 'user');

        if ($pengaduan->is_urgent) {
            $judul = 'Laporan Darurat Baru';
            $pesan = "Pengaduan {$pengaduan->nomor_pengaduan} ditandai DARURAT dan membutuhkan penanganan segera.";
            $tipe = 'danger';
        } else {
            $judul = 'Pengaduan Baru Masuk';
            $pesan = "Pengaduan {$pengaduan->nomor_pengaduan} ({$pengaduan->kategori?->nama}) telah dikirim dan menunggu pemeriksaan.";
            $tipe = 'warning';
        }

        $this->sendToRole(User::ROLE_GURU_BK, $judul, $pesan, $tipe, $pengaduan);
        $this->sendToRole(User::ROLE_ADMIN, $judul, $pesan, $tipe, $pengaduan);
    }

    public function statusChanged(Pengaduan $pengaduan, User $actor, ?string $catatan = null): void
    {
        $pengaduan->loadMissing('user', 'assignedGuru');

        $tipe = $pengaduan->status === Pengaduan::STATUS_SELESAI ? 'success' : 'info';
        $judul = 'Status Pengaduan Diperbarui';
        $pesan = "Pengaduan {$pengaduan->nomor_pengaduan} kini berstatus {$pengaduan->statusLabel()}.";

        if ($catatan) {
            $pesan .= ' Catatan: '.$catatan;
        }

        if ($pengaduan->user && $pengaduan->user_id !== $actor->id) {
            $this->send($pengaduan->user, $judul, $pesan, $tipe, $pengaduan);
        }

        if ($pengaduan->assignedGuru && $pengaduan->assigned_guru_id !== $actor->id) {
            $this->send($pengaduan->assignedGuru, $judul, $pesan, $tipe, $pengaduan);
        }
    }

    public function newMessage(Pengaduan $pengaduan, User $sender, User $receiver): void
    {
        $this->send(
            $receiver,
            'Pesan Baru',
            "{$sender->name} mengirim pesan terkait pengaduan {$pengaduan->nomor_pengaduan}.",
            'message',
            $pengaduan
        );
    }

    public function assigned(Pengaduan $pengaduan, User $guru, User $actor): void
    {
        $this->send(
            $guru,
            'Penugasan Pengaduan',
            "Anda ditugaskan menangani pengaduan {$pengaduan->nomor_pengaduan}.",
            'info',
            $pengaduan
        );

        if ($pengaduan->user_id !== $actor->id) {
            $this->send(
                $pengaduan->user,
                'Pengaduan Sedang Ditangani',
                "Pengaduan {$pengaduan->nomor_pengaduan} telah ditugaskan kepada Guru BK dan akan segera diperiksa.",
                'info',
                $pengaduan
            );
        }
    }

    public function urlFor(User $user, Pengaduan $pengaduan): string
    {
        return match ($user->role) {
            User::ROLE_ADMIN => route('admin.pengaduan.show', $pengaduan),
            User::ROLE_GURU_BK => route('guru.pengaduan.show', $pengaduan),
            default => route('pengaduan.show', $pengaduan),
        };
    }
}
