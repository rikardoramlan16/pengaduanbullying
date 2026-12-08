<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriBullying;
use App\Models\Pengaduan;
use App\Models\User;
use App\Services\NotificationService;
use App\Services\PengaduanService;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    public function __construct(
        private PengaduanService $pengaduanService,
        private NotificationService $notifications
    ) {
    }

    public function index(Request $request)
    {
        $query = Pengaduan::with(['kategori', 'user', 'assignedGuru']);

        if ($request->filled('status') && array_key_exists($request->status, Pengaduan::statusOptions())) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kategori') && is_numeric($request->kategori)) {
            $query->where('kategori_id', $request->kategori);
        }

        if ($request->filled('guru')) {
            if ($request->guru === 'unassigned') {
                $query->whereNull('assigned_guru_id');
            } elseif (is_numeric($request->guru)) {
                $query->where('assigned_guru_id', $request->guru);
            }
        }

        if ($request->boolean('urgent')) {
            $query->where('is_urgent', true);
        }

        if ($request->filled('anonim')) {
            $query->where('is_anonymous', $request->anonim === '1');
        }

        $query->search($request->q);

        $pengaduan = $query->latest()->paginate(12)->withQueryString();

        $statusCounts = Pengaduan::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $kategori = KategoriBullying::orderBy('nama')->get();
        $guru = User::where('role', User::ROLE_GURU_BK)->where('is_active', true)->orderBy('name')->get();

        return view('admin.pengaduan.index', compact('pengaduan', 'statusCounts', 'kategori', 'guru'));
    }

    public function show(Request $request, Pengaduan $pengaduan)
    {
        $pengaduan->load(['kategori', 'user.siswa', 'assignedGuru', 'bukti', 'riwayatStatus.user', 'penanganan.guru', 'pesan.sender']);

        $request->user()->notifikasi()
            ->where('pengaduan_id', $pengaduan->id)
            ->whereNull('dibaca_at')
            ->update(['dibaca_at' => now()]);

        $guru = User::where('role', User::ROLE_GURU_BK)->where('is_active', true)->orderBy('name')->get();

        return view('admin.pengaduan.show', compact('pengaduan', 'guru'));
    }

    public function assign(Request $request, Pengaduan $pengaduan)
    {
        $validated = $request->validate([
            'assigned_guru_id' => ['nullable', 'exists:users,id'],
        ]);

        if ($validated['assigned_guru_id'] ?? null) {
            $guru = User::findOrFail($validated['assigned_guru_id']);
            abort_unless($guru->isGuruBk(), 422, 'Pengguna yang dipilih bukan Guru BK.');
        }

        $pengaduan->update(['assigned_guru_id' => $validated['assigned_guru_id'] ?? null]);

        if ($pengaduan->assigned_guru_id) {
            $this->notifications->assigned($pengaduan->fresh(['user']), $guru, $request->user());
        }

        return back()->with('success', 'Penugasan Guru BK berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Pengaduan $pengaduan)
    {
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

        return back()->with('success', 'Status pengaduan berhasil diperbarui.');
    }
}
