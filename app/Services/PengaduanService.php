<?php

namespace App\Services;

use App\Models\Pengaduan;
use App\Models\RiwayatStatus;
use App\Models\User;

class PengaduanService
{
    public function __construct(private NotificationService $notifications)
    {
    }

    public function changeStatus(Pengaduan $pengaduan, string $status, ?User $actor, ?string $catatan = null): void
    {
        if (! array_key_exists($status, Pengaduan::statusOptions())) {
            return;
        }

        $oldStatus = $pengaduan->status;

        $pengaduan->status = $status;

        if ($status === Pengaduan::STATUS_DITINJAU && ! $pengaduan->ditinjau_at) {
            $pengaduan->ditinjau_at = now();
        }

        if ($status === Pengaduan::STATUS_SELESAI) {
            $pengaduan->selesai_at = now();
        } else {
            $pengaduan->selesai_at = null;
        }

        $pengaduan->save();

        RiwayatStatus::create([
            'pengaduan_id' => $pengaduan->id,
            'changed_by' => $actor?->id,
            'status' => $status,
            'catatan' => $catatan,
        ]);

        if ($oldStatus !== $status && $actor) {
            $this->notifications->statusChanged($pengaduan, $actor, $catatan);
        }
    }
}
