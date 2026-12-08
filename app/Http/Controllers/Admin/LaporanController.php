<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriBullying;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->filteredQuery($request);

        $statusCounts = (clone $query)->selectRaw('status, count(*) as total')
            ->groupBy('status')->pluck('total', 'status');

        $total = (int) $statusCounts->sum();
        $selesai = (int) ($statusCounts[Pengaduan::STATUS_SELESAI] ?? 0);

        $kategoriBreakdown = (clone $query)
            ->selectRaw('kategori_id, count(*) as total')
            ->groupBy('kategori_id')
            ->with('kategori')
            ->get()
            ->map(fn ($row) => [
                'nama' => $row->kategori?->nama ?? 'Tanpa Kategori',
                'total' => (int) $row->total,
            ])
            ->sortByDesc('total')
            ->values();

        $lokasi = (clone $query)
            ->selectRaw('lokasi, count(*) as total')
            ->groupBy('lokasi')
            ->orderByDesc('total')
            ->take(6)
            ->get();

        $guruPerformance = User::where('role', User::ROLE_GURU_BK)
            ->withCount([
                'assignedPengaduan as total_ditangani',
                'assignedPengaduan as total_selesai' => fn (Builder $q) => $q->where('status', Pengaduan::STATUS_SELESAI),
            ])
            ->orderByDesc('total_ditangani')
            ->get();

        $items = (clone $query)->with(['kategori', 'user', 'assignedGuru'])->latest()->paginate(10)->withQueryString();
        $chart = $this->monthlySeries(clone $query, 12);
        $kategoriChart = $this->categorySeries(clone $query);

        $kategori = KategoriBullying::orderBy('nama')->get();

        return view('admin.laporan.index', [
            'items' => $items,
            'chart' => $chart,
            'kategoriChart' => $kategoriChart,
            'kategoriBreakdown' => $kategoriBreakdown,
            'lokasi' => $lokasi,
            'guruPerformance' => $guruPerformance,
            'kategori' => $kategori,
            'statusCounts' => $statusCounts,
            'total' => $total,
            'selesai' => $selesai,
            'aktif' => $total - $selesai,
            'darurat' => (clone $query)->where('is_urgent', true)->count(),
            'anonim' => (clone $query)->where('is_anonymous', true)->count(),
        ]);
    }

    public function export(Request $request)
    {
        $items = $this->filteredQuery($request)
            ->with(['kategori', 'user', 'assignedGuru'])
            ->latest()
            ->get();

        return response()->streamDownload(function () use ($items) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'Nomor', 'Tanggal Lapor', 'Pelapor', 'Anonim', 'Kategori', 'Tanggal Kejadian',
                'Lokasi', 'Status', 'Guru BK', 'Darurat', 'Jumlah Penanganan',
            ]);

            foreach ($items as $item) {
                fputcsv($handle, [
                    $item->nomor_pengaduan,
                    $item->created_at->format('d/m/Y H:i'),
                    $item->user?->name,
                    $item->is_anonymous ? 'Ya' : 'Tidak',
                    $item->kategori?->nama ?? '-',
                    $item->tanggal_kejadian?->format('d/m/Y'),
                    $item->lokasi,
                    $item->statusLabel(),
                    $item->assignedGuru?->name ?? '-',
                    $item->is_urgent ? 'Ya' : 'Tidak',
                    $item->penanganan()->count(),
                ]);
            }

            fclose($handle);
        }, 'laporan-statistik-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filteredQuery(Request $request): Builder
    {
        $query = Pengaduan::query();

        if ($request->filled('status') && array_key_exists($request->status, Pengaduan::statusOptions())) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kategori') && is_numeric($request->kategori)) {
            $query->where('kategori_id', $request->kategori);
        }

        if ($request->filled('dari')) {
            $query->whereDate('created_at', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('created_at', '<=', $request->sampai);
        }

        if ($request->filled('q')) {
            $query->search($request->q);
        }

        return $query;
    }

    private function monthlySeries(Builder $query, int $months): array
    {
        $start = now()->startOfMonth()->subMonths($months - 1);
        $rows = $query->where('created_at', '>=', $start)
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as bulan, count(*) as total")
            ->groupBy('bulan')->pluck('total', 'bulan');

        $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $labels = [];
        $data = [];

        for ($i = $months - 1; $i >= 0; $i--) {
            $date = Carbon::now()->startOfMonth()->subMonths($i);
            $labels[] = $bulan[$date->month - 1].' '.$date->format('Y');
            $data[] = (int) ($rows[$date->format('Y-m')] ?? 0);
        }

        return ['labels' => $labels, 'data' => $data];
    }

    private function categorySeries(Builder $query): array
    {
        $counts = $query->selectRaw('kategori_id, count(*) as total')
            ->groupBy('kategori_id')->pluck('total', 'kategori_id');
        $categories = KategoriBullying::orderBy('nama')->get();

        return [
            'labels' => $categories->pluck('nama')->all(),
            'data' => $categories->map(fn ($k) => (int) ($counts[$k->id] ?? 0))->all(),
        ];
    }
}
