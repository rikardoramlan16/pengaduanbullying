@php
    $isEdit = isset($siswa) && $siswa;
    $profile = $isEdit ? $siswa->siswa : null;
    $action = $isEdit ? route('admin.siswa.update', $siswa) : route('admin.siswa.store');
@endphp

<form method="POST" action="{{ $action }}" class="space-y-6">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="card">
        <div class="card-header">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                    <i data-lucide="user-round" class="h-5 w-5"></i>
                </span>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Informasi Akun</h3>
                    <p class="text-xs text-slate-500">Data login yang digunakan siswa.</p>
                </div>
            </div>
            <span class="badge bg-brand-50 text-brand-700 ring-brand-600/20">Wajib diisi</span>
        </div>

        <div class="card-body grid gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="label">Nama lengkap <span class="text-red-500">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $siswa->name ?? '') }}" required maxlength="100" class="input @error('name') input-error @enderror" placeholder="Nama lengkap siswa">
                @error('name')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="email" class="label">Alamat email <span class="text-red-500">*</span></label>
                <input id="email" name="email" type="email" value="{{ old('email', $siswa->email ?? '') }}" required maxlength="150" class="input @error('email') input-error @enderror" placeholder="nama@sekolah.sch.id">
                @error('email')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="phone" class="label">Nomor telepon</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $siswa->phone ?? '') }}" maxlength="30" class="input @error('phone') input-error @enderror" placeholder="08xxxxxxxxxx">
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
            <div class="flex items-end">
                <label class="flex w-full cursor-pointer items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-2.5">
                    <span>
                        <span class="block text-sm font-semibold text-slate-700">Akun aktif</span>
                        <span class="block text-[11px] text-slate-400">Siswa dapat masuk dan mengirim pengaduan.</span>
                    </span>
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $siswa->is_active ?? true)) class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                </label>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                    <i data-lucide="graduation-cap" class="h-5 w-5"></i>
                </span>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Data Kesiswaan</h3>
                    <p class="text-xs text-slate-500">Pelengkap identitas siswa di sekolah.</p>
                </div>
            </div>
            <span class="badge bg-slate-100 text-slate-600 ring-slate-200">Opsional</span>
        </div>

        <div class="card-body grid gap-5 sm:grid-cols-2">
            <div>
                <label for="nis" class="label">NIS</label>
                <input id="nis" name="nis" type="text" value="{{ old('nis', $profile?->nis) }}" maxlength="30" class="input @error('nis') input-error @enderror" placeholder="Nomor induk siswa">
                @error('nis')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="kelas" class="label">Kelas</label>
                <input id="kelas" name="kelas" type="text" value="{{ old('kelas', $profile?->kelas) }}" maxlength="50" class="input @error('kelas') input-error @enderror" placeholder="Contoh: 8A">
                @error('kelas')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="jenis_kelamin" class="label">Jenis kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" class="input @error('jenis_kelamin') input-error @enderror">
                    <option value="">Pilih jenis kelamin</option>
                    <option value="L" @selected(old('jenis_kelamin', $profile?->jenis_kelamin) === 'L')>Laki-laki</option>
                    <option value="P" @selected(old('jenis_kelamin', $profile?->jenis_kelamin) === 'P')>Perempuan</option>
                </select>
                @error('jenis_kelamin')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="tanggal_lahir" class="label">Tanggal lahir</label>
                <input id="tanggal_lahir" name="tanggal_lahir" type="date" value="{{ old('tanggal_lahir', $profile?->tanggal_lahir?->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" class="input @error('tanggal_lahir') input-error @enderror">
                @error('tanggal_lahir')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label for="alamat" class="label">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3" maxlength="500" class="input resize-y @error('alamat') input-error @enderror" placeholder="Alamat tempat tinggal siswa">{{ old('alamat', $profile?->alamat) }}</textarea>
                @error('alamat')<p class="error-text">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('admin.siswa.index') }}" class="btn-secondary">Batal</a>
        <button type="submit" class="btn-primary">
            <i data-lucide="save" class="h-4 w-4"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Siswa' }}
        </button>
    </div>
</form>
