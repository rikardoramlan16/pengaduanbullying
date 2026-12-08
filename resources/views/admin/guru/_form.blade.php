@php
    $isEdit = isset($guru) && $guru;
    $profile = $isEdit ? $guru->guruBk : null;
    $action = $isEdit ? route('admin.guru.update', $guru) : route('admin.guru.store');
@endphp

<form method="POST" action="{{ $action }}" class="space-y-6">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="card">
        <div class="card-header">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                    <i data-lucide="user-round" class="h-5 w-5"></i>
                </span>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Informasi Akun</h3>
                    <p class="text-xs text-slate-500">Data login Guru BK.</p>
                </div>
            </div>
            <span class="badge bg-sky-50 text-sky-700 ring-sky-600/20">Wajib diisi</span>
        </div>

        <div class="card-body grid gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="label">Nama lengkap <span class="text-red-500">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $guru->name ?? '') }}" required maxlength="100" class="input @error('name') input-error @enderror" placeholder="Nama lengkap Guru BK">
                @error('name')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="email" class="label">Alamat email <span class="text-red-500">*</span></label>
                <input id="email" name="email" type="email" value="{{ old('email', $guru->email ?? '') }}" required maxlength="150" class="input @error('email') input-error @enderror" placeholder="guru.bk@sekolah.sch.id">
                @error('email')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="phone" class="label">Nomor telepon</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $guru->phone ?? '') }}" maxlength="30" class="input @error('phone') input-error @enderror" placeholder="08xxxxxxxxxx">
                @error('phone')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password" class="label">Kata sandi {{ $isEdit ? '' : '*' }}</label>
                <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" class="input @error('password') input-error @enderror" placeholder="{{ $isEdit ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' }}" @required(! $isEdit)>
                @error('password')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password_confirmation" class="label">Konfirmasi kata sandi {{ $isEdit ? '' : '*' }}</label>
                <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" class="input" @required(! $isEdit)>
            </div>
            @if ($isEdit)
                <div class="flex items-end">
                    <label class="flex w-full cursor-pointer items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-2.5">
                        <span>
                            <span class="block text-sm font-semibold text-slate-700">Akun aktif</span>
                            <span class="block text-[11px] text-slate-400">Guru BK dapat masuk dan menangani laporan.</span>
                        </span>
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $guru->is_active ?? true)) class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    </label>
                </div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                    <i data-lucide="briefcase-business" class="h-5 w-5"></i>
                </span>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Data Kepegawaian</h3>
                    <p class="text-xs text-slate-500">Informasi jabatan dan kontak Guru BK.</p>
                </div>
            </div>
            <span class="badge bg-slate-100 text-slate-600 ring-slate-200">Opsional</span>
        </div>

        <div class="card-body grid gap-5 sm:grid-cols-2">
            <div>
                <label for="nip" class="label">NIP</label>
                <input id="nip" name="nip" type="text" value="{{ old('nip', $profile?->nip) }}" maxlength="30" class="input @error('nip') input-error @enderror" placeholder="Nomor induk pegawai">
                @error('nip')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="jabatan" class="label">Jabatan</label>
                <input id="jabatan" name="jabatan" type="text" value="{{ old('jabatan', $profile?->jabatan) }}" maxlength="100" class="input @error('jabatan') input-error @enderror" placeholder="Guru Bimbingan Konseling">
                @error('jabatan')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label for="alamat" class="label">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3" maxlength="500" class="input resize-y @error('alamat') input-error @enderror" placeholder="Alamat tempat tinggal">{{ old('alamat', $profile?->alamat) }}</textarea>
                @error('alamat')<p class="error-text">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('admin.guru.index') }}" class="btn-secondary">Batal</a>
        <button type="submit" class="btn-primary">
            <i data-lucide="save" class="h-4 w-4"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Guru BK' }}
        </button>
    </div>
</form>
