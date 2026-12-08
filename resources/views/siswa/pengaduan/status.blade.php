@extends('layouts.app')

@section('title', 'Status Pengaduan')
@section('page-title', 'Status Pengaduan')

@php
    $statusKeys = array_keys(\App\Models\Pengaduan::statusOptions());
@endphp

@section('content')
    <x-page-header title="Status Pengaduan" subtitle="Pantau perkembangan setiap laporan yang sedang berjalan.">
        <a href="{{ route('pengaduan.create') }}" class="btn-primary"><i data-lucide="plus" class="h-4 w-4"></i> Buat Pengaduan</a>
    </x-page-header>

    <div class="mb-6 grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-6">
        <div class="card px-4 py-3">
            <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Total</p>
            <p class="mt-1 text-xl font-extrabold text-slate-900">{{ $total }}</p>
        </div>
        @foreach (\App\Models\Pengaduan::statusOptions() as $key => $label)
            <div class="card px-4 py-3">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">{{ $label }}</p>
                <p class="mt-1 text-xl font-extrabold text-slate-900">{{ $statusCounts[$key] ?? 0 }}</p>
            </div>
        @endforeach
    </div>

    <div class="mb-4 flex items-center gap-2">
        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-50 text-brand-600"><i data-lucide="activity" class="h-5 w-5"></i></span>
        <div>
            <h2 class="text-sm font-bold text-slate-900">Pengaduan Aktif</h2>
            <p class="text-xs text-slate-500">Laporan yang belum dinyatakan selesai.</p>
        </div>
    </div>

    @if ($aktif->isNotEmpty())
        <div class="grid gap-5 lg:grid-cols-2">
            @foreach ($aktif as $item)
                @php
                    $index = array_search($item->status, $statusKeys, true);
                    $index = $index === false ? 0 : $index;
                    $percent = (($index + 1) / count($statusKeys)) * 100;
                @endphp
                <div class="card relative overflow-hidden p-5 transition hover:-translate-y-0.5 hover:shadow-lg">
                    @if ($item->is_urgent)
                        <div class="absolute right-0 top-0 rounded-bl-2xl bg-red-500 px-3 py-1 text-[9px] font-bold uppercase tracking-wide text-white">Darurat</div>
                    @endif
                    <div class="flex items-start justify-between gap-3 pr-12">
                        <div class="min-w-0">
                            <a href="{{ route('pengaduan.show', $item) }}" class="text-sm font-extrabold text-brand-600 hover:underline">{{ $item->nomor_pengaduan }}</a>
                            <p class="mt-0.5 text-[11px] text-slate-400">{{ $item->created_at->format('d/m/Y H:i') }} • {{ $item->kategori?->nama }}</p>
                        </div>
                        <x-status-badge :status="$item->status" />
                    </div>

                    <div class="mt-3 flex items-start gap-2 rounded-xl bg-slate-50 p-3 text-xs text-slate-600">
                        <i data-lucide="map-pin" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-400"></i>
                        <span class="line-clamp-2">{{ $item->lokasi }}</span>
                    </div>

                    <div class="mt-4">
                        <div class="flex items-center justify-between text-[10px] font-semibold">
                            <span class="text-slate-400">Progres penanganan</span>
                            <span class="text-brand-600">{{ (int) $percent }}%</span>
                        </div>
                        <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-gradient-to-r from-brand-500 to-blue-400 transition-all" style="width: {{ $percent }}%"></div>
                        </div>
                        <div class="mt-2 flex items-center justify-between text-[10px] text-slate-400">
                            <span>Menunggu</span><span>Selesai</span>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center justify-between gap-2 border-t border-slate-100 pt-3">
                        <div class="flex min-w-0 items-center gap-2">
                            @if ($item->assignedGuru)
                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-brand-100 text-[9px] font-bold text-brand-700">{{ $item->assignedGuru->initials() }}</span>
                                <span class="truncate text-[11px] text-slate-500">{{ $item->assignedGuru->name }}</span>
                            @else
                                <span class="flex items-center gap-1 text-[11px] text-amber-600"><i data-lucide="clock" class="h-3 w-3"></i> Menunggu penugasan</span>
                            @endif
                        </div>
                        <div class="flex shrink-0 gap-1.5">
                            @if ($item->assignedGuru)
                                <a href="{{ route('pesan.show', $item) }}" class="btn-icon h-8 w-8" title="Pesan"><i data-lucide="message-circle" class="h-3.5 w-3.5"></i></a>
                            @endif
                            <a href="{{ route('pengaduan.show', $item) }}" class="btn-secondary btn-sm">Detail</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="card">
            <x-empty-state icon="circle-check-big" title="Tidak ada pengaduan aktif" description="Semua laporan Anda telah selesai ditangani. Terima kasih telah berani bersuara.">
                <a href="{{ route('pengaduan.create') }}" class="btn-soft btn-sm">Buat Pengaduan Baru</a>
            </x-empty-state>
        </div>
    @endif

    <div class="mt-8 flex items-center gap-2">
        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><i data-lucide="check-circle-2" class="h-5 w-5"></i></span>
        <div>
            <h2 class="text-sm font-bold text-slate-900">Selesai Ditangani</h2>
            <p class="text-xs text-slate-500">Laporan terakhir yang telah tuntas.</p>
        </div>
    </div>

    <div class="card mt-3">
        <div class="table-wrap">
            @if ($selesai->isNotEmpty())
                <table class="table-base">
                    <thead>
                        <tr>
                            <th>Nomor</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Selesai</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($selesai as $item)
                            <tr>
                                <td><a href="{{ route('pengaduan.show', $item) }}" class="font-bold text-brand-600 hover:underline">{{ $item->nomor_pengaduan }}</a></td>
                                <td><span class="badge {{ $item->kategori?->badgeClass() ?? 'bg-slate-50 text-slate-600 ring-slate-200' }}">{{ $item->kategori?->nama ?? '-' }}</span></td>
                                <td class="text-xs">{{ $item->lokasi }}</td>
                                <td class="whitespace-nowrap text-xs">{{ $item->selesai_at?->format('d/m/Y') ?? $item->updated_at->format('d/m/Y') }}</td>
                                <td class="text-right"><a href="{{ route('pengaduan.show', $item) }}" class="btn-secondary btn-sm">Detail</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <x-empty-state icon="archive" title="Belum ada laporan selesai" description="Laporan yang telah ditangani akan muncul di sini." />
            @endif
        </div>
    </div>
@endsection
