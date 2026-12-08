@extends('layouts.app')

@section('title', 'Data Guru BK')
@section('page-title', 'Data Guru BK')

@section('content')
    <x-page-header title="Data Guru BK" subtitle="Kelola akun Guru Bimbingan Konseling yang menangani pengaduan.">
        <a href="{{ route('admin.guru.create') }}" class="btn-primary">
            <i data-lucide="user-plus" class="h-4 w-4"></i> Tambah Guru BK
        </a>
    </x-page-header>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Total Guru BK" :value="$totalGuru" icon="user-check" tone="sky" hint="Seluruh akun Guru BK" />
        <x-stat-card label="Akun Aktif" :value="$totalAktif" icon="shield-check" tone="emerald" hint="Dapat menangani laporan" />
        <x-stat-card label="Akun Nonaktif" :value="$totalGuru - $totalAktif" icon="user-x" tone="red" hint="Akses dibekukan" />
        <x-stat-card label="Total Penanganan" :value="$handledCounts->sum()" icon="clipboard-list" tone="violet" hint="Laporan yang ditugaskan" />
    </div>

    <div class="card mt-6">
        <div class="card-header">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                    <i data-lucide="user-check" class="h-5 w-5"></i>
                </span>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Daftar Guru BK</h3>
                    <p class="text-xs text-slate-500">{{ $guru->total() }} akun ditemukan</p>
                </div>
            </div>
            <span class="badge bg-sky-50 text-sky-700 ring-sky-600/20">
                <i data-lucide="heart-handshake" class="h-3 w-3"></i> Pendamping siswa
            </span>
        </div>

        <div class="border-b border-slate-100 px-5 py-4">
            <form method="GET" action="{{ route('admin.guru.index') }}" class="grid gap-2.5 sm:grid-cols-2 xl:grid-cols-12">
                <div class="relative xl:col-span-9">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400"><i data-lucide="search" class="h-4 w-4"></i></span>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, NIP, atau jabatan..." class="input pl-10">
                </div>
                <div class="flex gap-2 xl:col-span-3">
                    <button type="submit" class="btn-primary flex-1"><i data-lucide="filter" class="h-4 w-4"></i> Cari</button>
                    @if (request()->filled('q'))
                        <a href="{{ route('admin.guru.index') }}" class="btn-secondary" title="Reset pencarian"><i data-lucide="rotate-ccw" class="h-4 w-4"></i></a>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-wrap">
            @if ($guru->isNotEmpty())
                <table class="table-base">
                    <thead>
                        <tr>
                            <th>Guru BK</th>
                            <th>NIP & Jabatan</th>
                            <th>Kontak</th>
                            <th>Penanganan</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($guru as $item)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        @if ($item->avatar)
                                            <img src="{{ asset('storage/'.$item->avatar) }}" alt="{{ $item->name }}" class="h-9 w-9 rounded-xl object-cover">
                                        @else
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-sky-600 to-brand-400 text-[10px] font-bold text-white">{{ $item->initials() }}</span>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="truncate text-xs font-bold text-slate-800">{{ $item->name }}</p>
                                            <p class="truncate text-[10px] text-slate-400">{{ $item->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p class="text-xs font-semibold text-slate-700">{{ $item->guruBk?->nip ?? '-' }}</p>
                                    <p class="mt-0.5 text-[10px] text-slate-400">{{ $item->guruBk?->jabatan ?? 'Guru Bimbingan Konseling' }}</p>
                                </td>
                                <td>
                                    <p class="text-xs text-slate-600">{{ $item->phone ?? '-' }}</p>
                                    <p class="mt-0.5 text-[10px] text-slate-400">Terdaftar {{ $item->created_at->format('d/m/Y') }}</p>
                                </td>
                                <td>
                                    <span class="badge bg-brand-50 text-brand-700 ring-brand-600/20">
                                        <i data-lucide="clipboard-list" class="h-3 w-3"></i> {{ $handledCounts[$item->id] ?? 0 }} laporan
                                    </span>
                                </td>
                                <td>
                                    @if ($item->is_active)
                                        <span class="badge bg-emerald-50 text-emerald-700 ring-emerald-600/20"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Aktif</span>
                                    @else
                                        <span class="badge bg-red-50 text-red-700 ring-red-600/20"><span class="h-1.5 w-1.5 rounded-full bg-red-500"></span> Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.guru.edit', $item) }}" class="btn-icon h-8 w-8" title="Edit Guru BK">
                                            <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                        </a>
                                        <form id="hapus-guru-{{ $item->id }}" method="POST" action="{{ route('admin.guru.destroy', $item) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn-icon h-8 w-8 hover:!border-red-200 hover:!bg-red-50 hover:!text-red-600" title="Hapus Guru BK"
                                                    data-confirm data-form="hapus-guru-{{ $item->id }}"
                                                    data-title="Hapus Data Guru BK"
                                                    data-message="Data {{ $item->name }} akan dihapus permanen. Jika masih memiliki riwayat penanganan, akun hanya akan dinonaktifkan."
                                                    data-ok="Ya, Hapus">
                                                <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <x-empty-state icon="user-check" title="Belum ada data Guru BK" description="Tambahkan akun Guru BK agar pengaduan dapat ditangani.">
                    <a href="{{ route('admin.guru.create') }}" class="btn-primary btn-sm"><i data-lucide="plus" class="h-3.5 w-3.5"></i> Tambah Guru BK</a>
                </x-empty-state>
            @endif
        </div>

        @if ($guru->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">{{ $guru->links() }}</div>
        @endif
    </div>
@endsection
