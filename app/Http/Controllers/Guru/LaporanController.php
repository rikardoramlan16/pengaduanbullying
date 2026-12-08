<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\KategoriBullying;
use App\Models\Pengaduan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->filteredQuery($request);

        $items = (clone $query)->with(['kategori', 'user', 'assignedGuru'])->latest()->paginate(10)->withQueryString();
        $summary = $this->summary(clone $query);
        $chart = $this->monthlySeries(clone $query);
        $kategoriChart = $this->categorySeries(clone $query);
        $kategori = KategoriBullying::orderBy('nama')->get();

        return view('guru.laporan.index', array_merge($summary, [
            'items' => $items,
            'chart' => $chart,
            'kategoriChart' => $kategoriChart,
            'kategori' => $kategori,
        ]));
    }

    public function export(Request $request)
    {
        $items = $this->filteredQuery($request)
            ->with(['kategori', 'user', 'assignedGuru'])
            ->latest()
            ->get();

        $filename = 'laporan-bullying-'.now()->format('Ymd-His').'.csv';
        $viewer = $request->user();

        return response()->streamDownload(function () use ($items, $viewer) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'Nomor Pengaduan',
                'Tanggal Lapor',
                'Pelapor',
                'Anonim',
                'Kategori',
                'Tanggal Kejadian',
                'Lokasi',
                'Status',
                'Ditangani Oleh',
                'Darurat',
            ]);

            foreach ($items as $item) {
                fputcsv($handle, [
                    $item->nomor_pengaduan,
                    $item->created_at->format('d/m/Y H:i'),
                    $item->pelaporLabel($viewer),
                    $item->is_anonymous ? 'Ya' : 'Tidak',
                    $item->kategori?->nama ?? '-',
                    $item->tanggal_kejadian?->format('d/m/Y'),
                    $item->lokasi,
                    $item->statusLabel(),
                    $item->assignedGuru?->name ?? '-',
                    $item->is_urgent ? 'Ya' : 'Tidak',
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filteredQuery(Request $request): Builder
    {
        $query = Pengaduan::visibleTo($request->user());

        if ($request->filled('q')) {
            $query->search($request->q);
        }

        if ($request->filled('kategori') && is_numeric($request->kategori)) {
            $query->where('kategori_id', $request->kategori);
        }

        if ($request->filled('status') && array_key_exists($request->status, Pengaduan::statusOptions())) {
            $query->where('status', $request->status);
        }

        if ($request->filled('dari')) {
            $query->whereDate('created_at', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('created_at', '<=', $request->sampai);
        }

        return $query;
    }

    private function summary(Builder $query): array
    {
        $darurat = (clone $query)->where('is_urgent', true)->count();

        $statusCounts = $query->selectRaw('status, count(*) as total')
            ->groupBy('status')->pluck('total', 'status');

        return [
            'total' => $statusCounts->sum(),
            'selesai' => (int) ($statusCounts[Pengaduan::STATUS_SELESAI] ?? 0),
            'aktif' => (int) $statusCounts->sum() - (int) ($statusCounts[Pengaduan::STATUS_SELESAI] ?? 0),
            'darurat' => $darurat,
            'statusCounts' => $statusCounts,
        ];
    }

    private function monthlySeries(Builder $query): array
    {
        $start = now()->startOfMonth()->subMonths(5);
        $rows = $query->where('created_at', '>=', $start)
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as bulan, count(*) as total")
            ->groupBy('bulan')->pluck('total', 'bulan');

        $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $labels = [];
        $data = [];

        for ($i = 5; $i >= 0; $i--) {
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
