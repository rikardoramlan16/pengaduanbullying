@extends('layouts.app')

@section('title', $modeLabel)
@section('page-title', $modeLabel)

@php
    $descriptions = [
        'masuk' => 'Seluruh laporan aktif yang masuk sesuai kewenangan Anda.',
        'pemeriksaan' => 'Laporan yang menunggu atau sedang diperiksa. Ambil alih untuk mulai menangani.',
        'penanganan' => 'Laporan dalam proses penanganan dan tindak lanjut.',
        'riwayat' => 'Laporan yang telah selesai ditangani.',
    ];
@endphp

@section('content')
    <x-page-header :title="$modeLabel" :subtitle="$descriptions[$mode] ?? ''">
        @if ($mode !== 'riwayat')
            <a href="{{ route('guru.pengaduan.masuk', ['urgent' => 1]) }}" class="btn-secondary">
                <i data-lucide="siren" class="h-4 w-4 text-red-500"></i> Laporan Darurat
                @if ($urgentCount > 0)
                    <span class="rounded-full bg-red-100 px-1.5 text-[10px] font-bold text-red-600">{{ $urgentCount }}</span>
                @endif
            </a>
        @endif
    </x-page-header>

    <div class="mb-6 grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-6">
        <a href="{{ route('guru.pengaduan.masuk') }}" class="card px-4 py-3 transition hover:-translate-y-0.5 {{ $mode === 'masuk' ? 'ring-2 ring-brand-500/40' : '' }}">
            <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Masuk</p>
            <p class="mt-1 text-xl font-extrabold text-slate-900">{{ $totalMasuk }}</p>
        </a>
        @foreach (\App\Models\Pengaduan::statusOptions() as $key => $label)
            <div class="card px-4 py-3">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">{{ $label }}</p>
                <p class="mt-1 text-xl font-extrabold text-slate-900">{{ $statusCounts[$key] ?? 0 }}</p>
            </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-header">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                    <i data-lucide="{{ $mode === 'riwayat' ? 'history' : ($mode === 'penanganan' ? 'clipboard-list' : ($mode === 'pemeriksaan' ? 'search-check' : 'inbox')) }}" class="h-5 w-5"></i>
                </span>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Daftar Pengaduan</h3>
                    <p class="text-xs text-slate-500">{{ $pengaduan->total() }} laporan ditemukan</p>
                </div>
            </div>
            @if ($unassigned > 0)
                <span class="badge bg-amber-50 text-amber-700 ring-amber-600/20"><i data-lucide="user-x" class="h-3 w-3"></i> {{ $unassigned }} belum ditugaskan</span>
            @endif
        </div>

        <div class="border-b border-slate-100 px-5 py-4">
            <form method="GET" class="grid gap-2.5 sm:grid-cols-2 xl:grid-cols-12">
                <div class="relative xl:col-span-4">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400"><i data-lucide="search" class="h-4 w-4"></i></span>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nomor, pelapor, kategori, lokasi..." class="input pl-10">
                </div>
                <select name="status" class="input xl:col-span-3">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Pengaduan::statusOptions() as $key => $label)
                        <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <select name="kategori" class="input xl:col-span-2">
                    <option value="">Semua kategori</option>
                    @foreach ($kategori as $item)
                        <option value="{{ $item->id }}" @selected(request('kategori') == $item->id)>{{ $item->nama }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2 xl:col-span-3">
                    <label class="flex shrink-0 cursor-pointer items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 text-xs font-medium text-slate-600">
                        <input type="checkbox" name="urgent" value="1" @checked(request()->boolean('urgent')) class="h-3.5 w-3.5 rounded border-slate-300 text-red-600 focus:ring-red-500">
                        Darurat
                    </label>
                    <button type="submit" class="btn-primary flex-1"><i data-lucide="filter" class="h-4 w-4"></i> Filter</button>
                    @if (request()->hasAny(['q', 'status', 'kategori', 'urgent']))
                        <a href="{{ url()->current() }}" class="btn-secondary"><i data-lucide="rotate-ccw" class="h-4 w-4"></i></a>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-wrap">
            @if ($pengaduan->isNotEmpty())
                <table class="table-base">
                    <thead>
                        <tr>
                            <th>Nomor & Pelapor</th>
                            <th>Kategori</th>
                            <th>Kejadian</th>
                            <th>Status</th>
                            <th>Penugasan</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pengaduan as $item)
                            <tr class="{{ $item->is_urgent ? 'bg-red-50/40' : '' }}">
                                <td>
                                    <a href="{{ route('guru.pengaduan.show', $item) }}" class="font-bold text-brand-600 hover:underline">{{ $item->nomor_pengaduan }}</a>
                                    <div class="mt-0.5 flex flex-wrap items-center gap-1.5">
                                        <span class="text-[10px] font-medium text-slate-500">{{ $item->pelaporLabel(auth()->user()) }}</span>
                                        @if ($item->is_anonymous)
                                            <span class="badge bg-slate-100 text-slate-500 ring-slate-200"><i data-lucide="venetian-mask" class="h-2.5 w-2.5"></i> Anonim</span>
                                        @endif
                                        @if ($item->is_urgent)
                                            <span class="badge bg-red-50 text-red-600 ring-red-200"><i data-lucide="siren" class="h-2.5 w-2.5"></i> Darurat</span>
                                        @endif
                                    </div>
                                </td>
                                <td><span class="badge {{ $item->kategori?->badgeClass() ?? 'bg-slate-50 text-slate-600 ring-slate-200' }}">{{ $item->kategori?->nama ?? '-' }}</span></td>
                                <td>
                                    <p class="text-xs font-medium text-slate-700">{{ $item->tanggal_kejadian?->format('d/m/Y') }}</p>
                                    <p class="mt-0.5 max-w-[170px] truncate text-[10px] text-slate-400" title="{{ $item->lokasi }}">{{ $item->lokasi }}</p>
                                </td>
                                <td><x-status-badge :status="$item->status" /></td>
                                <td>
                                    @if ($item->assignedGuru)
                                        <div class="flex items-center gap-2">
                                            <span class="flex h-6 w-6 items-center justify-center rounded-md bg-brand-100 text-[9px] font-bold text-brand-700">{{ $item->assignedGuru->initials() }}</span>
                                            <span class="text-[11px] font-medium text-slate-600">{{ $item->assignedGuru->id === auth()->id() ? 'Anda' : $item->assignedGuru->name }}</span>
                                        </div>
                                    @else
                                        <span class="badge bg-amber-50 text-amber-700 ring-amber-600/20"><i data-lucide="user-x" class="h-2.5 w-2.5"></i> Belum</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        @if (! $item->assigned_guru_id)
                                            <form id="claim-{{ $item->id }}" method="POST" action="{{ route('guru.pengaduan.klaim', $item) }}">
                                                @csrf
                                                <button type="button" class="btn-soft btn-sm" data-confirm data-form="claim-{{ $item->id }}" data-title="Ambil Alih Pengaduan" data-message="Anda akan menjadi Guru BK penanggung jawab pengaduan {{ $item->nomor_pengaduan }}. Lanjutkan?" data-ok="Ya, Ambil Alih" data-danger="false">
                                                    <i data-lucide="hand" class="h-3.5 w-3.5"></i> Ambil
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('guru.pengaduan.show', $item) }}" class="btn-secondary btn-sm">
                                            <i data-lucide="eye" class="h-3.5 w-3.5"></i> Detail
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <x-empty-state icon="inbox" title="Tidak ada pengaduan" :description="'Belum ada laporan pada kategori menu '.$modeLabel.'.'" />
            @endif
        </div>

        @if ($pengaduan->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">{{ $pengaduan->links() }}</div>
        @endif
    </div>
@endsection
