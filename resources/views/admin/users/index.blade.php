@extends('layouts.app')

@section('title', 'Data Pengguna')
@section('page-title', 'Data Pengguna')

@php
    $roleMeta = [
        'siswa' => ['label' => 'Siswa', 'icon' => 'graduation-cap', 'class' => 'bg-violet-50 text-violet-700 ring-violet-600/20'],
        'guru_bk' => ['label' => 'Guru BK', 'icon' => 'user-check', 'class' => 'bg-sky-50 text-sky-700 ring-sky-600/20'],
        'admin' => ['label' => 'Administrator', 'icon' => 'shield', 'class' => 'bg-brand-50 text-brand-700 ring-brand-600/20'],
    ];
    $totalUsers = $roleCounts->sum();
@endphp

@section('content')
    <x-page-header title="Data Pengguna" subtitle="Kelola seluruh akun pengguna dan hak akses aplikasi.">
        <a href="{{ route('admin.siswa.create') }}" class="btn-secondary">
            <i data-lucide="graduation-cap" class="h-4 w-4"></i> Tambah Siswa
        </a>
        <a href="{{ route('admin.guru.create') }}" class="btn-primary">
            <i data-lucide="user-plus" class="h-4 w-4"></i> Tambah Guru BK
        </a>
    </x-page-header>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Total Pengguna" :value="$totalUsers" icon="users" tone="blue" hint="Seluruh akun terdaftar" />
        <x-stat-card label="Siswa" :value="$roleCounts['siswa'] ?? 0" icon="graduation-cap" tone="violet" hint="Akun pelapor" />
        <x-stat-card label="Guru BK" :value="$roleCounts['guru_bk'] ?? 0" icon="user-check" tone="sky" hint="Akun penanganan" />
        <x-stat-card label="Administrator" :value="$roleCounts['admin'] ?? 0" icon="shield" tone="emerald" hint="Pengelola sistem" />
    </div>

    <div class="card mt-6">
        <div class="card-header">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                    <i data-lucide="users" class="h-5 w-5"></i>
                </span>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Daftar Pengguna</h3>
                    <p class="text-xs text-slate-500">{{ $users->total() }} akun ditemukan</p>
                </div>
            </div>
            <span class="badge bg-slate-100 text-slate-600 ring-slate-200"><i data-lucide="key-round" class="h-3 w-3"></i> Kelola akses</span>
        </div>

        <div class="border-b border-slate-100 px-5 py-4">
            <form method="GET" action="{{ route('admin.users.index') }}" class="grid gap-2.5 sm:grid-cols-2 xl:grid-cols-12">
                <div class="relative xl:col-span-6">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400"><i data-lucide="search" class="h-4 w-4"></i></span>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..." class="input pl-10">
                </div>
                <select name="role" class="input xl:col-span-4">
                    <option value="">Semua role</option>
                    @foreach ($roleMeta as $key => $meta)
                        <option value="{{ $key }}" @selected(request('role') === $key)>{{ $meta['label'] }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2 xl:col-span-2">
                    <button type="submit" class="btn-primary flex-1"><i data-lucide="filter" class="h-4 w-4"></i> Filter</button>
                    @if (request()->hasAny(['q', 'role']))
                        <a href="{{ route('admin.users.index') }}" class="btn-secondary" title="Reset filter"><i data-lucide="rotate-ccw" class="h-4 w-4"></i></a>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-wrap">
            @if ($users->isNotEmpty())
                <table class="table-base">
                    <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th>Role</th>
                            <th>Identitas Tambahan</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $item)
                            @php $meta = $roleMeta[$item->role] ?? ['label' => ucfirst($item->role), 'icon' => 'user', 'class' => 'bg-slate-100 text-slate-600 ring-slate-200']; @endphp
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        @if ($item->avatar)
                                            <img src="{{ asset('storage/'.$item->avatar) }}" alt="{{ $item->name }}" class="h-9 w-9 rounded-xl object-cover">
                                        @else
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-brand-600 to-blue-400 text-[10px] font-bold text-white">{{ $item->initials() }}</span>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="truncate text-xs font-bold text-slate-800">
                                                {{ $item->name }}
                                                @if ($item->id === auth()->id())
                                                    <span class="ml-1 text-[9px] font-bold uppercase text-brand-500">Anda</span>
                                                @endif
                                            </p>
                                            <p class="truncate text-[10px] text-slate-400">{{ $item->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge {{ $meta['class'] }}"><i data-lucide="{{ $meta['icon'] }}" class="h-3 w-3"></i> {{ $meta['label'] }}</span></td>
                                <td>
                                    @if ($item->isSiswa())
                                        <p class="text-xs font-medium text-slate-700">{{ $item->siswa?->nis ?? '-' }} • {{ $item->siswa?->kelas ? 'Kelas '.$item->siswa->kelas : 'Kelas -' }}</p>
                                    @elseif ($item->isGuruBk())
                                        <p class="text-xs font-medium text-slate-700">{{ $item->guruBk?->nip ?? '-' }} • {{ $item->guruBk?->jabatan ?? 'Guru BK' }}</p>
                                    @else
                                        <p class="text-xs font-medium text-slate-500">Akses penuh sistem</p>
                                    @endif
                                    <p class="mt-0.5 text-[10px] text-slate-400">{{ $item->phone ?? 'Tanpa nomor telepon' }}</p>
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
                                        <form id="toggle-user-{{ $item->id }}" method="POST" action="{{ route('admin.users.toggle', $item) }}">
                                            @csrf
                                            <button type="button" class="btn-icon h-8 w-8" title="{{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"
                                                    data-confirm data-form="toggle-user-{{ $item->id }}"
                                                    data-title="{{ $item->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}"
                                                    data-message="{{ $item->is_active ? 'Pengguna tidak akan bisa masuk hingga akun diaktifkan kembali.' : 'Pengguna akan dapat kembali masuk ke aplikasi.' }}"
                                                    data-ok="Ya, Lanjutkan" data-danger="{{ $item->is_active ? 'true' : 'false' }}"
                                                    @disabled($item->id === auth()->id())>
                                                <i data-lucide="{{ $item->is_active ? 'user-x' : 'user-check' }}" class="h-3.5 w-3.5"></i>
                                            </button>
                                        </form>
                                        <a href="{{ route('admin.users.edit', $item) }}" class="btn-icon h-8 w-8" title="Edit pengguna">
                                            <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                        </a>
                                        <form id="hapus-user-{{ $item->id }}" method="POST" action="{{ route('admin.users.destroy', $item) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn-icon h-8 w-8 hover:!border-red-200 hover:!bg-red-50 hover:!text-red-600" title="Hapus pengguna"
                                                    data-confirm data-form="hapus-user-{{ $item->id }}"
                                                    data-title="Hapus Akun Pengguna"
                                                    data-message="Akun {{ $item->name }} akan dihapus. Jika memiliki riwayat pengaduan, akun hanya akan dinonaktifkan."
                                                    data-ok="Ya, Hapus"
                                                    @disabled($item->id === auth()->id())>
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
                <x-empty-state icon="users" title="Tidak ada pengguna" description="Tidak ada akun yang sesuai dengan filter yang dipilih." />
            @endif
        </div>

        @if ($users->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
