<?php

namespace App\Http\Controllers;

use App\Models\KategoriBullying;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        return match ($request->user()->role) {
            User::ROLE_ADMIN => $this->admin($request),
            User::ROLE_GURU_BK => $this->guruBk($request),
            default => $this->siswa($request),
        };
    }

    private function siswa(Request $request)
    {
        $user = $request->user();
        $base = Pengaduan::where('user_id', $user->id);

        $statusCounts = $this->statusCounts(clone $base);
        $aktif = (clone $base)->where('status', '!=', Pengaduan::STATUS_SELESAI)->count();

        $recent = (clone $base)
            ->with(['kategori', 'assignedGuru'])
            ->latest()
            ->take(5)
            ->get();

        $chart = $this->monthlySeries(clone $base);

        $notifications = $user->notifikasi()->take(5)->get();

        return view('dashboard.siswa', [
            'total' => (clone $base)->count(),
            'statusCounts' => $statusCounts,
            'aktif' => $aktif,
            'recent' => $recent,
            'chart' => $chart,
            'notifications' => $notifications,
        ]);
    }

    private function guruBk(Request $request)
    {
        $user = $request->user();
        $base = Pengaduan::visibleTo($user);

        $statusCounts = $this->statusCounts(clone $base);
        $total = (clone $base)->count();

        $ditangani = ($statusCounts[Pengaduan::STATUS_DITINJAU] ?? 0)
            + ($statusCounts[Pengaduan::STATUS_DIPROSES] ?? 0)
            + ($statusCounts[Pengaduan::STATUS_PERLU_TINDAK_LANJUT] ?? 0);

        $recent = (clone $base)
            ->with(['kategori', 'user', 'assignedGuru'])
            ->latest()
            ->take(6)
            ->get();

        $urgent = (clone $base)
            ->urgent()
            ->with(['kategori', 'user'])
            ->latest()
            ->take(4)
            ->get();

        $chart = $this->monthlySeries(clone $base);
        $kategoriChart = $this->categorySeries(clone $base);

        return view('dashboard.guru', [
            'total' => $total,
            'statusCounts' => $statusCounts,
            'ditangani' => $ditangani,
            'unassigned' => (clone $base)->whereNull('assigned_guru_id')->count(),
            'recent' => $recent,
            'urgent' => $urgent,
            'chart' => $chart,
            'kategoriChart' => $kategoriChart,
            'notifications' => $user->notifikasi()->take(5)->get(),
        ]);
    }

    private function admin(Request $request)
    {
        $base = Pengaduan::query();
        $statusCounts = $this->statusCounts(clone $base);

        $recent = (clone $base)
            ->with(['kategori', 'user', 'assignedGuru'])
            ->latest()
            ->take(6)
            ->get();

        $urgent = (clone $base)->urgent()->with(['kategori', 'user'])->latest()->take(4)->get();

        $chart = $this->monthlySeries(clone $base);
        $kategoriChart = $this->categorySeries(clone $base);

        return view('dashboard.admin', [
            'totalSiswa' => User::where('role', User::ROLE_SISWA)->where('is_active', true)->count(),
            'totalGuru' => User::where('role', User::ROLE_GURU_BK)->where('is_active', true)->count(),
            'totalPengaduan' => (clone $base)->count(),
            'belumDitangani' => ($statusCounts[Pengaduan::STATUS_MENUNGGU] ?? 0)
                + ($statusCounts[Pengaduan::STATUS_DITINJAU] ?? 0),
            'selesai' => $statusCounts[Pengaduan::STATUS_SELESAI] ?? 0,
            'statusCounts' => $statusCounts,
            'recent' => $recent,
            'urgent' => $urgent,
            'chart' => $chart,
            'kategoriChart' => $kategoriChart,
            'totalKategori' => KategoriBullying::count(),
            'notifications' => $request->user()->notifikasi()->take(5)->get(),
        ]);
    }

    private function statusCounts(Builder $query): array
    {
        $counts = $query->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->map(fn ($total) => (int) $total)
            ->all();

        $result = [];
        foreach (array_keys(Pengaduan::statusOptions()) as $status) {
            $result[$status] = $counts[$status] ?? 0;
        }

        return $result;
    }

    private function monthlySeries(Builder $query): array
    {
        $start = now()->startOfMonth()->subMonths(5);
        $rows = $query->where('created_at', '>=', $start)
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as bulan, count(*) as total")
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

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
            ->groupBy('kategori_id')
            ->pluck('total', 'kategori_id');

        $categories = KategoriBullying::orderBy('nama')->get();

        return [
            'labels' => $categories->pluck('nama')->all(),
            'data' => $categories->map(fn ($k) => (int) ($counts[$k->id] ?? 0))->all(),
        ];
    }
}
