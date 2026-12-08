@extends('layouts.app')

@section('title', 'Detail Pengaduan')
@section('page-title', 'Detail Pengaduan')

@php
    $statusKeys = array_keys(\App\Models\Pengaduan::statusOptions());
    $currentIndex = array_search($pengaduan->status, $statusKeys, true);
    $currentIndex = $currentIndex === false ? 0 : $currentIndex;
    $isAnon = $pengaduan->is_anonymous;
@endphp

@section('content')
    <x-page-header title="Detail Pengaduan" :subtitle="'Nomor '.$pengaduan->nomor_pengaduan">
        <a href="{{ route('admin.pengaduan.index') }}" class="btn-secondary">
            <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali
        </a>
    </x-page-header>

    <div class="relative mb-6 overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-brand-900 to-brand-700 p-6 text-white shadow-xl shadow-slate-900/10">
        <div class="absolute inset-0 bg-grid opacity-30"></div>
        <div class="relative flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-xl">
                <div class="flex flex-wrap items-center gap-2">
                    <x-status-badge :status="$pengaduan->status" class="!bg-white/10 !text-white !ring-white/25" />
                    @if ($isAnon)
                        <span class="badge bg-white/10 text-white ring-white/25"><i data-lucide="venetian-mask" class="h-3 w-3"></i> Anonim</span>
                    @endif
                    @if ($pengaduan->is_urgent)
                        <span class="badge animate-pulse bg-red-500 text-white ring-red-400"><i data-lucide="siren" class="h-3 w-3"></i> Darurat</span>
                    @endif
                </div>
                <h2 class="mt-3 text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $pengaduan->nomor_pengaduan }}</h2>
                <p class="mt-1 text-xs text-blue-100">Dikirim {{ $pengaduan->created_at->locale('id')->translatedFormat('d F Y, H:i') }} WIB • {{ $pengaduan->kategori?->nama }}</p>
                <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-blue-100">
                    <span class="flex items-center gap-1.5"><i data-lucide="user-round" class="h-3.5 w-3.5"></i> Pelapor: <span class="font-bold text-white">{{ $pengaduan->pelaporLabel(auth()->user()) }}</span></span>
                    <span class="text-blue-300">•</span>
                    <span class="flex items-center gap-1.5"><i data-lucide="user-check" class="h-3.5 w-3.5"></i> Ditangani: <span class="font-bold text-white">{{ $pengaduan->assignedGuru?->name ?? 'Belum ditugaskan' }}</span></span>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                <div class="rounded-2xl bg-white/10 p-3.5 ring-1 ring-white/15 backdrop-blur">
                    <p class="text-[10px] font-semibold uppercase tracking-wide text-blue-100">Kejadian</p>
                    <p class="mt-1 text-xs font-bold">{{ $pengaduan->tanggal_kejadian?->format('d/m/Y') }}</p>
                </div>
                <div class="rounded-2xl bg-white/10 p-3.5 ring-1 ring-white/15 backdrop-blur">
                    <p class="text-[10px] font-semibold uppercase tracking-wide text-blue-100">Lokasi</p>
                    <p class="mt-1 truncate text-xs font-bold" title="{{ $pengaduan->lokasi }}">{{ $pengaduan->lokasi }}</p>
                </div>
                <div class="col-span-2 rounded-2xl bg-white/10 p-3.5 ring-1 ring-white/15 backdrop-blur sm:col-span-1">
                    <p class="text-[10px] font-semibold uppercase tracking-wide text-blue-100">Bukti</p>
                    <p class="mt-1 text-xs font-bold">{{ $pengaduan->bukti->count() }} berkas</p>
                </div>
            </div>
        </div>
    </div>

    @if ($pengaduan->is_urgent && ! $pengaduan->isSelesai())
        <div class="mb-6 flex flex-col gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-3">
                <span class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-red-100 text-red-600"><i data-lucide="siren" class="h-5 w-5"></i></span>
                <div>
                    <p class="text-sm font-bold text-red-800">Laporan Darurat — Prioritaskan</p>
                    <p class="text-xs text-red-600">Pelapor menandai adanya bahaya langsung. Pastikan Guru BK segera melakukan pemeriksaan.</p>
                </div>
            </div>
            <span class="badge shrink-0 bg-red-600 text-white ring-red-500">Butuh respon cepat</span>
        </div>
    @endif

    @if ($isAnon)
        <div class="mb-6 flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-600"><i data-lucide="eye-off" class="h-5 w-5"></i></span>
            <div>
                <p class="text-sm font-bold text-amber-800">Laporan anonim — akses identitas terbatas</p>
                <p class="text-xs leading-relaxed text-amber-700">Sebagai administrator, Anda dapat melihat identitas pelapor untuk keperluan audit. Jangan membagikan identitas ini kepada pihak yang tidak berkepentingan.</p>
            </div>
        </div>
    @endif

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <div class="card">
                <div class="card-header">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600"><i data-lucide="file-text" class="h-5 w-5"></i></span>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Informasi Laporan</h3>
                            <p class="text-xs text-slate-500">Rincian pengaduan yang diterima.</p>
                        </div>
                    </div>
                </div>
                <div class="card-body grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Kategori</p>
                        <p class="mt-1 text-sm font-semibold text-slate-800">{{ $pengaduan->kategori?->nama ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Tanggal Kejadian</p>
                        <p class="mt-1 text-sm font-semibold text-slate-800">{{ $pengaduan->tanggal_kejadian?->locale('id')->translatedFormat('d F Y') }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Status Saat Ini</p>
                        <div class="mt-1"><x-status-badge :status="$pengaduan->status" /></div>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Lokasi Kejadian</p>
                        <p class="mt-1 flex items-start gap-1.5 text-sm font-semibold text-slate-800"><i data-lucide="map-pin" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-400"></i>{{ $pengaduan->lokasi }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Terakhir Diperbarui</p>
                        <p class="mt-1 text-sm font-semibold text-slate-800">{{ $pengaduan->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Selesai Pada</p>
                        <p class="mt-1 text-sm font-semibold text-slate-800">{{ $pengaduan->selesai_at?->format('d/m/Y H:i') ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600"><i data-lucide="align-left" class="h-5 w-5"></i></span>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Kronologi Kejadian</h3>
                            <p class="text-xs text-slate-500">Uraian peristiwa dari pelapor.</p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <p class="whitespace-pre-line text-sm leading-7 text-slate-600">{{ $pengaduan->kronologi }}</p>
                    @if ($pengaduan->pihak_terlibat)
                        <div class="mt-5 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <p class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wide text-slate-500"><i data-lucide="users" class="h-3.5 w-3.5"></i> Pihak yang Terlibat</p>
                            <p class="mt-1.5 whitespace-pre-line text-xs leading-relaxed text-slate-600">{{ $pengaduan->pihak_terlibat }}</p>
                        </div>
                    @endif
                </div>
            </div>

            @if ($pengaduan->bukti->isNotEmpty())
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-600"><i data-lucide="paperclip" class="h-5 w-5"></i></span>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Bukti Pendukung</h3>
                                <p class="text-xs text-slate-500">{{ $pengaduan->bukti->count() }} berkas dilampirkan pelapor.</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body grid gap-3 sm:grid-cols-2">
                        @foreach ($pengaduan->bukti as $file)
                            <a href="{{ route('berkas.show', [$pengaduan, $file]) }}" target="_blank" class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/60 p-3 transition hover:border-brand-300 hover:bg-brand-50/40">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-brand-600 shadow-sm ring-1 ring-slate-200"><i data-lucide="{{ $file->isImage() ? 'image' : 'file-text' }}" class="h-5 w-5"></i></span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-xs font-semibold text-slate-700">{{ $file->nama_file }}</span>
                                    <span class="block text-[10px] text-slate-400">{{ $file->ukuranLabel() }}</span>
                                </span>
                                <i data-lucide="external-link" class="h-4 w-4 shrink-0 text-slate-400"></i>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-bold text-slate-900">Riwayat Penanganan</h3>
                    <span class="badge bg-slate-100 text-slate-600 ring-slate-200">{{ $pengaduan->penanganan->count() }} catatan</span>
                </div>
                <div class="card-body">
                    @forelse ($pengaduan->penanganan as $handling)
                        <div class="relative border-l border-slate-200 pb-5 pl-5 last:pb-0">
                            <span class="timeline-dot"></span>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="badge bg-emerald-50 text-emerald-700 ring-emerald-600/20"><i data-lucide="check" class="h-3 w-3"></i> {{ $handling->tindakan }}</span>
                                <span class="text-[10px] font-medium text-slate-400">{{ $handling->tanggal?->locale('id')->translatedFormat('d F Y') }}</span>
                            </div>
                            <p class="mt-2 whitespace-pre-line text-xs leading-relaxed text-slate-600">{{ $handling->catatan }}</p>
                            <p class="mt-2 flex items-center gap-1 text-[10px] text-slate-400"><i data-lucide="user-round" class="h-3 w-3"></i> {{ $handling->guru?->name }} • {{ $handling->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    @empty
                        <x-empty-state icon="clipboard-list" title="Belum ada catatan penanganan" description="Catatan akan muncul setelah Guru BK melakukan pemeriksaan." />
                    @endforelse
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-bold text-slate-900">Penugasan Guru BK</h3>
                    <i data-lucide="user-cog" class="h-4 w-4 text-slate-400"></i>
                </div>
                <form method="POST" action="{{ route('admin.pengaduan.assign', $pengaduan) }}" class="card-body space-y-3">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="assigned_guru_id" class="label">Guru BK penanggung jawab</label>
                        <select id="assigned_guru_id" name="assigned_guru_id" class="input">
                            <option value="">Belum ditugaskan</option>
                            @foreach ($guru as $item)
                                <option value="{{ $item->id }}" @selected((string) old('assigned_guru_id', $pengaduan->assigned_guru_id) === (string) $item->id)>{{ $item->name }}</option>
                            @endforeach
                        </select>
                        @error('assigned_guru_id')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="btn-primary w-full"><i data-lucide="save" class="h-4 w-4"></i> Simpan Penugasan</button>
                    @if ($pengaduan->assignedGuru)
                        <p class="hint"><i data-lucide="info" class="h-3.5 w-3.5"></i>Guru BK akan menerima notifikasi penugasan.</p>
                    @endif
                </form>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-bold text-slate-900">Perbarui Status</h3>
                    <i data-lucide="refresh-cw" class="h-4 w-4 text-slate-400"></i>
                </div>
                <form method="POST" action="{{ route('admin.pengaduan.status', $pengaduan) }}" class="card-body space-y-3">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="status" class="label">Status pengaduan</label>
                        <select id="status" name="status" required class="input">
                            @foreach (\App\Models\Pengaduan::statusOptions() as $key => $label)
                                <option value="{{ $key }}" @selected(old('status', $pengaduan->status) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="status-catatan" class="label">Catatan perubahan <span class="font-normal text-slate-400">(opsional)</span></label>
                        <textarea id="status-catatan" name="catatan" rows="3" maxlength="1000" class="input resize-y" placeholder="Alasan atau keterangan perubahan status..."></textarea>
                    </div>
                    <button type="submit" class="btn-primary w-full"><i data-lucide="check" class="h-4 w-4"></i> Simpan Status</button>
                    <p class="hint"><i data-lucide="bell" class="h-3.5 w-3.5"></i>Pelapor dan Guru BK akan menerima notifikasi.</p>
                </form>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-bold text-slate-900">Progres Penanganan</h3>
                    <span class="text-[10px] font-semibold text-slate-400">{{ $currentIndex + 1 }}/{{ count($statusKeys) }}</span>
                </div>
                <div class="card-body space-y-0">
                    @foreach ($statusKeys as $index => $key)
                        @php $isDone = $index < $currentIndex; $isCurrent = $index === $currentIndex; @endphp
                        <div class="flex gap-3 {{ $loop->last ? '' : 'pb-4' }}">
                            <div class="flex flex-col items-center">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-[10px] font-bold ring-4 {{ $isDone ? 'bg-emerald-500 text-white ring-emerald-50' : ($isCurrent ? 'bg-brand-600 text-white ring-brand-100' : 'bg-slate-100 text-slate-400 ring-slate-50') }}">
                                    @if ($isDone)<i data-lucide="check" class="h-3 w-3"></i>@else{{ $index + 1 }}@endif
                                </span>
                                @if (! $loop->last)<span class="mt-1 h-full w-0.5 {{ $isDone ? 'bg-emerald-200' : 'bg-slate-100' }}"></span>@endif
                            </div>
                            <p class="pt-1 text-xs font-semibold {{ $isCurrent ? 'text-brand-700' : ($isDone ? 'text-slate-600' : 'text-slate-400') }}">{{ \App\Models\Pengaduan::statusOptions()[$key] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-bold text-slate-900">Informasi Pelapor</h3>
                    <span class="badge {{ $isAnon ? 'bg-slate-100 text-slate-600 ring-slate-200' : 'bg-brand-50 text-brand-700 ring-brand-600/20' }}">
                        {{ $isAnon ? 'Anonim' : 'Teridentifikasi' }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-brand-600 to-blue-400 text-xs font-bold text-white">{{ $pengaduan->user?->initials() ?? '?' }}</span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-slate-800">{{ $pengaduan->user?->name ?? 'Tidak diketahui' }}</p>
                            <p class="text-[11px] text-slate-500">{{ $pengaduan->user?->siswa?->kelas ? 'Kelas '.$pengaduan->user->siswa->kelas : 'Siswa' }}</p>
                        </div>
                    </div>
                    <dl class="mt-4 space-y-2 text-xs">
                        <div class="flex justify-between gap-2"><dt class="text-slate-400">NIS</dt><dd class="font-medium text-slate-600">{{ $pengaduan->user?->siswa?->nis ?? '-' }}</dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-slate-400">Email</dt><dd class="max-w-[180px] truncate font-medium text-slate-600">{{ $pengaduan->user?->email ?? '-' }}</dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-slate-400">Telepon</dt><dd class="font-medium text-slate-600">{{ $pengaduan->user?->phone ?? '-' }}</dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-slate-400">Status akun</dt><dd class="font-semibold {{ $pengaduan->user?->is_active ? 'text-emerald-600' : 'text-red-600' }}">{{ $pengaduan->user?->is_active ? 'Aktif' : 'Nonaktif' }}</dd></div>
                    </dl>
                    @if ($isAnon)
                        <div class="mt-3 rounded-xl bg-amber-50 p-3 text-[10px] leading-relaxed text-amber-700">
                            <i data-lucide="shield-alert" class="mr-1 inline h-3 w-3"></i>
                            Identitas pelapor hanya untuk keperluan audit administrator. Guru BK tetap melihat laporan ini sebagai anonim.
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-bold text-slate-900">Riwayat Status</h3>
                </div>
                <div class="card-body">
                    @forelse ($pengaduan->riwayatStatus as $history)
                        <div class="relative border-l border-slate-200 pb-4 pl-5 last:pb-0">
                            <span class="timeline-dot"></span>
                            <div class="flex flex-wrap items-center gap-1.5">
                                <x-status-badge :status="$history->status" />
                                <span class="text-[10px] text-slate-400">{{ $history->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            @if ($history->catatan)
                                <p class="mt-1.5 text-[11px] leading-relaxed text-slate-600">{{ $history->catatan }}</p>
                            @endif
                            <p class="mt-1 flex items-center gap-1 text-[10px] text-slate-400"><i data-lucide="user-round" class="h-3 w-3"></i>{{ $history->user?->name ?? 'Sistem' }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada riwayat status.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
