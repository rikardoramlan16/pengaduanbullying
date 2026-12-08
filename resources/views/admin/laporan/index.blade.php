@extends('layouts.app')

@section('title', 'Laporan Statistik')
@section('page-title', 'Laporan Statistik')

@php
    $persenSelesai = $total > 0 ? round(($selesai / $total) * 100) : 0;
    $maxKategori = $kategoriBreakdown->max('total') ?: 1;
    $maxLokasi = $lokasi->max('total') ?: 1;
@endphp

@section('content')
    <x-page-header title="Laporan Statistik" subtitle="Analisis menyeluruh pengaduan bullying, penanganan, dan kinerja Guru BK.">
        <a href="{{ route('admin.laporan.export', request()->query()) }}" class="btn-primary">
            <i data-lucide="download" class="h-4 w-4"></i> Ekspor CSV
        </a>
    </x-page-header>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        <x-stat-card label="Total Laporan" :value="$total" icon="folder-open" tone="blue" hint="Sesuai filter aktif" />
        <x-stat-card label="Selesai" :value="$selesai" icon="check-circle-2" tone="emerald" :hint="$persenSelesai.'% dari total laporan'" />
        <x-stat-card label="Masih Aktif" :value="$aktif" icon="loader-circle" tone="sky" hint="Dalam proses penanganan" />
        <x-stat-card label="Laporan Darurat" :value="$darurat" icon="siren" tone="red" hint="Ditandai bahaya langsung" />
        <x-stat-card label="Laporan Anonim" :value="$anonim" icon="venetian-mask" tone="violet" hint="Identitas dilindungi" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="card xl:col-span-2">
            <div class="card-header">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Tren Pengaduan</h3>
                    <p class="text-xs text-slate-500">12 bulan terakhir berdasarkan filter</p>
                </div>
                <span class="badge bg-brand-50 text-brand-700 ring-brand-600/20"><i data-lucide="trending-up" class="h-3 w-3"></i> Bulanan</span>
            </div>
            <div class="card-body"><div class="h-64"><canvas id="adminReportTrend"></canvas></div></div>
        </div>
        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Komposisi Kategori</h3>
                    <p class="text-xs text-slate-500">Distribusi jenis bullying</p>
                </div>
                <i data-lucide="chart-pie" class="h-5 w-5 text-slate-400"></i>
            </div>
            <div class="card-body">
                <div class="relative mx-auto h-44 w-44">
                    <canvas id="adminReportCategory"></canvas>
                    <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-2xl font-extrabold text-slate-900">{{ $total }}</span>
                        <span class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Laporan</span>
                    </div>
                </div>
                <div class="mt-4 grid grid-cols-2 gap-x-3 gap-y-1.5">
                    @foreach ($kategoriChart['labels'] as $index => $label)
                        <div class="flex items-center justify-between gap-1 text-[10px]">
                            <span class="flex min-w-0 items-center gap-1.5 text-slate-500">
                                <span class="h-1.5 w-1.5 shrink-0 rounded-full" style="background-color: {{ ['#3b82f6','#8b5cf6','#f59e0b','#10b981','#ef4444','#06b6d4'][$index % 6] }}"></span>
                                <span class="truncate">{{ $label }}</span>
                            </span>
                            <span class="font-bold text-slate-700">{{ $kategoriChart['data'][$index] ?? 0 }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Kategori Terbanyak</h3>
                    <p class="text-xs text-slate-500">Jenis bullying paling sering dilaporkan</p>
                </div>
                <i data-lucide="tags" class="h-5 w-5 text-slate-400"></i>
            </div>
            <div class="card-body space-y-3">
                @forelse ($kategoriBreakdown as $row)
                    <div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-medium text-slate-600">{{ $row['nama'] }}</span>
                            <span class="font-bold text-slate-800">{{ $row['total'] }}</span>
                        </div>
                        <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-brand-500" style="width: {{ max(4, round(($row['total'] / $maxKategori) * 100)) }}%"></div>
                        </div>
                    </div>
                @empty
                    <x-empty-state icon="tags" title="Belum ada data kategori" />
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Lokasi Rawan</h3>
                    <p class="text-xs text-slate-500">Lokasi kejadian terbanyak</p>
                </div>
                <i data-lucide="map-pin" class="h-5 w-5 text-slate-400"></i>
            </div>
            <div class="card-body space-y-3">
                @forelse ($lokasi as $row)
                    <div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="max-w-[180px] truncate font-medium text-slate-600" title="{{ $row->lokasi }}">{{ $row->lokasi ?: 'Tidak disebutkan' }}</span>
                            <span class="font-bold text-slate-800">{{ $row->total }}</span>
                        </div>
                        <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-violet-500" style="width: {{ max(4, round(($row->total / $maxLokasi) * 100)) }}%"></div>
                        </div>
                    </div>
                @empty
                    <x-empty-state icon="map-pin" title="Belum ada data lokasi" />
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Status Pengaduan</h3>
                    <p class="text-xs text-slate-500">Ringkasan progres penanganan</p>
                </div>
                <i data-lucide="activity" class="h-5 w-5 text-slate-400"></i>
            </div>
            <div class="card-body space-y-3">
                @foreach (\App\Models\Pengaduan::statusOptions() as $key => $label)
                    @php
                        $count = (int) ($statusCounts[$key] ?? 0);
                        $percent = $total > 0 ? round(($count / $total) * 100) : 0;
                        $bar = $key === 'menunggu' ? 'bg-amber-400' : ($key === 'ditinjau' ? 'bg-sky-400' : ($key === 'diproses' ? 'bg-blue-500' : ($key === 'perlu_tindak_lanjut' ? 'bg-orange-400' : 'bg-emerald-500')));
                    @endphp
                    <div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-medium text-slate-600">{{ $label }}</span>
                            <span class="font-bold text-slate-800">{{ $count }} <span class="text-[10px] font-medium text-slate-400">({{ $percent }}%)</span></span>
                        </div>
                        <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full {{ $bar }}" style="width: {{ $percent }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card mt-6">
        <div class="card-header">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-600"><i data-lucide="user-check" class="h-5 w-5"></i></span>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Kinerja Guru BK</h3>
                    <p class="text-xs text-slate-500">Jumlah laporan yang ditangani dan diselesaikan.</p>
                </div>
            </div>
            <span class="badge bg-slate-100 text-slate-600 ring-slate-200">{{ $guruPerformance->count() }} Guru BK</span>
        </div>
        <div class="table-wrap">
            @if ($guruPerformance->isNotEmpty())
                <table class="table-base">
                    <thead>
                        <tr>
                            <th>Guru BK</th>
                            <th>Total Ditangani</th>
                            <th>Selesai</th>
                            <th>Rasio Penyelesaian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($guruPerformance as $guru)
                            @php
                                $rasio = $guru->total_ditangani > 0 ? round(($guru->total_selesai / $guru->total_ditangani) * 100) : 0;
                            @endphp
                            <tr>
                                <td>
                                    <div class="flex items-center gap-2.5">
                                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-sky-600 to-brand-400 text-[9px] font-bold text-white">{{ $guru->initials() }}</span>
                                        <div>
                                            <p class="text-xs font-bold text-slate-800">{{ $guru->name }}</p>
                                            <p class="text-[10px] text-slate-400">{{ $guru->guruBk?->jabatan ?? 'Guru BK' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge bg-brand-50 text-brand-700 ring-brand-600/20">{{ $guru->total_ditangani }} laporan</span></td>
                                <td><span class="badge bg-emerald-50 text-emerald-700 ring-emerald-600/20">{{ $guru->total_selesai }} selesai</span></td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <div class="h-1.5 w-24 overflow-hidden rounded-full bg-slate-100">
                                            <div class="h-full rounded-full bg-emerald-500" style="width: {{ $rasio }}%"></div>
                                        </div>
                                        <span class="text-[10px] font-bold text-slate-600">{{ $rasio }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <x-empty-state icon="user-check" title="Belum ada Guru BK" description="Data kinerja akan tampil setelah ada akun Guru BK." />
            @endif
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
            <form method="GET" action="{{ route('admin.laporan.index') }}" class="grid gap-2.5 sm:grid-cols-2 xl:grid-cols-12">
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
                <a href="{{ route('admin.laporan.index') }}" class="mt-2 inline-flex items-center gap-1 text-[11px] font-semibold text-slate-500 hover:text-brand-600"><i data-lucide="rotate-ccw" class="h-3 w-3"></i> Reset filter</a>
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
                            <tr class="{{ $item->is_urgent ? 'bg-red-50/40' : '' }}">
                                <td>
                                    <a href="{{ route('admin.pengaduan.show', $item) }}" class="font-bold text-brand-600 hover:underline">{{ $item->nomor_pengaduan }}</a>
                                    <p class="mt-0.5 text-[10px] text-slate-400">{{ $item->created_at->format('d/m/Y') }}</p>
                                </td>
                                <td>
                                    <span class="text-xs font-medium text-slate-700">{{ $item->pelaporLabel(auth()->user()) }}</span>
                                    @if ($item->is_anonymous)
                                        <span class="badge ml-1 bg-slate-100 text-slate-500 ring-slate-200">Anonim</span>
                                    @endif
                                    @if ($item->is_urgent)
                                        <span class="badge ml-1 bg-red-50 text-red-600 ring-red-200">Darurat</span>
                                    @endif
                                </td>
                                <td><span class="badge {{ $item->kategori?->badgeClass() ?? 'bg-slate-50 text-slate-600 ring-slate-200' }}">{{ $item->kategori?->nama ?? '-' }}</span></td>
                                <td class="whitespace-nowrap text-xs">{{ $item->tanggal_kejadian?->format('d/m/Y') }}</td>
                                <td><x-status-badge :status="$item->status" /></td>
                                <td class="text-xs">{{ $item->assignedGuru?->name ?? '-' }}</td>
                                <td class="text-right">
                                    <a href="{{ route('admin.pengaduan.show', $item) }}" class="btn-secondary btn-sm">
                                        <i data-lucide="eye" class="h-3.5 w-3.5"></i> Detail
                                    </a>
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

            const trend = document.getElementById('adminReportTrend');
            if (trend) {
                new Chart(trend, {
                    type: 'bar',
                    data: {
                        labels: @json($chart['labels']),
                        datasets: [{
                            label: 'Pengaduan',
                            data: @json($chart['data']),
                            backgroundColor: 'rgba(37, 99, 235, .85)',
                            borderRadius: 8,
                            maxBarThickness: 30,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f1f5f9' }, border: { display: false } },
                            x: { grid: { display: false }, border: { display: false } }
                        }
                    }
                });
            }

            const category = document.getElementById('adminReportCategory');
            if (category) {
                new Chart(category, {
                    type: 'doughnut',
                    data: {
                        labels: @json($kategoriChart['labels']),
                        datasets: [{
                            data: @json($kategoriChart['data']),
                            backgroundColor: ['#3b82f6', '#8b5cf6', '#f59e0b', '#10b981', '#ef4444', '#06b6d4'],
                            borderWidth: 0,
                            hoverOffset: 6,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '72%',
                        plugins: { legend: { display: false } }
                    }
                });
            }
        });
    </script>
@endpush
