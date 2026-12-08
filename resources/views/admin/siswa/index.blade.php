@extends('layouts.app')

@section('title', 'Data Siswa')
@section('page-title', 'Data Siswa')

@section('content')
    <x-page-header title="Data Siswa" subtitle="Kelola akun siswa yang dapat mengirim pengaduan bullying.">
        <a href="{{ route('admin.siswa.create') }}" class="btn-primary">
            <i data-lucide="user-plus" class="h-4 w-4"></i> Tambah Siswa
        </a>
    </x-page-header>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Total Siswa" :value="$totalSiswa" icon="graduation-cap" tone="violet" hint="Seluruh akun siswa" />
        <x-stat-card label="Akun Aktif" :value="$totalAktif" icon="user-check" tone="emerald" hint="Dapat masuk ke aplikasi" />
        <x-stat-card label="Akun Nonaktif" :value="$totalSiswa - $totalAktif" icon="user-x" tone="red" hint="Akses dibekukan" />
        <x-stat-card label="Kelas Terdata" :value="$kelasList->count()" icon="school" tone="sky" hint="Rombel terdaftar" />
    </div>

    <div class="card mt-6">
        <div class="card-header">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                    <i data-lucide="users" class="h-5 w-5"></i>
                </span>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Daftar Siswa</h3>
                    <p class="text-xs text-slate-500">{{ $siswa->total() }} siswa ditemukan</p>
                </div>
            </div>
            <span class="badge bg-brand-50 text-brand-700 ring-brand-600/20">
                <i data-lucide="shield-check" class="h-3 w-3"></i> Data terverifikasi
            </span>
        </div>

        <div class="border-b border-slate-100 px-5 py-4">
            <form method="GET" action="{{ route('admin.siswa.index') }}" class="grid gap-2.5 sm:grid-cols-2 xl:grid-cols-12">
                <div class="relative xl:col-span-6">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400"><i data-lucide="search" class="h-4 w-4"></i></span>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, NIS, atau kelas..." class="input pl-10">
                </div>
                <select name="kelas" class="input xl:col-span-4">
                    <option value="">Semua kelas</option>
                    @foreach ($kelasList as $kelas)
                        <option value="{{ $kelas }}" @selected(request('kelas') === $kelas)>Kelas {{ $kelas }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2 xl:col-span-2">
                    <button type="submit" class="btn-primary flex-1"><i data-lucide="filter" class="h-4 w-4"></i> Filter</button>
                    @if (request()->hasAny(['q', 'kelas']))
                        <a href="{{ route('admin.siswa.index') }}" class="btn-secondary" title="Reset filter"><i data-lucide="rotate-ccw" class="h-4 w-4"></i></a>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-wrap">
            @if ($siswa->isNotEmpty())
                <table class="table-base">
                    <thead>
                        <tr>
                            <th>Siswa</th>
                            <th>NIS & Kelas</th>
                            <th>Kontak</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($siswa as $item)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        @if ($item->avatar)
                                            <img src="{{ asset('storage/'.$item->avatar) }}" alt="{{ $item->name }}" class="h-9 w-9 rounded-xl object-cover">
                                        @else
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-brand-600 to-blue-400 text-[10px] font-bold text-white">{{ $item->initials() }}</span>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="truncate text-xs font-bold text-slate-800">{{ $item->name }}</p>
                                            <p class="truncate text-[10px] text-slate-400">{{ $item->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p class="text-xs font-semibold text-slate-700">{{ $item->siswa?->nis ?? '-' }}</p>
                                    <p class="mt-0.5 text-[10px] text-slate-400">
                                        {{ $item->siswa?->kelas ? 'Kelas '.$item->siswa->kelas : 'Kelas belum diisi' }}
                                        @if ($item->siswa?->jenis_kelamin)
                                            • {{ $item->siswa->jenis_kelamin }}
                                        @endif
                                    </p>
                                </td>
                                <td>
                                    <p class="text-xs text-slate-600">{{ $item->phone ?? '-' }}</p>
                                    <p class="mt-0.5 text-[10px] text-slate-400">Terdaftar {{ $item->created_at->format('d/m/Y') }}</p>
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
                                        <form id="toggle-siswa-{{ $item->id }}" method="POST" action="{{ route('admin.siswa.toggle', $item) }}">
                                            @csrf
                                            <button type="button" class="btn-icon h-8 w-8" title="{{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"
                                                    data-confirm data-form="toggle-siswa-{{ $item->id }}"
                                                    data-title="{{ $item->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}"
                                                    data-message="{{ $item->is_active ? 'Akun siswa tidak akan bisa masuk hingga diaktifkan kembali.' : 'Akun siswa akan dapat kembali masuk ke aplikasi.' }}"
                                                    data-ok="Ya, Lanjutkan" data-danger="{{ $item->is_active ? 'true' : 'false' }}">
                                                <i data-lucide="{{ $item->is_active ? 'user-x' : 'user-check' }}" class="h-3.5 w-3.5"></i>
                                            </button>
                                        </form>
                                        <a href="{{ route('admin.siswa.edit', $item) }}" class="btn-icon h-8 w-8" title="Edit siswa">
                                            <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                        </a>
                                        <form id="hapus-siswa-{{ $item->id }}" method="POST" action="{{ route('admin.siswa.destroy', $item) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn-icon h-8 w-8 hover:!border-red-200 hover:!bg-red-50 hover:!text-red-600" title="Hapus siswa"
                                                    data-confirm data-form="hapus-siswa-{{ $item->id }}"
                                                    data-title="Hapus Data Siswa"
                                                    data-message="Data {{ $item->name }} akan dihapus permanen. Jika memiliki riwayat pengaduan, akun hanya akan dinonaktifkan."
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
                <x-empty-state icon="graduation-cap" title="Belum ada data siswa" description="Tambahkan akun siswa agar dapat mengirim pengaduan bullying.">
                    <a href="{{ route('admin.siswa.create') }}" class="btn-primary btn-sm"><i data-lucide="plus" class="h-3.5 w-3.5"></i> Tambah Siswa</a>
                </x-empty-state>
            @endif
        </div>

        @if ($siswa->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">{{ $siswa->links() }}</div>
        @endif
    </div>
@endsection
