@extends('layouts.app')

@section('title', 'Dashboard Siswa')
@section('page-title', 'Dashboard Siswa')

@php
    $hour = now()->hour;
    $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
    $statusLabels = \App\Models\Pengaduan::statusOptions();
@endphp

@section('content')
    <div class="relative mb-6 overflow-hidden rounded-3xl bg-gradient-to-r from-brand-700 via-brand-600 to-blue-500 p-6 text-white shadow-xl shadow-brand-600/20 sm:p-8">
        <div class="absolute inset-0 bg-grid opacity-40"></div>
        <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full bg-white/10 blur-2xl"></div>
        <div class="absolute -bottom-24 right-32 h-56 w-56 rounded-full bg-sky-300/10 blur-2xl"></div>

        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-2xl">
                <div class="flex items-center gap-2 text-xs font-medium text-blue-100">
                    <i data-lucide="sparkles" class="h-4 w-4"></i>
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                </div>
                <h2 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $greeting }}, {{ explode(' ', auth()->user()->name)[0] }}!</h2>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-blue-50/90">
                    Jangan takut untuk bersuara. Laporkan tindakan bullying yang Anda alami atau saksikan, dan pantau proses penanganannya secara transparan.
                </p>
                <div class="mt-5 flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('pengaduan.create') }}" class="btn bg-white text-brand-700 shadow-sm hover:bg-blue-50">
                        <i data-lucide="plus" class="h-4 w-4"></i> Buat Pengaduan
                    </a>
                    <a href="{{ route('pengaduan.status') }}" class="btn bg-white/10 text-white ring-1 ring-white/25 hover:bg-white/20">
                        <i data-lucide="activity" class="h-4 w-4"></i> Pantau Status
                    </a>
                </div>
            </div>
            <div class="hidden shrink-0 grid-cols-2 gap-3 sm:grid lg:grid">
                <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15 backdrop-blur">
                    <p class="text-[10px] font-semibold uppercase tracking-wide text-blue-100">Pengaduan Aktif</p>
                    <p class="mt-1 text-2xl font-extrabold">{{ $aktif }}</p>
                    <p class="text-[10px] text-blue-100">sedang diproses</p>
                </div>
                <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15 backdrop-blur">
                    <p class="text-[10px] font-semibold uppercase tracking-wide text-blue-100">Total Laporan</p>
                    <p class="mt-1 text-2xl font-extrabold">{{ $total }}</p>
                    <p class="text-[10px] text-blue-100">sejak mendaftar</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Total Pengaduan" :value="$total" icon="folder-open" tone="blue" hint="Seluruh laporan Anda" :href="route('pengaduan.index')" />
        <x-stat-card label="Menunggu" :value="$statusCounts[\App\Models\Pengaduan::STATUS_MENUNGGU] ?? 0" icon="clock" tone="amber" hint="Menunggu pemeriksaan" :href="route('pengaduan.index', ['status' => 'menunggu'])" />
        <x-stat-card label="Diproses" :value="($statusCounts[\App\Models\Pengaduan::STATUS_DITINJAU] ?? 0) + ($statusCounts[\App\Models\Pengaduan::STATUS_DIPROSES] ?? 0) + ($statusCounts[\App\Models\Pengaduan::STATUS_PERLU_TINDAK_LANJUT] ?? 0)" icon="loader-circle" tone="sky" hint="Sedang ditangani Guru BK" :href="route('pengaduan.index', ['status' => 'diproses'])" />
        <x-stat-card label="Selesai" :value="$statusCounts[\App\Models\Pengaduan::STATUS_SELESAI] ?? 0" icon="check-circle-2" tone="emerald" hint="Penanganan tuntas" :href="route('pengaduan.index', ['status' => 'selesai'])" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="card xl:col-span-2">
            <div class="card-header">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Tren Pengaduan Anda</h3>
                    <p class="text-xs text-slate-500">Jumlah laporan 6 bulan terakhir</p>
                </div>
                <span class="badge bg-brand-50 text-brand-700 ring-brand-600/20">
                    <i data-lucide="trending-up" class="h-3 w-3"></i> 6 Bulan
                </span>
            </div>
            <div class="card-body">
                <div class="h-64"><canvas id="studentTrendChart"></canvas></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Distribusi Status</h3>
                    <p class="text-xs text-slate-500">Ringkasan laporan Anda</p>
                </div>
                <i data-lucide="chart-pie" class="h-5 w-5 text-slate-400"></i>
            </div>
            <div class="card-body">
                <div class="relative mx-auto h-48 w-48">
                    <canvas id="studentStatusChart"></canvas>
                    <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-2xl font-extrabold text-slate-900">{{ $total }}</span>
                        <span class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Total</span>
                    </div>
                </div>
                <div class="mt-4 space-y-2">
                    @foreach ($statusLabels as $key => $label)
                        <div class="flex items-center justify-between text-xs">
                            <span class="flex items-center gap-2 text-slate-500">
                                <span class="h-2 w-2 rounded-full {{ $key === 'menunggu' ? 'bg-amber-400' : ($key === 'ditinjau' ? 'bg-sky-400' : ($key === 'diproses' ? 'bg-blue-500' : ($key === 'perlu_tindak_lanjut' ? 'bg-orange-400' : 'bg-emerald-500'))) }}"></span>
                                {{ $label }}
                            </span>
                            <span class="font-bold text-slate-700">{{ $statusCounts[$key] ?? 0 }}</span>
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
                    <h3 class="text-sm font-bold text-slate-900">Riwayat Pengaduan Terbaru</h3>
                    <p class="text-xs text-slate-500">5 laporan terakhir yang Anda kirim</p>
                </div>
                <a href="{{ route('pengaduan.index') }}" class="text-xs font-semibold text-brand-600 hover:underline">Lihat semua</a>
            </div>
            <div class="table-wrap">
                @if ($recent->isNotEmpty())
                    <table class="table-base">
                        <thead>
                            <tr>
                                <th>Nomor</th>
                                <th>Kategori</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recent as $item)
                                <tr>
                                    <td>
                                        <a href="{{ route('pengaduan.show', $item) }}" class="font-bold text-brand-600 hover:underline">{{ $item->nomor_pengaduan }}</a>
                                        @if ($item->is_urgent)
                                            <span class="ml-1 inline-flex items-center gap-0.5 rounded-full bg-red-50 px-1.5 py-0.5 text-[9px] font-bold text-red-600">
                                                <i data-lucide="siren" class="h-2.5 w-2.5"></i> Darurat
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $item->kategori?->badgeClass() ?? 'bg-slate-50 text-slate-600 ring-slate-200' }}">{{ $item->kategori?->nama ?? '-' }}</span>
                                    </td>
                                    <td class="whitespace-nowrap text-xs">{{ $item->created_at->format('d/m/Y') }}</td>
                                    <td><x-status-badge :status="$item->status" /></td>
                                    <td class="text-right">
                                        <a href="{{ route('pengaduan.show', $item) }}" class="btn-icon ml-auto">
                                            <i data-lucide="eye" class="h-4 w-4"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <x-empty-state icon="file-search" title="Belum ada pengaduan" description="Anda belum pernah mengirim laporan. Jika mengalami atau melihat bullying, jangan ragu untuk melapor.">
                        <a href="{{ route('pengaduan.create') }}" class="btn-primary btn-sm">
                            <i data-lucide="plus" class="h-3.5 w-3.5"></i> Buat Pengaduan Pertama
                        </a>
                    </x-empty-state>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-bold text-slate-900">Notifikasi Terbaru</h3>
                    <a href="{{ route('notifikasi.index') }}" class="text-xs font-semibold text-brand-600 hover:underline">Semua</a>
                </div>
                <div class="divide-y divide-slate-50">
                    @forelse ($notifications as $notification)
                        <div class="flex items-start gap-3 px-5 py-3.5 {{ $notification->dibaca_at ? '' : 'bg-brand-50/30' }}">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $notification->iconColor() }}">
                                <i data-lucide="{{ $notification->icon() }}" class="h-3.5 w-3.5"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-xs font-bold text-slate-700">{{ $notification->judul }}</p>
                                <p class="mt-0.5 line-clamp-2 text-[11px] leading-relaxed text-slate-500">{{ $notification->pesan }}</p>
                                <p class="mt-1 text-[10px] text-slate-400">{{ $notification->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="px-5 py-8 text-center">
                            <i data-lucide="bell-off" class="mx-auto h-8 w-8 text-slate-300"></i>
                            <p class="mt-2 text-xs text-slate-400">Belum ada notifikasi.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="card overflow-hidden">
                <div class="bg-gradient-to-br from-slate-900 to-slate-800 p-5 text-white">
                    <div class="flex items-center gap-2 text-xs font-bold text-slate-300">
                        <i data-lucide="hand-heart" class="h-4 w-4 text-rose-400"></i> Anda tidak sendirian
                    </div>
                    <p class="mt-2 text-xs leading-relaxed text-slate-300">Berbicara adalah langkah berani. Guru BK siap mendengarkan dan membantu Anda dengan rahasia.</p>
                    <a href="{{ route('pesan.index') }}" class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-white hover:underline">
                        Buka pesan <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                    </a>
                </div>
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

            const trend = document.getElementById('studentTrendChart');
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

            const status = document.getElementById('studentStatusChart');
            if (status) {
                new Chart(status, {
                    type: 'doughnut',
                    data: {
                        labels: @json(array_values($statusLabels)),
                        datasets: [{
                            data: @json(collect(array_keys($statusLabels))->map(fn ($s) => (int) ($statusCounts[$s] ?? 0))->values()),
                            backgroundColor: ['#fbbf24', '#38bdf8', '#3b82f6', '#fb923c', '#10b981'],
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
