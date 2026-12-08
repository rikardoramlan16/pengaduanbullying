@extends('layouts.app')

@section('title', 'Laporan Bullying')
@section('page-title', 'Laporan Bullying')

@section('content')
    <x-page-header title="Laporan Bullying" subtitle="Rekapitulasi laporan dan penanganan sesuai kewenangan Anda.">
        <a href="{{ route('guru.laporan.export', request()->query()) }}" class="btn-primary">
            <i data-lucide="download" class="h-4 w-4"></i> Ekspor CSV
        </a>
    </x-page-header>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Total Laporan" :value="$total" icon="folder-open" tone="blue" hint="Sesuai filter aktif" />
        <x-stat-card label="Pengaduan Selesai" :value="$selesai" icon="check-circle-2" tone="emerald" hint="Sudah ditangani tuntas" />
        <x-stat-card label="Masih Aktif" :value="$aktif" icon="loader-circle" tone="sky" hint="Dalam proses penanganan" />
        <x-stat-card label="Laporan Darurat" :value="$darurat" icon="siren" tone="red" hint="Ditandai bahaya langsung" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="card xl:col-span-2">
            <div class="card-header">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Tren Pengaduan</h3>
                    <p class="text-xs text-slate-500">6 bulan terakhir berdasarkan filter</p>
                </div>
                <i data-lucide="chart-line" class="h-5 w-5 text-slate-400"></i>
            </div>
            <div class="card-body"><div class="h-56"><canvas id="guruReportTrend"></canvas></div></div>
        </div>
        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Komposisi Kategori</h3>
                    <p class="text-xs text-slate-500">Berdasarkan filter aktif</p>
                </div>
                <i data-lucide="chart-pie" class="h-5 w-5 text-slate-400"></i>
            </div>
            <div class="card-body"><div class="h-56"><canvas id="guruReportCategory"></canvas></div></div>
        </div>
    </div>

    <div class="card mt-6">
        <div class="card-header">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600"><i data-lucide="table-2" class="h-5 w-5"></i></span>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Rekap Laporan</h3>
                    <p class="text-xs text-slate-500">{{ $items->total() }} laporan ditemukan</p>
                </div>
            </div>
        </div>

        <div class="border-b border-slate-100 px-5 py-4">
            <form method="GET" action="{{ route('guru.laporan.index') }}" class="grid gap-2.5 sm:grid-cols-2 xl:grid-cols-12">
                <div class="relative xl:col-span-3">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400"><i data-lucide="search" class="h-4 w-4"></i></span>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari laporan..." class="input pl-10">
                </div>
                <select name="kategori" class="input xl:col-span-2">
                    <option value="">Semua kategori</option>
                    @foreach ($kategori as $item)
                        <option value="{{ $item->id }}" @selected(request('kategori') == $item->id)>{{ $item->nama }}</option>
                    @endforeach
                </select>
                <select name="status" class="input xl:col-span-2">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Pengaduan::statusOptions() as $key => $label)
                        <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <input type="date" name="dari" value="{{ request('dari') }}" class="input xl:col-span-2" title="Dari tanggal">
                <input type="date" name="sampai" value="{{ request('sampai') }}" class="input xl:col-span-2" title="Sampai tanggal">
                <div class="flex gap-2 xl:col-span-1">
                    <button type="submit" class="btn-primary flex-1" title="Terapkan filter"><i data-lucide="filter" class="h-4 w-4"></i></button>
                </div>
            </form>
            @if (request()->hasAny(['q', 'kategori', 'status', 'dari', 'sampai']))
                <a href="{{ route('guru.laporan.index') }}" class="mt-2 inline-flex items-center gap-1 text-[11px] font-semibold text-slate-500 hover:text-brand-600"><i data-lucide="rotate-ccw" class="h-3 w-3"></i> Reset filter</a>
            @endif
        </div>

        <div class="table-wrap">
            @if ($items->isNotEmpty())
                <table class="table-base">
                    <thead>
                        <tr>
                            <th>Nomor</th>
                            <th>Pelapor</th>
                            <th>Kategori</th>
                            <th>Kejadian</th>
                            <th>Status</th>
                            <th>Guru BK</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>
                                    <a href="{{ route('guru.pengaduan.show', $item) }}" class="font-bold text-brand-600 hover:underline">{{ $item->nomor_pengaduan }}</a>
                                    <p class="mt-0.5 text-[10px] text-slate-400">{{ $item->created_at->format('d/m/Y') }}</p>
                                </td>
                                <td>
                                    <span class="text-xs font-medium text-slate-700">{{ $item->pelaporLabel(auth()->user()) }}</span>
                                    @if ($item->is_anonymous)
                                        <span class="badge ml-1 bg-slate-100 text-slate-500 ring-slate-200">Anonim</span>
                                    @endif
                                </td>
                                <td><span class="badge {{ $item->kategori?->badgeClass() ?? 'bg-slate-50 text-slate-600 ring-slate-200' }}">{{ $item->kategori?->nama ?? '-' }}</span></td>
                                <td class="whitespace-nowrap text-xs">{{ $item->tanggal_kejadian?->format('d/m/Y') }}</td>
                                <td><x-status-badge :status="$item->status" /></td>
                                <td class="text-xs">{{ $item->assignedGuru?->name ?? '-' }}</td>
                                <td class="text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('guru.pengaduan.laporan', $item) }}" target="_blank" class="btn-icon h-8 w-8" title="Cetak laporan penanganan"><i data-lucide="printer" class="h-3.5 w-3.5"></i></a>
                                        <a href="{{ route('guru.pengaduan.show', $item) }}" class="btn-secondary btn-sm">Detail</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <x-empty-state icon="file-search" title="Belum ada data laporan" description="Tidak ada laporan yang sesuai dengan filter yang dipilih." />
            @endif
        </div>

        @if ($items->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">{{ $items->links() }}</div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Chart === 'undefined') return;
            Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
            Chart.defaults.color = '#94a3b8';

            const trend = document.getElementById('guruReportTrend');
            if (trend) {
                new Chart(trend, {
                    type: 'bar',
                    data: {
                        labels: @json($chart['labels']),
                        datasets: [{ data: @json($chart['data']), backgroundColor: 'rgba(37, 99, 235, .85)', borderRadius: 8, maxBarThickness: 34 }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f1f5f9' }, border: { display: false } },
                            x: { grid: { display: false }, border: { display: false } }
                        }
                    }
                });
            }

            const category = document.getElementById('guruReportCategory');
            if (category) {
                new Chart(category, {
                    type: 'doughnut',
                    data: {
                        labels: @json($kategoriChart['labels']),
                        datasets: [{ data: @json($kategoriChart['data']), backgroundColor: ['#3b82f6', '#8b5cf6', '#f59e0b', '#10b981', '#ef4444', '#06b6d4'], borderWidth: 0 }]
                    },
                    options: { responsive: true, maintainAspectRatio: false, cutout: '68%', plugins: { legend: { position: 'bottom', labels: { boxWidth: 8, boxHeight: 8, font: { size: 9 }, padding: 8 } } } }
                });
            }
        });
    </script>
@endpush
