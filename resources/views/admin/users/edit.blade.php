@extends('layouts.app')

@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Pengguna')

@php
    $isSelf = $user->id === auth()->id();
    $roleMeta = [
        'siswa' => ['label' => 'Siswa', 'icon' => 'graduation-cap', 'desc' => 'Dapat membuat dan memantau pengaduan.'],
        'guru_bk' => ['label' => 'Guru BK', 'icon' => 'user-check', 'desc' => 'Menangani pengaduan dan berkomunikasi dengan pelapor.'],
        'admin' => ['label' => 'Administrator', 'icon' => 'shield', 'desc' => 'Mengelola seluruh data dan pengaturan sistem.'],
    ];
@endphp

@section('content')
    <x-page-header title="Edit Pengguna" :subtitle="'Perbarui akun '.$user->name.' dan hak aksesnya.'">
        <a href="{{ route('admin.users.index') }}" class="btn-secondary">
            <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali
        </a>
    </x-page-header>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="space-y-6">
            <div class="card overflow-hidden">
                <div class="h-20 bg-gradient-to-r from-brand-700 via-brand-600 to-blue-500"></div>
                <div class="px-5 pb-5 text-center">
                    <div class="-mt-9 flex justify-center">
                        @if ($user->avatar)
                            <img src="{{ asset('storage/'.$user->avatar) }}" alt="{{ $user->name }}" class="h-18 w-18 rounded-2xl border-4 border-white object-cover shadow-lg">
                        @else
                            <span class="flex h-[72px] w-[72px] items-center justify-center rounded-2xl border-4 border-white bg-gradient-to-br from-brand-600 to-blue-400 text-xl font-extrabold text-white shadow-lg">{{ $user->initials() }}</span>
                        @endif
                    </div>
                    <h3 class="mt-3 text-base font-bold text-slate-900">{{ $user->name }}</h3>
                    <p class="text-xs text-slate-500">{{ $user->email }}</p>
                    <span class="badge mt-2 {{ $roleMeta[$user->role]['class'] ?? 'bg-slate-100 text-slate-600 ring-slate-200' }}">
                        <i data-lucide="{{ $roleMeta[$user->role]['icon'] ?? 'user' }}" class="h-3 w-3"></i> {{ $user->roleLabel() }}
                    </span>

                    <div class="mt-4 space-y-2 border-t border-slate-100 pt-4 text-left">
                        <div class="flex items-center justify-between rounded-xl bg-slate-50 p-2.5 text-[11px]">
                            <span class="text-slate-400">Status akun</span>
                            <span class="font-bold {{ $user->is_active ? 'text-emerald-600' : 'text-red-600' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </div>
                        <div class="flex items-center justify-between rounded-xl bg-slate-50 p-2.5 text-[11px]">
                            <span class="text-slate-400">Terdaftar</span>
                            <span class="font-semibold text-slate-600">{{ $user->created_at->format('d/m/Y') }}</span>
                        </div>
                        @if ($user->isSiswa())
                            <div class="flex items-center justify-between rounded-xl bg-slate-50 p-2.5 text-[11px]">
                                <span class="text-slate-400">NIS / Kelas</span>
                                <span class="font-semibold text-slate-600">{{ $user->siswa?->nis ?? '-' }} • {{ $user->siswa?->kelas ?? '-' }}</span>
                            </div>
                        @elseif ($user->isGuruBk())
                            <div class="flex items-center justify-between rounded-xl bg-slate-50 p-2.5 text-[11px]">
                                <span class="text-slate-400">NIP / Jabatan</span>
                                <span class="font-semibold text-slate-600">{{ $user->guruBk?->nip ?? '-' }} • {{ $user->guruBk?->jabatan ?? '-' }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4">
                <div class="flex items-center gap-2 text-xs font-bold text-amber-800"><i data-lucide="shield-alert" class="h-4 w-4"></i> Perubahan hak akses</div>
                <p class="mt-1 text-[11px] leading-relaxed text-amber-700">
                    Mengubah role akan menyesuaikan akses pengguna secara langsung. Profil siswa atau Guru BK akan dibuat otomatis bila belum ada.
                </p>
            </div>
        </div>

        <div class="xl:col-span-2">
            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="card">
                @csrf
                @method('PUT')

                <div class="card-header">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600"><i data-lucide="user-round-pen" class="h-5 w-5"></i></span>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Informasi Akun</h3>
                            <p class="text-xs text-slate-500">Perbarui data login dan level akses.</p>
                        </div>
                    </div>
                    @if ($isSelf)
                        <span class="badge bg-brand-50 text-brand-700 ring-brand-600/20"><i data-lucide="user-round-check" class="h-3 w-3"></i> Akun Anda</span>
                    @endif
                </div>

                <div class="card-body space-y-5">
                    @if ($isSelf)
                        <div class="rounded-2xl border border-brand-200 bg-brand-50/60 p-4 text-xs leading-relaxed text-brand-800">
                            <span class="flex items-center gap-1.5 font-bold"><i data-lucide="info" class="h-4 w-4"></i> Anda sedang mengedit akun sendiri.</span>
                            <p class="mt-1 text-brand-700">Role akun yang sedang digunakan tidak dapat diubah, dan akun ini selalu tetap aktif.</p>
                        </div>
                    @endif

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="label">Nama lengkap <span class="text-red-500">*</span></label>
                            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="100" class="input @error('name') input-error @enderror">
                            @error('name')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="label">Alamat email <span class="text-red-500">*</span></label>
                            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="150" class="input @error('email') input-error @enderror">
                            @error('email')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="role" class="label">Role pengguna <span class="text-red-500">*</span></label>
                            <select id="role" name="role" required class="input @error('role') input-error @enderror" @disabled($isSelf)>
                                @foreach ($roleMeta as $key => $meta)
                                    <option value="{{ $key }}" @selected(old('role', $user->role) === $key)>{{ $meta['label'] }}</option>
                                @endforeach
                            </select>
                            @if ($isSelf)
                                <input type="hidden" name="role" value="{{ $user->role }}">
                            @endif
                            @error('role')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="phone" class="label">Nomor telepon</label>
                            <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" maxlength="30" class="input @error('phone') input-error @enderror" placeholder="08xxxxxxxxxx">
                            @error('phone')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="password" class="label">Kata sandi baru</label>
                            <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" class="input @error('password') input-error @enderror" placeholder="Kosongkan jika tidak diubah">
                            @error('password')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="label">Konfirmasi kata sandi</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" class="input" placeholder="Ulangi kata sandi baru">
                        </div>
                    </div>

                    <label class="flex cursor-pointer items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-slate-50/60 px-4 py-3 {{ $isSelf ? 'opacity-60' : '' }}">
                        <span>
                            <span class="block text-sm font-semibold text-slate-700">Status akun aktif</span>
                            <span class="block text-[11px] text-slate-400">{{ $isSelf ? 'Akun Anda selalu aktif.' : 'Jika dinonaktifkan, pengguna tidak dapat masuk ke aplikasi.' }}</span>
                        </span>
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active)) @disabled($isSelf) class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    </label>

                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-end">
                        <a href="{{ route('admin.users.index') }}" class="btn-secondary">Batal</a>
                        <button type="submit" class="btn-primary"><i data-lucide="save" class="h-4 w-4"></i> Simpan Perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
