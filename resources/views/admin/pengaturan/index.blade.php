@extends('layouts.app')

@section('title', 'Pengaturan')
@section('page-title', 'Pengaturan Aplikasi')

@section('content')
    <x-page-header title="Pengaturan Aplikasi" subtitle="Atur identitas sekolah, kontak bantuan, dan kebijakan privasi pengaduan." />

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <form method="POST" action="{{ route('admin.pengaturan.update') }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600"><i data-lucide="school" class="h-5 w-5"></i></span>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Identitas Sekolah</h3>
                                <p class="text-xs text-slate-500">Tampil pada sidebar, judul, dan footer aplikasi.</p>
                            </div>
                        </div>
                        <span class="badge bg-brand-50 text-brand-700 ring-brand-600/20">Wajib</span>
                    </div>
                    <div class="card-body grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="school_name" class="label">Nama sekolah <span class="text-red-500">*</span></label>
                            <input id="school_name" name="school_name" type="text" value="{{ old('school_name', $settings['school_name']) }}" required maxlength="150" class="input @error('school_name') input-error @enderror" placeholder="SMA Negeri 1 Contoh">
                            @error('school_name')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="school_phone" class="label">Nomor telepon sekolah</label>
                            <input id="school_phone" name="school_phone" type="text" value="{{ old('school_phone', $settings['school_phone']) }}" maxlength="50" class="input @error('school_phone') input-error @enderror" placeholder="(021) 1234567">
                            @error('school_phone')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="school_email" class="label">Email sekolah</label>
                            <input id="school_email" name="school_email" type="email" value="{{ old('school_email', $settings['school_email']) }}" maxlength="150" class="input @error('school_email') input-error @enderror" placeholder="info@sekolah.sch.id">
                            @error('school_email')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="school_address" class="label">Alamat sekolah</label>
                            <textarea id="school_address" name="school_address" rows="2" maxlength="500" class="input resize-y @error('school_address') input-error @enderror" placeholder="Jl. Pendidikan No. 1, Kota Contoh">{{ old('school_address', $settings['school_address']) }}</textarea>
                            @error('school_address')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-600"><i data-lucide="message-square-text" class="h-5 w-5"></i></span>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Informasi Aplikasi</h3>
                                <p class="text-xs text-slate-500">Deskripsi singkat dan kontak bantuan darurat.</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body space-y-5">
                        <div>
                            <label for="app_description" class="label">Deskripsi aplikasi</label>
                            <textarea id="app_description" name="app_description" rows="3" maxlength="500" class="input resize-y @error('app_description') input-error @enderror" placeholder="Sistem pengaduan bullying sekolah yang aman dan rahasia.">{{ old('app_description', $settings['app_description']) }}</textarea>
                            <p class="hint"><i data-lucide="info" class="h-3.5 w-3.5"></i>Digunakan sebagai keterangan singkat pada halaman informasi.</p>
                            @error('app_description')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="urgent_hotline" class="label">Hotline darurat / bantuan</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400"><i data-lucide="phone-call" class="h-4 w-4"></i></span>
                                <input id="urgent_hotline" name="urgent_hotline" type="text" value="{{ old('urgent_hotline', $settings['urgent_hotline']) }}" maxlength="100" class="input pl-10 @error('urgent_hotline') input-error @enderror" placeholder="0812-3456-7890 (Guru BK)">
                            </div>
                            <p class="hint"><i data-lucide="siren" class="h-3.5 w-3.5"></i>Tampil pada panel bantuan siswa dan halaman pembuatan pengaduan.</p>
                            @error('urgent_hotline')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><i data-lucide="shield-check" class="h-5 w-5"></i></span>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Privasi & Keamanan</h3>
                                <p class="text-xs text-slate-500">Kebijakan perlindungan identitas pelapor.</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <label class="flex cursor-pointer items-start justify-between gap-4 rounded-2xl border border-slate-200 bg-slate-50/60 p-4">
                            <span class="flex items-start gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white text-brand-600 shadow-sm ring-1 ring-slate-200"><i data-lucide="venetian-mask" class="h-4 w-4"></i></span>
                                <span>
                                    <span class="block text-sm font-bold text-slate-800">Izinkan laporan anonim</span>
                                    <span class="mt-0.5 block text-[11px] leading-relaxed text-slate-500">Siswa dapat menyembunyikan identitas dari Guru BK. Administrator tetap dapat melihat identitas untuk audit.</span>
                                </span>
                            </span>
                            <input type="checkbox" name="anonymous_enabled" value="1" @checked(old('anonymous_enabled', ($settings['anonymous_enabled'] ?? '1') === '1')) class="mt-1 h-4 w-4 shrink-0 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                        </label>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
                    <a href="{{ route('admin.pengaturan.index') }}" class="btn-secondary">Batalkan Perubahan</a>
                    <button type="submit" class="btn-primary"><i data-lucide="save" class="h-4 w-4"></i> Simpan Pengaturan</button>
                </div>
            </form>
        </div>

        <div class="space-y-6">
            <div class="card overflow-hidden">
                <div class="bg-gradient-to-br from-brand-700 via-brand-600 to-blue-500 p-5 text-white">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 ring-1 ring-white/20"><i data-lucide="shield-check" class="h-5 w-5"></i></div>
                    <h3 class="mt-3 text-base font-bold">Pratinjau Identitas</h3>
                    <p class="mt-1 text-xs leading-relaxed text-blue-50">Tampilan nama sekolah pada sidebar aplikasi.</p>
                </div>
                <div class="p-5">
                    <div class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-brand-600 to-blue-400 text-white"><i data-lucide="shield-check" class="h-5 w-5"></i></span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-extrabold text-slate-900">{{ $settings['school_name'] ?: 'Nama Sekolah' }}</p>
                            <p class="text-[10px] font-medium text-slate-500">Sistem Pengaduan Bullying</p>
                        </div>
                    </div>
                    <dl class="mt-4 space-y-2 text-[11px]">
                        <div class="flex justify-between gap-3"><dt class="text-slate-400">Telepon</dt><dd class="text-right font-medium text-slate-600">{{ $settings['school_phone'] ?: '-' }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-slate-400">Email</dt><dd class="max-w-[180px] truncate text-right font-medium text-slate-600">{{ $settings['school_email'] ?: '-' }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-slate-400">Hotline</dt><dd class="text-right font-medium text-slate-600">{{ $settings['urgent_hotline'] ?: '-' }}</dd></div>
                    </dl>
                </div>
            </div>

            <div class="card p-5">
                <div class="flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600"><i data-lucide="lightbulb" class="h-5 w-5"></i></span>
                    <h3 class="text-sm font-bold text-slate-900">Catatan Penting</h3>
                </div>
                <ul class="mt-3 space-y-2 text-[11px] leading-relaxed text-slate-500">
                    <li class="flex gap-2"><span class="text-brand-500">•</span> Perubahan berlaku untuk seluruh pengguna setelah disimpan.</li>
                    <li class="flex gap-2"><span class="text-brand-500">•</span> Nonaktifkan laporan anonim hanya jika kebijakan sekolah mengizinkannya.</li>
                    <li class="flex gap-2"><span class="text-brand-500">•</span> Pastikan hotline darurat selalu aktif dan dapat dihubungi.</li>
                    <li class="flex gap-2"><span class="text-brand-500">•</span> Data pengaduan tetap rahasia dan hanya diakses pihak berwenang.</li>
                </ul>
            </div>

            <div class="rounded-2xl border border-blue-200 bg-blue-50 p-4">
                <div class="flex items-center gap-2 text-xs font-bold text-blue-800"><i data-lucide="database" class="h-4 w-4"></i> Penyimpanan Aman</div>
                <p class="mt-1 text-[11px] leading-relaxed text-blue-700">Kata sandi pengguna dienkripsi dan berkas bukti disimpan secara privat. Akses berkas hanya melalui autentikasi sesuai peran.</p>
            </div>
        </div>
    </div>
@endsection
