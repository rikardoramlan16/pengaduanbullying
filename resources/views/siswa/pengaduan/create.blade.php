@extends('layouts.app')

@section('title', 'Buat Pengaduan')
@section('page-title', 'Buat Pengaduan')

@section('content')
    <x-page-header title="Buat Pengaduan Bullying" subtitle="Sampaikan laporan dengan jelas dan aman. Identitas Anda akan dilindungi.">
        <a href="{{ route('pengaduan.index') }}" class="btn-secondary">
            <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali
        </a>
    </x-page-header>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <form method="POST" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                                <i data-lucide="file-pen-line" class="h-5 w-5"></i>
                            </span>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Informasi Kejadian</h3>
                                <p class="text-xs text-slate-500">Isi data sesuai kejadian yang Anda alami atau saksikan.</p>
                            </div>
                        </div>
                        <span class="badge bg-brand-50 text-brand-700 ring-brand-600/20">Langkah 1 dari 2</span>
                    </div>

                    <div class="card-body space-y-5">
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="kategori_id" class="label">Kategori bullying <span class="text-red-500">*</span></label>
                                <select id="kategori_id" name="kategori_id" required class="input @error('kategori_id') input-error @enderror">
                                    <option value="">Pilih kategori</option>
                                    @foreach ($kategori as $item)
                                        <option value="{{ $item->id }}" @selected(old('kategori_id') == $item->id)>{{ $item->nama }}</option>
                                    @endforeach
                                </select>
                                @error('kategori_id')<p class="error-text">{{ $message }}</p>@enderror
                                @if ($kategori->isEmpty())
                                    <p class="hint text-amber-600"><i data-lucide="alert-triangle" class="h-3.5 w-3.5"></i>Belum ada kategori aktif. Hubungi administrator.</p>
                                @endif
                            </div>

                            <div>
                                <label for="tanggal_kejadian" class="label">Tanggal kejadian <span class="text-red-500">*</span></label>
                                <input id="tanggal_kejadian" name="tanggal_kejadian" type="date" value="{{ old('tanggal_kejadian') }}" max="{{ now()->format('Y-m-d') }}" required
                                       class="input @error('tanggal_kejadian') input-error @enderror">
                                @error('tanggal_kejadian')<p class="error-text">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div>
                            <label for="lokasi" class="label">Lokasi kejadian <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <i data-lucide="map-pin" class="h-4 w-4"></i>
                                </span>
                                <input id="lokasi" name="lokasi" type="text" value="{{ old('lokasi') }}" required maxlength="150"
                                       class="input pl-10 @error('lokasi') input-error @enderror" placeholder="Contoh: Kantin sekolah, kelas 8A, lapangan belakang">
                            </div>
                            @error('lokasi')<p class="error-text">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="kronologi" class="label">Kronologi kejadian <span class="text-red-500">*</span></label>
                            <textarea id="kronologi" name="kronologi" rows="6" required minlength="30" maxlength="5000"
                                      class="input resize-y @error('kronologi') input-error @enderror"
                                      placeholder="Ceritakan secara kronologis: apa yang terjadi, kapan, siapa yang terlibat, dan bagaimana dampaknya bagi Anda...">{{ old('kronologi') }}</textarea>
                            <div class="mt-1.5 flex items-center justify-between">
                                <p class="hint m-0"><i data-lucide="info" class="h-3.5 w-3.5"></i>Minimal 30 karakter. Tulis sejelas mungkin.</p>
                                <span id="kronologi-count" class="text-[10px] font-medium text-slate-400">{{ strlen(old('kronologi', '')) }}/5000</span>
                            </div>
                            @error('kronologi')<p class="error-text">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="pihak_terlibat" class="label">Pihak yang terlibat <span class="font-normal text-slate-400">(opsional)</span></label>
                            <textarea id="pihak_terlibat" name="pihak_terlibat" rows="3" maxlength="1000"
                                      class="input resize-y @error('pihak_terlibat') input-error @enderror"
                                      placeholder="Nama atau deskripsi pihak yang terlibat, jika diketahui. Kosongkan jika tidak tahu.">{{ old('pihak_terlibat') }}</textarea>
                            @error('pihak_terlibat')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                                <i data-lucide="paperclip" class="h-5 w-5"></i>
                            </span>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Bukti Pendukung</h3>
                                <p class="text-xs text-slate-500">Opsional, dapat membantu proses pemeriksaan.</p>
                            </div>
                        </div>
                        <span class="badge bg-brand-50 text-brand-700 ring-brand-600/20">Langkah 2 dari 2</span>
                    </div>
                    <div class="card-body space-y-5">
                        <div class="rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/60 p-5 text-center transition hover:border-brand-300 hover:bg-brand-50/30">
                            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-brand-600 shadow-sm ring-1 ring-slate-200">
                                <i data-lucide="upload-cloud" class="h-6 w-6"></i>
                            </span>
                            <p class="mt-3 text-sm font-semibold text-slate-700">Pilih berkas bukti</p>
                            <p class="mt-1 text-xs text-slate-400">JPG, PNG, WEBP, PDF, DOC, atau DOCX. Maksimal 3 berkas, masing-masing 4 MB.</p>
                            <input id="bukti" name="bukti[]" type="file" multiple accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx"
                                   data-file-input="#bukti-list"
                                   class="mx-auto mt-4 block w-full max-w-sm cursor-pointer rounded-xl border border-slate-200 bg-white p-2 text-xs text-slate-500 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                            <p id="bukti-list" class="mt-2 text-[11px] font-medium text-slate-400">Belum ada berkas dipilih</p>
                            @error('bukti')<p class="error-text">{{ $message }}</p>@enderror
                            @error('bukti.*')<p class="error-text">{{ $message }}</p>@enderror
                        </div>

                        @if (($appSettings['anonymous_enabled'] ?? '1') === '1')
                            <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-slate-200 p-4 transition hover:border-brand-300 hover:bg-brand-50/30">
                                <input type="checkbox" name="is_anonymous" value="1" @checked(old('is_anonymous')) class="mt-0.5 h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                                <span>
                                    <span class="flex items-center gap-1.5 text-sm font-semibold text-slate-800">
                                        <i data-lucide="venetian-mask" class="h-4 w-4 text-slate-500"></i> Kirim sebagai laporan anonim
                                    </span>
                                    <span class="mt-0.5 block text-xs leading-relaxed text-slate-500">
                                        Identitas Anda tidak akan ditampilkan kepada Guru BK. Anda tetap dapat memantau status dan berkomunikasi melalui akun ini.
                                    </span>
                                </span>
                            </label>
                        @endif

                        <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-red-200 bg-red-50/50 p-4 transition hover:bg-red-50">
                            <input type="checkbox" name="is_urgent" value="1" @checked(old('is_urgent')) class="mt-0.5 h-4 w-4 rounded border-red-300 text-red-600 focus:ring-red-500">
                            <span>
                                <span class="flex items-center gap-1.5 text-sm font-semibold text-red-800">
                                    <i data-lucide="siren" class="h-4 w-4"></i> Saya dalam bahaya / butuh bantuan segera
                                </span>
                                <span class="mt-0.5 block text-xs leading-relaxed text-red-600">
                                    Centang jika ada ancaman langsung terhadap keselamatan. Laporan akan ditandai darurat dan diprioritaskan.
                                </span>
                            </span>
                        </label>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
                    <a href="{{ route('pengaduan.index') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary" @disabled($kategori->isEmpty())>
                        <i data-lucide="send" class="h-4 w-4"></i> Kirim Pengaduan
                    </button>
                </div>
            </form>
        </div>

        <div class="space-y-6">
            <div class="card overflow-hidden">
                <div class="bg-gradient-to-br from-brand-600 to-blue-500 p-5 text-white">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 ring-1 ring-white/20">
                        <i data-lucide="shield-check" class="h-5 w-5"></i>
                    </div>
                    <h3 class="mt-3 text-base font-bold">Laporan Anda Rahasia</h3>
                    <p class="mt-1 text-xs leading-relaxed text-blue-50">Data pengaduan hanya dapat diakses oleh Anda, Guru BK yang menangani, dan administrator untuk keperluan audit.</p>
                </div>
                <div class="space-y-3 p-5">
                    <div class="flex items-start gap-2.5">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-600"><i data-lucide="check" class="h-3.5 w-3.5"></i></span>
                        <p class="text-xs leading-relaxed text-slate-600"><span class="font-semibold text-slate-800">Identitas terlindungi.</span> Nama Anda disembunyikan dari Guru BK jika memilih anonim.</p>
                    </div>
                    <div class="flex items-start gap-2.5">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-600"><i data-lucide="check" class="h-3.5 w-3.5"></i></span>
                        <p class="text-xs leading-relaxed text-slate-600"><span class="font-semibold text-slate-800">Nomor pengaduan otomatis.</span> Gunakan nomor tersebut untuk memantau status.</p>
                    </div>
                    <div class="flex items-start gap-2.5">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-600"><i data-lucide="check" class="h-3.5 w-3.5"></i></span>
                        <p class="text-xs leading-relaxed text-slate-600"><span class="font-semibold text-slate-800">Notifikasi berkala.</span> Anda akan diberi tahu setiap perubahan status dan pesan baru.</p>
                    </div>
                </div>
            </div>

            <div class="card p-5">
                <div class="flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600"><i data-lucide="lightbulb" class="h-5 w-5"></i></span>
                    <h3 class="text-sm font-bold text-slate-900">Tips Menulis Laporan</h3>
                </div>
                <ul class="mt-3 space-y-2 text-xs leading-relaxed text-slate-500">
                    <li class="flex gap-2"><span class="text-brand-500">•</span> Tulis kejadian sesuai urutan waktu.</li>
                    <li class="flex gap-2"><span class="text-brand-500">•</span> Sebutkan lokasi dan waktu sejelas mungkin.</li>
                    <li class="flex gap-2"><span class="text-brand-500">•</span> Lampirkan bukti jika ada, tanpa membahayakan diri.</li>
                    <li class="flex gap-2"><span class="text-brand-500">•</span> Gunakan bahasa yang sopan dan faktual.</li>
                </ul>
            </div>

            <div class="rounded-2xl border border-red-200 bg-red-50 p-4">
                <div class="flex items-center gap-2 text-xs font-bold text-red-800"><i data-lucide="phone-call" class="h-4 w-4"></i> Dalam bahaya langsung?</div>
                <p class="mt-1 text-[11px] leading-relaxed text-red-600">
                    Segera hubungi Guru BK{{ ! empty($appSettings['urgent_hotline']) ? ' di '.$appSettings['urgent_hotline'] : '' }} atau orang dewasa terpercaya di sekolah. Jangan menunggu.
                </p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const textarea = document.getElementById('kronologi');
            const counter = document.getElementById('kronologi-count');
            if (textarea && counter) {
                const update = () => { counter.textContent = textarea.value.length + '/5000'; };
                textarea.addEventListener('input', update);
                update();
            }
        });
    </script>
@endpush
