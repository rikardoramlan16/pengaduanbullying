@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('content')
    <x-page-header title="Profil Saya" subtitle="Kelola informasi akun dan keamanan Anda." />

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="space-y-6">
            <div class="card overflow-hidden">
                <div class="h-24 bg-gradient-to-r from-brand-700 via-brand-600 to-blue-500"></div>
                <div class="px-5 pb-5 text-center">
                    <div class="-mt-10 flex justify-center">
                        @if ($user->avatar)
                            <img src="{{ asset('storage/'.$user->avatar) }}" alt="{{ $user->name }}" class="h-20 w-20 rounded-2xl border-4 border-white object-cover shadow-lg">
                        @else
                            <span class="flex h-20 w-20 items-center justify-center rounded-2xl border-4 border-white bg-gradient-to-br from-brand-600 to-blue-400 text-2xl font-extrabold text-white shadow-lg">{{ $user->initials() }}</span>
                        @endif
                    </div>
                    <h3 class="mt-3 text-base font-bold text-slate-900">{{ $user->name }}</h3>
                    <p class="text-xs text-slate-500">{{ $user->email }}</p>
                    <span class="badge mt-2 bg-brand-50 text-brand-700 ring-brand-600/20"><i data-lucide="shield-user" class="h-3 w-3"></i> {{ $user->roleLabel() }}</span>

                    <div class="mt-4 grid grid-cols-2 gap-2 border-t border-slate-100 pt-4 text-left">
                        <div class="rounded-xl bg-slate-50 p-2.5">
                            <p class="text-[9px] font-semibold uppercase tracking-wide text-slate-400">Status Akun</p>
                            <p class="mt-0.5 flex items-center gap-1 text-[11px] font-bold {{ $user->is_active ? 'text-emerald-600' : 'text-red-600' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $user->is_active ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </p>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-2.5">
                            <p class="text-[9px] font-semibold uppercase tracking-wide text-slate-400">Terdaftar</p>
                            <p class="mt-0.5 text-[11px] font-bold text-slate-600">{{ $user->created_at->format('d/m/Y') }}</p>
                        </div>
                    </div>

                    @if ($user->isSiswa())
                        <div class="mt-3 rounded-xl bg-slate-50 p-3 text-left text-[11px]">
                            <div class="flex justify-between gap-2"><span class="text-slate-400">NIS</span><span class="font-semibold text-slate-600">{{ $user->siswa?->nis ?? '-' }}</span></div>
                            <div class="mt-1 flex justify-between gap-2"><span class="text-slate-400">Kelas</span><span class="font-semibold text-slate-600">{{ $user->siswa?->kelas ?? '-' }}</span></div>
                        </div>
                    @elseif ($user->isGuruBk())
                        <div class="mt-3 rounded-xl bg-slate-50 p-3 text-left text-[11px]">
                            <div class="flex justify-between gap-2"><span class="text-slate-400">NIP</span><span class="font-semibold text-slate-600">{{ $user->guruBk?->nip ?? '-' }}</span></div>
                            <div class="mt-1 flex justify-between gap-2"><span class="text-slate-400">Jabatan</span><span class="font-semibold text-slate-600">{{ $user->guruBk?->jabatan ?? '-' }}</span></div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card p-5">
                <div class="flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><i data-lucide="shield-check" class="h-5 w-5"></i></span>
                    <h3 class="text-sm font-bold text-slate-900">Keamanan Akun</h3>
                </div>
                <ul class="mt-3 space-y-2 text-[11px] leading-relaxed text-slate-500">
                    <li class="flex gap-2"><i data-lucide="check" class="mt-0.5 h-3 w-3 shrink-0 text-emerald-500"></i> Kata sandi disimpan dengan enkripsi.</li>
                    <li class="flex gap-2"><i data-lucide="check" class="mt-0.5 h-3 w-3 shrink-0 text-emerald-500"></i> Jangan bagikan kata sandi kepada siapa pun.</li>
                    <li class="flex gap-2"><i data-lucide="check" class="mt-0.5 h-3 w-3 shrink-0 text-emerald-500"></i> Keluar dari perangkat bersama setelah digunakan.</li>
                </ul>
            </div>
        </div>

        <div class="space-y-6 xl:col-span-2">
            <div class="card">
                <div class="card-header">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600"><i data-lucide="user-round-pen" class="h-5 w-5"></i></span>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Informasi Profil</h3>
                            <p class="text-xs text-slate-500">Perbarui data diri Anda.</p>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data" class="card-body space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-slate-50/60 p-4 sm:flex-row sm:items-center">
                        @if ($user->avatar)
                            <img id="avatar-preview" src="{{ asset('storage/'.$user->avatar) }}" alt="" class="h-16 w-16 rounded-2xl object-cover ring-2 ring-white">
                        @else
                            <span id="avatar-preview" class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-600 to-blue-400 text-xl font-bold text-white">{{ $user->initials() }}</span>
                        @endif
                        <div class="flex-1">
                            <label for="avatar" class="label">Foto profil <span class="font-normal text-slate-400">(opsional)</span></label>
                            <input id="avatar" name="avatar" type="file" accept=".jpg,.jpeg,.png,.webp" class="block w-full cursor-pointer rounded-xl border border-slate-200 bg-white p-2 text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-brand-700">
                            <p class="hint"><i data-lucide="info" class="h-3.5 w-3.5"></i>JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                            @error('avatar')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                    </div>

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
                            <label for="phone" class="label">Nomor telepon</label>
                            <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" maxlength="30" class="input @error('phone') input-error @enderror" placeholder="08xxxxxxxxxx">
                            @error('phone')<p class="error-text">{{ $message }}</p>@enderror
                        </div>

                        @if ($user->isSiswa())
                            <div>
                                <label for="nis" class="label">NIS</label>
                                <input id="nis" name="nis" type="text" value="{{ old('nis', $user->siswa?->nis) }}" maxlength="30" class="input @error('nis') input-error @enderror">
                                @error('nis')<p class="error-text">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="kelas" class="label">Kelas</label>
                                <input id="kelas" name="kelas" type="text" value="{{ old('kelas', $user->siswa?->kelas) }}" maxlength="50" class="input" placeholder="Contoh: 8A">
                                @error('kelas')<p class="error-text">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="jenis_kelamin" class="label">Jenis kelamin</label>
                                <select id="jenis_kelamin" name="jenis_kelamin" class="input">
                                    <option value="">Pilih</option>
                                    <option value="L" @selected(old('jenis_kelamin', $user->siswa?->jenis_kelamin) === 'L')>Laki-laki</option>
                                    <option value="P" @selected(old('jenis_kelamin', $user->siswa?->jenis_kelamin) === 'P')>Perempuan</option>
                                </select>
                                @error('jenis_kelamin')<p class="error-text">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="tanggal_lahir" class="label">Tanggal lahir</label>
                                <input id="tanggal_lahir" name="tanggal_lahir" type="date" value="{{ old('tanggal_lahir', $user->siswa?->tanggal_lahir?->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" class="input">
                                @error('tanggal_lahir')<p class="error-text">{{ $message }}</p>@enderror
                            </div>
                            <div class="sm:col-span-2">
                                <label for="alamat" class="label">Alamat</label>
                                <textarea id="alamat" name="alamat" rows="2" maxlength="500" class="input resize-y">{{ old('alamat', $user->siswa?->alamat) }}</textarea>
                                @error('alamat')<p class="error-text">{{ $message }}</p>@enderror
                            </div>
                        @elseif ($user->isGuruBk())
                            <div>
                                <label for="nip" class="label">NIP</label>
                                <input id="nip" name="nip" type="text" value="{{ old('nip', $user->guruBk?->nip) }}" maxlength="30" class="input">
                                @error('nip')<p class="error-text">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="jabatan" class="label">Jabatan</label>
                                <input id="jabatan" name="jabatan" type="text" value="{{ old('jabatan', $user->guruBk?->jabatan) }}" maxlength="100" class="input" placeholder="Guru Bimbingan Konseling">
                                @error('jabatan')<p class="error-text">{{ $message }}</p>@enderror
                            </div>
                            <div class="sm:col-span-2">
                                <label for="alamat" class="label">Alamat</label>
                                <textarea id="alamat" name="alamat" rows="2" maxlength="500" class="input resize-y">{{ old('alamat', $user->guruBk?->alamat) }}</textarea>
                                @error('alamat')<p class="error-text">{{ $message }}</p>@enderror
                            </div>
                        @endif
                    </div>

                    <div class="flex justify-end border-t border-slate-100 pt-4">
                        <button type="submit" class="btn-primary"><i data-lucide="save" class="h-4 w-4"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600"><i data-lucide="key-round" class="h-5 w-5"></i></span>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Ubah Kata Sandi</h3>
                            <p class="text-xs text-slate-500">Gunakan kata sandi yang kuat dan unik.</p>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('profil.password') }}" class="card-body space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="current_password" class="label">Kata sandi saat ini <span class="text-red-500">*</span></label>
                        <input id="current_password" name="current_password" type="password" required autocomplete="current-password" class="input @error('current_password') input-error @enderror">
                        @error('current_password')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="password" class="label">Kata sandi baru <span class="text-red-500">*</span></label>
                            <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" class="input @error('password') input-error @enderror">
                            @error('password')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="label">Konfirmasi kata sandi <span class="text-red-500">*</span></label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" class="input">
                        </div>
                    </div>
                    <div class="flex justify-end border-t border-slate-100 pt-4">
                        <button type="submit" class="btn-primary"><i data-lucide="shield-check" class="h-4 w-4"></i> Perbarui Kata Sandi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const input = document.getElementById('avatar');
            input?.addEventListener('change', function () {
                const file = input.files && input.files[0];
                const preview = document.getElementById('avatar-preview');
                if (file && preview) {
                    const reader = new FileReader();
                    reader.onload = (event) => {
                        preview.outerHTML = '<img id="avatar-preview" src="' + event.target.result + '" alt="" class="h-16 w-16 rounded-2xl object-cover ring-2 ring-white">';
                    };
                    reader.readAsDataURL(file);
                }
            });
        });
    </script>
@endpush
