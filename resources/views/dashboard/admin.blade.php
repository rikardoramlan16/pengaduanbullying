@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@php
    $hour = now()->hour;
    $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
    $statusLabels = \App\Models\Pengaduan::statusOptions();
    $totalStatus = array_sum($statusCounts);
@endphp

@section('content')
    <div class="relative mb-6 overflow-hidden rounded-3xl bg-gradient-to-r from-brand-900 via-brand-700 to-blue-500 p-6 text-white shadow-xl shadow-brand-900/20 sm:p-8">
        <div class="absolute inset-0 bg-grid opacity-30"></div>
        <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-sky-300/20 blur-3xl"></div>
        <div class="absolute -bottom-24 left-1/2 h-56 w-56 rounded-full bg-white/10 blur-2xl"></div>

        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-2xl">
                <div class="flex items-center gap-2 text-xs font-medium text-blue-100">
                    <i data-lucide="settings-2" class="h-4 w-4"></i>
                    Pusat Kendali Administrator
                </div>
                <h2 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $greeting }}, {{ explode(' ', auth()->user()->name)[0] }}!</h2>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-blue-100/90">
                    Pantau seluruh aktivitas pengaduan, kelola pengguna, dan pastikan setiap laporan bullying ditangani tepat waktu.
                </p>
                <div class="mt-5 flex flex-wrap gap-2.5">
                    <a href="{{ route('admin.pengaduan.index') }}" class="btn bg-white text-brand-700 hover:bg-blue-50">
                        <i data-lucide="folder-search" class="h-4 w-4"></i> Kelola Pengaduan
                    </a>
                    <a href="{{ route('admin.laporan.index') }}" class="btn bg-white/10 text-white ring-1 ring-white/25 hover:bg-white/20">
                        <i data-lucide="chart-column" class="h-4 w-4"></i> Laporan Statistik
                    </a>
                </div>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div class="rounded-2xl bg-white/10 p-3.5 text-center ring-1 ring-white/15 backdrop-blur">
                    <p class="text-xl font-extrabold">{{ $totalSiswa }}</p>
                    <p class="text-[10px] font-medium text-blue-100">Siswa</p>
                </div>
                <div class="rounded-2xl bg-white/10 p-3.5 text-center ring-1 ring-white/15 backdrop-blur">
                    <p class="text-xl font-extrabold">{{ $totalGuru }}</p>
                    <p class="text-[10px] font-medium text-blue-100">Guru BK</p>
                </div>
                <div class="rounded-2xl bg-white/10 p-3.5 text-center ring-1 ring-white/15 backdrop-blur">
                    <p class="text-xl font-extrabold">{{ $totalKategori }}</p>
                    <p class="text-[10px] font-medium text-blue-100">Kategori</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
        <x-stat-card label="Total Siswa" :value="$totalSiswa" icon="graduation-cap" tone="violet" hint="Akun siswa aktif" :href="route('admin.siswa.index')" />
        <x-stat-card label="Total Guru BK" :value="$totalGuru" icon="user-check" tone="sky" hint="Akun Guru BK aktif" :href="route('admin.guru.index')" />
        <x-stat-card label="Total Pengaduan" :value="$totalPengaduan" icon="folder-open" tone="blue" hint="Seluruh laporan masuk" :href="route('admin.pengaduan.index')" />
        <x-stat-card label="Belum Ditangani" :value="$belumDitangani" icon="clock" tone="amber" hint="Menunggu & ditinjau" :href="route('admin.pengaduan.index', ['status' => 'menunggu'])" />
        <x-stat-card label="Pengaduan Selesai" :value="$selesai" icon="check-circle-2" tone="emerald" hint="Penanganan tuntas" :href="route('admin.pengaduan.index', ['status' => 'selesai'])" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="card xl:col-span-2">
            <div class="card-header">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Grafik Statistik Pengaduan</h3>
                    <p class="text-xs text-slate-500">Jumlah pengaduan 6 bulan terakhir</p>
                </div>
                <span class="badge bg-brand-50 text-brand-700 ring-brand-600/20"><i data-lucide="trending-up" class="h-3 w-3"></i> 6 Bulan</span>
            </div>
            <div class="card-body"><div class="h-64"><canvas id="adminTrendChart"></canvas></div></div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Kategori Bullying</h3>
                    <p class="text-xs text-slate-500">Distribusi seluruh laporan</p>
                </div>
                <i data-lucide="chart-pie" class="h-5 w-5 text-slate-400"></i>
            </div>
            <div class="card-body">
                <div class="relative mx-auto h-44 w-44">
                    <canvas id="adminCategoryChart"></canvas>
                    <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-2xl font-extrabold text-slate-900">{{ $totalPengaduan }}</span>
                        <span class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Total</span>
                    </div>
                </div>
                <div class="mt-4 space-y-2">
                    @foreach ($kategoriChart['labels'] as $index => $label)
                        <div class="flex items-center justify-between text-xs">
                            <span class="flex items-center gap-2 text-slate-500">
                                <span class="h-2 w-2 rounded-full" style="background-color: {{ ['#3b82f6','#8b5cf6','#f59e0b','#10b981','#ef4444','#06b6d4'][$index % 6] }}"></span>
                                {{ $label }}
                            </span>
                            <span class="font-bold text-slate-700">{{ $kategoriChart['data'][$index] ?? 0 }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="card xl:col-span-2">
            <div class="card-header">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Pengaduan Terbaru</h3>
                    <p class="text-xs text-slate-500">Aktivitas laporan terakhir di sekolah</p>
                </div>
                <a href="{{ route('admin.pengaduan.index') }}" class="text-xs font-semibold text-brand-600 hover:underline">Lihat semua</a>
            </div>
            <div class="table-wrap">
                @if ($recent->isNotEmpty())
                    <table class="table-base">
                        <thead>
                            <tr>
                                <th>Nomor</th>
                                <th>Pelapor</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recent as $item)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.pengaduan.show', $item) }}" class="font-bold text-brand-600 hover:underline">{{ $item->nomor_pengaduan }}</a>
                                        <p class="mt-0.5 text-[10px] text-slate-400">{{ $item->created_at->format('d/m/Y H:i') }}</p>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-1.5">
                                            <span class="text-xs font-medium text-slate-700">{{ $item->pelaporLabel(auth()->user()) }}</span>
                                            @if ($item->is_anonymous)
                                                <span class="badge bg-slate-100 text-slate-600 ring-slate-200"><i data-lucide="venetian-mask" class="h-2.5 w-2.5"></i> Anonim</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td><span class="badge {{ $item->kategori?->badgeClass() ?? 'bg-slate-50 text-slate-600 ring-slate-200' }}">{{ $item->kategori?->nama ?? '-' }}</span></td>
                                    <td><x-status-badge :status="$item->status" /></td>
                                    <td class="text-right">
                                        <a href="{{ route('admin.pengaduan.show', $item) }}" class="btn-icon ml-auto"><i data-lucide="eye" class="h-4 w-4"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <x-empty-state icon="folder-search" title="Belum ada pengaduan" description="Data pengaduan akan tampil di sini." />
                @endif
            </div>
        </div>

        <div class="space-y-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-bold text-slate-900">Status Pengaduan</h3>
                    <a href="{{ route('admin.laporan.index') }}" class="text-xs font-semibold text-brand-600 hover:underline">Detail</a>
                </div>
                <div class="space-y-3 p-5">
                    @foreach ($statusLabels as $key => $label)
                        @php
                            $count = $statusCounts[$key] ?? 0;
                            $percent = $totalStatus > 0 ? round(($count / $totalStatus) * 100) : 0;
                            $bar = $key === 'menunggu' ? 'bg-amber-400' : ($key === 'ditinjau' ? 'bg-sky-400' : ($key === 'diproses' ? 'bg-blue-500' : ($key === 'perlu_tindak_lanjut' ? 'bg-orange-400' : 'bg-emerald-500')));
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-medium text-slate-600">{{ $label }}</span>
                                <span class="font-bold text-slate-800">{{ $count }}</span>
                            </div>
                            <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full {{ $bar }}" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card overflow-hidden">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <h3 class="text-sm font-bold text-slate-900">Laporan Darurat</h3>
                    <span class="badge bg-red-50 text-red-700 ring-red-600/20">{{ $layoutUrgent ?? 0 }}</span>
                </div>
                @forelse ($urgent as $item)
                    <a href="{{ route('admin.pengaduan.show', $item) }}" class="flex items-start gap-3 border-b border-slate-50 px-5 py-3 transition last:border-0 hover:bg-red-50/50">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-red-50 text-red-600"><i data-lucide="siren" class="h-4 w-4"></i></span>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-700">{{ $item->nomor_pengaduan }}</p>
                            <p class="mt-0.5 truncate text-[11px] text-slate-500">{{ $item->kategori?->nama }} • {{ $item->lokasi }}</p>
                            <p class="mt-0.5 text-[10px] text-slate-400">{{ $item->created_at->diffForHumans() }}</p>
                        </div>
                    </a>
                @empty
                    <div class="flex flex-col items-center px-5 py-8 text-center">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><i data-lucide="shield-check" class="h-5 w-5"></i></span>
                        <p class="mt-2 text-xs font-semibold text-slate-600">Tidak ada laporan darurat</p>
                        <p class="text-[11px] text-slate-400">Semua laporan dalam kondisi terkendali.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Chart === 'undefined') return;
            Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
            Chart.defaults.color = '#94a3b8';

            const trend = document.getElementById('adminTrendChart');
            if (trend) {
                new Chart(trend, {
                    type: 'line',
                    data: {
                        labels: @json($chart['labels']),
                        datasets: [{
                            label: 'Pengaduan',
                            data: @json($chart['data']),
                            borderColor: '#2563eb',
                            backgroundColor: 'rgba(37, 99, 235, 0.10)',
                            fill: true,
                            tension: 0.4,
                            borderWidth: 2.5,
                            pointBackgroundColor: '#fff',
                            pointBorderColor: '#2563eb',
                            pointBorderWidth: 2,
                            pointRadius: 4,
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

            const category = document.getElementById('adminCategoryChart');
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
                        cutout: '74%',
                        plugins: { legend: { display: false } }
                    }
                });
            }
        });
    </script>
@endpush
