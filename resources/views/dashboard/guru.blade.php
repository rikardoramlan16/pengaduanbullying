@extends('layouts.app')

@section('title', 'Dashboard Guru BK')
@section('page-title', 'Dashboard Guru BK')

@php
    $hour = now()->hour;
    $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
    $statusLabels = \App\Models\Pengaduan::statusOptions();
    $totalKategori = array_sum($kategoriChart['data']);
@endphp

@section('content')
    <div class="relative mb-6 overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-brand-900 to-brand-700 p-6 text-white shadow-xl shadow-slate-900/15 sm:p-8">
        <div class="absolute inset-0 bg-grid opacity-30"></div>
        <div class="absolute -right-20 -top-24 h-72 w-72 rounded-full bg-brand-400/20 blur-3xl"></div>
        <div class="absolute -bottom-28 left-1/3 h-64 w-64 rounded-full bg-sky-300/10 blur-3xl"></div>

        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-2xl">
                <div class="flex items-center gap-2 text-xs font-medium text-blue-100">
                    <i data-lucide="shield-check" class="h-4 w-4"></i>
                    Ruang kerja Guru Bimbingan Konseling
                </div>
                <h2 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $greeting }}, {{ explode(' ', auth()->user()->name)[0] }}!</h2>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-blue-100/90">
                    Ada <span class="font-bold text-white">{{ $statusCounts[\App\Models\Pengaduan::STATUS_MENUNGGU] ?? 0 }} pengaduan baru</span> dan
                    <span class="font-bold text-white">{{ $unassigned }} laporan belum ditugaskan</span>. Mari berikan respon terbaik untuk siswa.
                </p>
                <div class="mt-5 flex flex-wrap gap-2.5">
                    <a href="{{ route('guru.pengaduan.masuk') }}" class="btn bg-white text-brand-700 hover:bg-blue-50">
                        <i data-lucide="inbox" class="h-4 w-4"></i> Lihat Pengaduan Masuk
                    </a>
                    <a href="{{ route('guru.laporan.index') }}" class="btn bg-white/10 text-white ring-1 ring-white/25 hover:bg-white/20">
                        <i data-lucide="file-text" class="h-4 w-4"></i> Laporan Bullying
                    </a>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3 sm:max-w-xs">
                <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15 backdrop-blur">
                    <p class="text-[10px] font-semibold uppercase tracking-wide text-blue-100">Belum Ditugaskan</p>
                    <p class="mt-1 text-2xl font-extrabold">{{ $unassigned }}</p>
                </div>
                <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15 backdrop-blur">
                    <p class="text-[10px] font-semibold uppercase tracking-wide text-blue-100">Laporan Darurat</p>
                    <p class="mt-1 text-2xl font-extrabold text-rose-300">{{ $layoutUrgent ?? $urgent->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Total Pengaduan" :value="$total" icon="folder-open" tone="blue" hint="Sesuai kewenangan Anda" :href="route('guru.pengaduan.masuk')" />
        <x-stat-card label="Pengaduan Baru" :value="$statusCounts[\App\Models\Pengaduan::STATUS_MENUNGGU] ?? 0" icon="inbox" tone="amber" hint="Menunggu pemeriksaan" :href="route('guru.pengaduan.pemeriksaan')" />
        <x-stat-card label="Sedang Ditangani" :value="$ditangani" icon="clipboard-list" tone="sky" hint="Ditinjau, diproses & tindak lanjut" :href="route('guru.pengaduan.penanganan')" />
        <x-stat-card label="Selesai" :value="$statusCounts[\App\Models\Pengaduan::STATUS_SELESAI] ?? 0" icon="check-circle-2" tone="emerald" hint="Penanganan tuntas" :href="route('guru.pengaduan.riwayat')" />
    </div>

    @if ($urgent->isNotEmpty())
        <div class="mt-6 overflow-hidden rounded-2xl border border-red-200 bg-gradient-to-r from-red-50 to-rose-50">
            <div class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-3">
                    <span class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-100 text-red-600">
                        <span class="absolute inset-0 animate-ping rounded-xl bg-red-200/60"></span>
                        <i data-lucide="siren" class="relative h-5 w-5"></i>
                    </span>
                    <div>
                        <p class="text-sm font-bold text-red-800">Laporan Darurat Membutuhkan Penanganan Segera</p>
                        <p class="text-xs text-red-600">Pelapor menandai adanya bahaya langsung. Prioritaskan laporan berikut.</p>
                    </div>
                </div>
                <a href="{{ route('guru.pengaduan.masuk', ['urgent' => 1]) }}" class="btn-danger btn-sm shrink-0">Lihat semua</a>
            </div>
            <div class="border-t border-red-100 bg-white/60 px-4 py-2">
                @foreach ($urgent as $item)
                    <a href="{{ route('guru.pengaduan.show', $item) }}" class="flex items-center justify-between gap-3 border-b border-red-50 py-2 text-xs last:border-0 hover:text-red-700">
                        <span class="flex min-w-0 items-center gap-2">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-red-500"></span>
                            <span class="truncate font-bold">{{ $item->nomor_pengaduan }}</span>
                            <span class="hidden truncate text-slate-500 sm:inline">— {{ $item->kategori?->nama }}</span>
                        </span>
                        <span class="shrink-0 font-semibold text-slate-500">{{ $item->created_at->diffForHumans() }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="card xl:col-span-2">
            <div class="card-header">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Grafik Pengaduan</h3>
                    <p class="text-xs text-slate-500">Jumlah pengaduan yang Anda tangani per bulan</p>
                </div>
                <span class="badge bg-brand-50 text-brand-700 ring-brand-600/20"><i data-lucide="trending-up" class="h-3 w-3"></i> 6 Bulan</span>
            </div>
            <div class="card-body"><div class="h-64"><canvas id="guruTrendChart"></canvas></div></div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Kategori Bullying</h3>
                    <p class="text-xs text-slate-500">Distribusi laporan</p>
                </div>
                <i data-lucide="chart-pie" class="h-5 w-5 text-slate-400"></i>
            </div>
            <div class="card-body">
                <div class="relative mx-auto h-44 w-44">
                    <canvas id="guruCategoryChart"></canvas>
                    <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-2xl font-extrabold text-slate-900">{{ $totalKategori }}</span>
                        <span class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Laporan</span>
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
                    <h3 class="text-sm font-bold text-slate-900">Daftar Pengaduan Terbaru</h3>
                    <p class="text-xs text-slate-500">Laporan terbaru sesuai kewenangan Anda</p>
                </div>
                <a href="{{ route('guru.pengaduan.masuk') }}" class="text-xs font-semibold text-brand-600 hover:underline">Lihat semua</a>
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
                                        <a href="{{ route('guru.pengaduan.show', $item) }}" class="font-bold text-brand-600 hover:underline">{{ $item->nomor_pengaduan }}</a>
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
                                        <a href="{{ route('guru.pengaduan.show', $item) }}" class="btn-icon ml-auto"><i data-lucide="eye" class="h-4 w-4"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <x-empty-state icon="inbox" title="Belum ada pengaduan" description="Pengaduan yang masuk akan tampil di sini." />
                @endif
            </div>
        </div>

        <div class="space-y-6">
            <div class="card p-5">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900">Ringkasan Penugasan</h3>
                    <i data-lucide="users" class="h-5 w-5 text-slate-400"></i>
                </div>
                <div class="mt-4 space-y-3">
                    <a href="{{ route('guru.pengaduan.masuk', ['urgent' => 1]) }}" class="flex items-center justify-between rounded-xl bg-red-50 px-3.5 py-2.5 ring-1 ring-red-100 transition hover:bg-red-100">
                        <span class="flex items-center gap-2 text-xs font-semibold text-red-700"><i data-lucide="siren" class="h-4 w-4"></i> Darurat</span>
                        <span class="text-sm font-extrabold text-red-700">{{ $layoutUrgent ?? 0 }}</span>
                    </a>
                    <a href="{{ route('guru.pengaduan.masuk') }}" class="flex items-center justify-between rounded-xl bg-amber-50 px-3.5 py-2.5 ring-1 ring-amber-100 transition hover:bg-amber-100">
                        <span class="flex items-center gap-2 text-xs font-semibold text-amber-700"><i data-lucide="user-x" class="h-4 w-4"></i> Belum ditugaskan</span>
                        <span class="text-sm font-extrabold text-amber-700">{{ $unassigned }}</span>
                    </a>
                    <a href="{{ route('pesan.index') }}" class="flex items-center justify-between rounded-xl bg-blue-50 px-3.5 py-2.5 ring-1 ring-blue-100 transition hover:bg-blue-100">
                        <span class="flex items-center gap-2 text-xs font-semibold text-blue-700"><i data-lucide="message-circle" class="h-4 w-4"></i> Pesan belum dibaca</span>
                        <span class="text-sm font-extrabold text-blue-700">{{ $layoutUnreadMessages ?? 0 }}</span>
                    </a>
                </div>
            </div>

            <div class="card p-5">
                <div class="flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><i data-lucide="heart-handshake" class="h-5 w-5"></i></span>
                    <div>
                        <p class="text-sm font-bold text-slate-900">Tips Pendampingan</p>
                        <p class="text-[11px] text-slate-500">Untuk siswa yang melapor</p>
                    </div>
                </div>
                <p class="mt-3 text-xs leading-relaxed text-slate-500">Dengarkan tanpa menghakimi, jaga kerahasiaan identitas pelapor, dan dokumentasikan setiap tindakan penanganan agar prosesnya dapat dipantau.</p>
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

            const trend = document.getElementById('guruTrendChart');
            if (trend) {
                new Chart(trend, {
                    type: 'bar',
                    data: {
                        labels: @json($chart['labels']),
                        datasets: [{
                            label: 'Pengaduan',
                            data: @json($chart['data']),
                            backgroundColor: 'rgba(37, 99, 235, 0.85)',
                            hoverBackgroundColor: '#1d4ed8',
                            borderRadius: 8,
                            maxBarThickness: 42,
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

            const category = document.getElementById('guruCategoryChart');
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
