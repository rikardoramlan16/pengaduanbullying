@extends('layouts.app')

@section('title', 'Riwayat Pengaduan')
@section('page-title', 'Riwayat Pengaduan')

@section('content')
    <x-page-header title="Riwayat Pengaduan" subtitle="Seluruh laporan bullying yang pernah Anda kirim.">
        <a href="{{ route('pengaduan.create') }}" class="btn-primary">
            <i data-lucide="plus" class="h-4 w-4"></i> Buat Pengaduan
        </a>
    </x-page-header>

    <div class="mb-6 grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-6">
        <a href="{{ route('pengaduan.index') }}" class="card px-4 py-3 transition hover:-translate-y-0.5 {{ ! request('status') ? 'ring-2 ring-brand-500/40' : '' }}">
            <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Semua</p>
            <p class="mt-1 text-xl font-extrabold text-slate-900">{{ $total }}</p>
        </a>
        @foreach (\App\Models\Pengaduan::statusOptions() as $key => $label)
            <a href="{{ route('pengaduan.index', ['status' => $key]) }}" class="card px-4 py-3 transition hover:-translate-y-0.5 {{ request('status') === $key ? 'ring-2 ring-brand-500/40' : '' }}">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">{{ $label }}</p>
                <p class="mt-1 text-xl font-extrabold text-slate-900">{{ $statusCounts[$key] ?? 0 }}</p>
            </a>
        @endforeach
    </div>

    <div class="card">
        <div class="card-header">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600"><i data-lucide="history" class="h-5 w-5"></i></span>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Daftar Pengaduan</h3>
                    <p class="text-xs text-slate-500">{{ $pengaduan->total() }} laporan ditemukan</p>
                </div>
            </div>
        </div>

        <div class="border-b border-slate-100 px-5 py-4">
            <form method="GET" action="{{ route('pengaduan.index') }}" class="flex flex-col gap-2.5 sm:flex-row">
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400"><i data-lucide="search" class="h-4 w-4"></i></span>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nomor pengaduan, kategori, atau lokasi..." class="input pl-10">
                </div>
                <select name="status" class="input sm:w-52">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Pengaduan::statusOptions() as $key => $label)
                        <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="btn-primary"><i data-lucide="filter" class="h-4 w-4"></i> Filter</button>
                    @if (request()->filled('q') || request()->filled('status'))
                        <a href="{{ route('pengaduan.index') }}" class="btn-secondary"><i data-lucide="rotate-ccw" class="h-4 w-4"></i></a>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-wrap">
            @if ($pengaduan->isNotEmpty())
                <table class="table-base">
                    <thead>
                        <tr>
                            <th>Nomor Pengaduan</th>
                            <th>Kategori</th>
                            <th>Tanggal Kejadian</th>
                            <th>Status</th>
                            <th>Guru BK</th>
                            <th>Diperbarui</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pengaduan as $item)
                            <tr>
                                <td>
                                    <a href="{{ route('pengaduan.show', $item) }}" class="font-bold text-brand-600 hover:underline">{{ $item->nomor_pengaduan }}</a>
                                    <div class="mt-0.5 flex items-center gap-1.5">
                                        <span class="text-[10px] text-slate-400">{{ $item->created_at->format('d/m/Y H:i') }}</span>
                                        @if ($item->is_anonymous)
                                            <span class="badge bg-slate-100 text-slate-500 ring-slate-200"><i data-lucide="venetian-mask" class="h-2.5 w-2.5"></i> Anonim</span>
                                        @endif
                                        @if ($item->is_urgent)
                                            <span class="badge bg-red-50 text-red-600 ring-red-200"><i data-lucide="siren" class="h-2.5 w-2.5"></i> Darurat</span>
                                        @endif
                                    </div>
                                </td>
                                <td><span class="badge {{ $item->kategori?->badgeClass() ?? 'bg-slate-50 text-slate-600 ring-slate-200' }}">{{ $item->kategori?->nama ?? '-' }}</span></td>
                                <td class="whitespace-nowrap text-xs">{{ $item->tanggal_kejadian?->format('d/m/Y') }}</td>
                                <td><x-status-badge :status="$item->status" /></td>
                                <td class="text-xs">
                                    @if ($item->assignedGuru)
                                        <div class="flex items-center gap-2">
                                            <span class="flex h-6 w-6 items-center justify-center rounded-md bg-brand-100 text-[9px] font-bold text-brand-700">{{ $item->assignedGuru->initials() }}</span>
                                            <span class="font-medium text-slate-700">{{ $item->assignedGuru->name }}</span>
                                        </div>
                                    @else
                                        <span class="text-slate-400">Belum ditugaskan</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap text-xs">{{ $item->updated_at->diffForHumans() }}</td>
                                <td class="text-right">
                                    <a href="{{ route('pengaduan.show', $item) }}" class="btn-secondary btn-sm">
                                        <i data-lucide="eye" class="h-3.5 w-3.5"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <x-empty-state icon="file-search" title="Tidak ada pengaduan ditemukan" description="Belum ada laporan yang sesuai dengan filter Anda. Anda dapat membuat pengaduan baru jika diperlukan.">
                    <a href="{{ route('pengaduan.create') }}" class="btn-primary btn-sm"><i data-lucide="plus" class="h-3.5 w-3.5"></i> Buat Pengaduan</a>
                </x-empty-state>
            @endif
        </div>

        @if ($pengaduan->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">{{ $pengaduan->links() }}</div>
        @endif
    </div>
@endsection
