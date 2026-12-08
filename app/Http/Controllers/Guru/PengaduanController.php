<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\BuktiPengaduan;
use App\Models\KategoriBullying;
use App\Models\Pengaduan;
use App\Models\Penanganan;
use App\Services\NotificationService;
use App\Services\PengaduanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    public function __construct(
        private PengaduanService $pengaduanService,
        private NotificationService $notifications
    ) {
    }

    public function masuk(Request $request)
    {
        return $this->listing($request, 'masuk');
    }

    public function pemeriksaan(Request $request)
    {
        return $this->listing($request, 'pemeriksaan');
    }

    public function penanganan(Request $request)
    {
        return $this->listing($request, 'penanganan');
    }

    public function riwayat(Request $request)
    {
        return $this->listing($request, 'riwayat');
    }

    private function listing(Request $request, string $mode)
    {
        $user = $request->user();
        $query = Pengaduan::visibleTo($user)->with(['kategori', 'user', 'assignedGuru']);

        $modeLabel = match ($mode) {
            'pemeriksaan' => 'Pemeriksaan Pengaduan',
            'penanganan' => 'Proses Penanganan',
            'riwayat' => 'Riwayat Pengaduan',
            default => 'Pengaduan Masuk',
        };

        if ($mode === 'pemeriksaan') {
            $query->whereIn('status', [Pengaduan::STATUS_MENUNGGU, Pengaduan::STATUS_DITINJAU]);
        } elseif ($mode === 'penanganan') {
            $query->whereIn('status', [Pengaduan::STATUS_DIPROSES, Pengaduan::STATUS_PERLU_TINDAK_LANJUT]);
        } elseif ($mode === 'riwayat') {
            $query->where('status', Pengaduan::STATUS_SELESAI);
        } else {
            $query->where('status', '!=', Pengaduan::STATUS_SELESAI);
        }

        if ($request->filled('status') && array_key_exists($request->status, Pengaduan::statusOptions())) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kategori') && is_numeric($request->kategori)) {
            $query->where('kategori_id', $request->kategori);
        }

        if ($request->boolean('urgent')) {
            $query->where('is_urgent', true);
        }

        $query->search($request->q);

        $pengaduan = $query->latest()->paginate(10)->withQueryString();

        $base = Pengaduan::visibleTo($user);
        $statusCounts = (clone $base)->selectRaw('status, count(*) as total')
            ->groupBy('status')->pluck('total', 'status');
        $kategori = KategoriBullying::where('is_active', true)->orderBy('nama')->get();

        return view('guru.pengaduan.index', [
            'pengaduan' => $pengaduan,
            'mode' => $mode,
            'modeLabel' => $modeLabel,
            'statusCounts' => $statusCounts,
            'kategori' => $kategori,
            'totalMasuk' => (clone $base)->count(),
            'unassigned' => (clone $base)->whereNull('assigned_guru_id')->count(),
            'urgentCount' => (clone $base)->urgent()->count(),
        ]);
    }

    public function show(Request $request, Pengaduan $pengaduan)
    {
        abort_unless($pengaduan->canBeViewedBy($request->user()), 403, 'Anda tidak berwenang mengakses pengaduan ini.');

        $pengaduan->load(['kategori', 'user', 'assignedGuru', 'bukti', 'riwayatStatus.user', 'penanganan.guru', 'pesan.sender']);

        $request->user()->notifikasi()
            ->where('pengaduan_id', $pengaduan->id)
            ->whereNull('dibaca_at')
            ->update(['dibaca_at' => now()]);

        return view('guru.pengaduan.show', [
            'pengaduan' => $pengaduan,
            'guruBk' => \App\Models\User::where('role', \App\Models\User::ROLE_GURU_BK)
                ->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function claim(Request $request, Pengaduan $pengaduan)
    {
        abort_unless($pengaduan->canBeViewedBy($request->user()), 403);
        abort_if($pengaduan->assigned_guru_id !== null && $pengaduan->assigned_guru_id !== $request->user()->id, 403, 'Pengaduan ini sudah ditangani Guru BK lain.');

        if ($pengaduan->assigned_guru_id === $request->user()->id) {
            return back()->with('info', 'Pengaduan ini sudah ditugaskan kepada Anda.');
        }

        DB::transaction(function () use ($request, $pengaduan) {
            $pengaduan->assigned_guru_id = $request->user()->id;
            $pengaduan->save();

            if ($pengaduan->status === Pengaduan::STATUS_MENUNGGU) {
                $this->pengaduanService->changeStatus(
                    $pengaduan,
                    Pengaduan::STATUS_DITINJAU,
                    $request->user(),
                    'Pengaduan diambil alih untuk pemeriksaan oleh Guru BK.'
                );
            }
        });

        $this->notifications->send(
            $request->user(),
            'Penugasan Pengaduan',
            "Anda kini menangani pengaduan {$pengaduan->nomor_pengaduan}.",
            'info',
            $pengaduan
        );

        return back()->with('success', 'Pengaduan berhasil diambil alih. Status diperbarui menjadi Ditinjau.');
    }

    public function updateStatus(Request $request, Pengaduan $pengaduan)
    {
        $this->authorizeHandler($request, $pengaduan);

        $validated = $request->validate([
            'status' => ['required', 'in:'.implode(',', array_keys(Pengaduan::statusOptions()))],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->pengaduanService->changeStatus(
            $pengaduan,
            $validated['status'],
            $request->user(),
            $validated['catatan'] ?? null
        );

        return back()->with('success', 'Status pengaduan berhasil diperbarui menjadi '.$pengaduan->fresh()->statusLabel().'.');
    }

    public function storePenanganan(Request $request, Pengaduan $pengaduan)
    {
        $this->authorizeHandler($request, $pengaduan);

        $validated = $request->validate([
            'tindakan' => ['required', 'string', 'max:200'],
            'catatan' => ['required', 'string', 'min:10', 'max:3000'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'status' => ['nullable', 'in:'.implode(',', array_keys(Pengaduan::statusOptions()))],
        ], [
            'tindakan.required' => 'Jenis tindakan wajib diisi.',
            'catatan.required' => 'Catatan penanganan wajib diisi.',
            'catatan.min' => 'Catatan penanganan minimal 10 karakter.',
            'tanggal.required' => 'Tanggal penanganan wajib diisi.',
        ]);

        DB::transaction(function () use ($request, $pengaduan, $validated) {
            Penanganan::create([
                'pengaduan_id' => $pengaduan->id,
                'guru_id' => $request->user()->id,
                'tindakan' => $validated['tindakan'],
                'catatan' => $validated['catatan'],
                'tanggal' => $validated['tanggal'],
            ]);

            $newStatus = $validated['status'] ?? null;

            if ($newStatus && $newStatus !== $pengaduan->status) {
                $this->pengaduanService->changeStatus(
                    $pengaduan,
                    $newStatus,
                    $request->user(),
                    'Penanganan: '.$validated['tindakan']
                );
            }
        });

        $this->notifications->send(
            $pengaduan->user,
            'Catatan Penanganan Baru',
            "Guru BK menambahkan catatan penanganan pada pengaduan {$pengaduan->nomor_pengaduan}.",
            'info',
            $pengaduan
        );

        return back()->with('success', 'Catatan penanganan berhasil disimpan.');
    }

    public function laporanPenanganan(Request $request, Pengaduan $pengaduan)
    {
        abort_unless($pengaduan->canBeViewedBy($request->user()), 403);

        $pengaduan->load(['kategori', 'user.siswa', 'assignedGuru', 'bukti', 'riwayatStatus.user', 'penanganan.guru']);

        return view('guru.pengaduan.laporan', compact('pengaduan'));
    }

    public function bukti(Request $request, Pengaduan $pengaduan, BuktiPengaduan $bukti)
    {
        abort_unless($pengaduan->canBeViewedBy($request->user()), 403);
        abort_unless($bukti->pengaduan_id === $pengaduan->id, 404);
        abort_unless(Storage::disk('local')->exists($bukti->path), 404);

        return response()->file(Storage::disk('local')->path($bukti->path), [
            'Content-Type' => $bukti->mime_type ?: 'application/octet-stream',
        ]);
    }

    private function authorizeHandler(Request $request, Pengaduan $pengaduan): void
    {
        abort_unless($pengaduan->canBeViewedBy($request->user()), 403);

        if ($pengaduan->assigned_guru_id === null) {
            $pengaduan->assigned_guru_id = $request->user()->id;
            $pengaduan->save();

            if ($pengaduan->status === Pengaduan::STATUS_MENUNGGU) {
                $this->pengaduanService->changeStatus(
                    $pengaduan,
                    Pengaduan::STATUS_DITINJAU,
                    $request->user(),
                    'Pengaduan diambil alih untuk pemeriksaan oleh Guru BK.'
                );
            }
        }

        abort_unless($pengaduan->assigned_guru_id === $request->user()->id, 403, 'Pengaduan ini ditangani Guru BK lain.');
    }
}
