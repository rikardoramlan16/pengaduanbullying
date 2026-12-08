<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\BuktiPengaduan;
use App\Models\KategoriBullying;
use App\Models\Pengaduan;
use App\Models\RiwayatStatus;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    public function __construct(private NotificationService $notifications)
    {
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $query = Pengaduan::where('user_id', $user->id)->with(['kategori', 'assignedGuru']);

        if ($request->filled('status') && array_key_exists($request->status, Pengaduan::statusOptions())) {
            $query->where('status', $request->status);
        }

        $query->search($request->q);

        $pengaduan = $query->latest()->paginate(8)->withQueryString();

        $base = Pengaduan::where('user_id', $user->id);
        $statusCounts = (clone $base)->selectRaw('status, count(*) as total')
            ->groupBy('status')->pluck('total', 'status');

        return view('siswa.pengaduan.index', [
            'pengaduan' => $pengaduan,
            'total' => (clone $base)->count(),
            'statusCounts' => $statusCounts,
        ]);
    }

    public function create()
    {
        $kategori = KategoriBullying::where('is_active', true)->orderBy('nama')->get();

        return view('siswa.pengaduan.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori_bullying,id'],
            'tanggal_kejadian' => ['required', 'date', 'before_or_equal:today'],
            'lokasi' => ['required', 'string', 'max:150'],
            'kronologi' => ['required', 'string', 'min:30', 'max:5000'],
            'pihak_terlibat' => ['nullable', 'string', 'max:1000'],
            'is_anonymous' => ['nullable', 'boolean'],
            'is_urgent' => ['nullable', 'boolean'],
            'bukti' => ['nullable', 'array', 'max:3'],
            'bukti.*' => ['file', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx', 'max:4096'],
        ], [
            'kategori_id.required' => 'Pilih kategori bullying.',
            'kategori_id.exists' => 'Kategori bullying tidak valid.',
            'tanggal_kejadian.required' => 'Tanggal kejadian wajib diisi.',
            'tanggal_kejadian.before_or_equal' => 'Tanggal kejadian tidak boleh melebihi hari ini.',
            'lokasi.required' => 'Lokasi kejadian wajib diisi.',
            'kronologi.required' => 'Kronologi kejadian wajib diisi.',
            'kronologi.min' => 'Kronologi minimal 30 karakter agar dapat dipahami Guru BK.',
            'bukti.*.mimes' => 'Bukti harus berupa JPG, PNG, WEBP, PDF, DOC, atau DOCX.',
            'bukti.*.max' => 'Ukuran setiap bukti maksimal 4 MB.',
        ]);

        $pengaduan = DB::transaction(function () use ($request, $validated) {
            $pengaduan = Pengaduan::create([
                'nomor_pengaduan' => Pengaduan::generateNomor(),
                'user_id' => $request->user()->id,
                'kategori_id' => $validated['kategori_id'],
                'is_anonymous' => $request->boolean('is_anonymous'),
                'is_urgent' => $request->boolean('is_urgent'),
                'tanggal_kejadian' => $validated['tanggal_kejadian'],
                'lokasi' => $validated['lokasi'],
                'kronologi' => $validated['kronologi'],
                'pihak_terlibat' => $validated['pihak_terlibat'] ?? null,
                'status' => Pengaduan::STATUS_MENUNGGU,
            ]);

            if ($request->hasFile('bukti')) {
                foreach ($request->file('bukti') as $file) {
                    $path = $file->store('bukti-pengaduan', 'local');

                    BuktiPengaduan::create([
                        'pengaduan_id' => $pengaduan->id,
                        'path' => $path,
                        'nama_file' => $file->getClientOriginalName(),
                        'mime_type' => $file->getClientMimeType(),
                        'ukuran' => $file->getSize(),
                    ]);
                }
            }

            RiwayatStatus::create([
                'pengaduan_id' => $pengaduan->id,
                'changed_by' => $request->user()->id,
                'status' => Pengaduan::STATUS_MENUNGGU,
                'catatan' => 'Pengaduan dikirim oleh siswa.',
            ]);

            return $pengaduan;
        });

        $this->notifications->send(
            $request->user(),
            'Pengaduan Berhasil Dikirim',
            "Pengaduan {$pengaduan->nomor_pengaduan} telah kami terima. Simpan nomor ini untuk memantau status.",
            'success',
            $pengaduan
        );

        $this->notifications->newPengaduan($pengaduan);

        return redirect()->route('pengaduan.show', $pengaduan)
            ->with('success', "Pengaduan berhasil dikirim. Nomor pengaduan: {$pengaduan->nomor_pengaduan}");
    }

    public function show(Request $request, Pengaduan $pengaduan)
    {
        $this->authorizeOwnership($request, $pengaduan);

        $pengaduan->load(['kategori', 'assignedGuru', 'bukti', 'riwayatStatus.user', 'penanganan.guru', 'pesan.sender']);

        $request->user()->notifikasi()
            ->where('pengaduan_id', $pengaduan->id)
            ->whereNull('dibaca_at')
            ->update(['dibaca_at' => now()]);

        return view('siswa.pengaduan.show', compact('pengaduan'));
    }

    public function status(Request $request)
    {
        $user = $request->user();
        $base = Pengaduan::where('user_id', $user->id);

        $statusCounts = (clone $base)->selectRaw('status, count(*) as total')
            ->groupBy('status')->pluck('total', 'status');

        $aktif = (clone $base)->where('status', '!=', Pengaduan::STATUS_SELESAI)
            ->with(['kategori', 'assignedGuru'])
            ->latest()
            ->get();

        $selesai = (clone $base)->where('status', Pengaduan::STATUS_SELESAI)
            ->with(['kategori'])
            ->latest()
            ->take(5)
            ->get();

        return view('siswa.pengaduan.status', [
            'statusCounts' => $statusCounts,
            'aktif' => $aktif,
            'selesai' => $selesai,
            'total' => (clone $base)->count(),
        ]);
    }

    public function bukti(Request $request, Pengaduan $pengaduan, BuktiPengaduan $bukti)
    {
        $this->authorizeOwnership($request, $pengaduan);
        abort_unless($bukti->pengaduan_id === $pengaduan->id, 404);
        abort_unless(Storage::disk('local')->exists($bukti->path), 404);

        return response()->file(Storage::disk('local')->path($bukti->path), [
            'Content-Type' => $bukti->mime_type ?: 'application/octet-stream',
        ]);
    }

    private function authorizeOwnership(Request $request, Pengaduan $pengaduan): void
    {
        abort_unless($pengaduan->user_id === $request->user()->id, 403, 'Anda tidak berhak melihat pengaduan ini.');
    }
}
