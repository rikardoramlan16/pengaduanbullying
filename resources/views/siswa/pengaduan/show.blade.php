@extends('layouts.app')

@section('title', 'Detail Pengaduan')
@section('page-title', 'Detail Pengaduan')

@php
    $statusKeys = array_keys(\App\Models\Pengaduan::statusOptions());
    $currentIndex = array_search($pengaduan->status, $statusKeys, true);
    $currentIndex = $currentIndex === false ? 0 : $currentIndex;
@endphp

@section('content')
    <x-page-header title="Detail Pengaduan" :subtitle="'Nomor '.$pengaduan->nomor_pengaduan">
        <button type="button" data-copy="{{ $pengaduan->nomor_pengaduan }}" class="btn-secondary">
            <i data-lucide="copy" class="h-4 w-4"></i> Salin Nomor
        </button>
        <a href="{{ route('pengaduan.index') }}" class="btn-secondary">
            <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali
        </a>
    </x-page-header>

    <div class="relative mb-6 overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-brand-900 to-brand-700 p-6 text-white shadow-xl shadow-slate-900/10">
        <div class="absolute inset-0 bg-grid opacity-30"></div>
        <div class="relative flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <x-status-badge :status="$pengaduan->status" class="!bg-white/10 !text-white !ring-white/25" />
                    @if ($pengaduan->is_anonymous)
                        <span class="badge bg-white/10 text-white ring-white/25"><i data-lucide="venetian-mask" class="h-3 w-3"></i> Anonim</span>
                    @endif
                    @if ($pengaduan->is_urgent)
                        <span class="badge animate-pulse bg-red-500 text-white ring-red-400"><i data-lucide="siren" class="h-3 w-3"></i> Darurat</span>
                    @endif
                </div>
                <h2 class="mt-3 text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $pengaduan->nomor_pengaduan }}</h2>
                <p class="mt-1 text-xs text-blue-100">Dikirim {{ $pengaduan->created_at->locale('id')->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                <div class="rounded-2xl bg-white/10 p-3.5 ring-1 ring-white/15 backdrop-blur">
                    <p class="text-[10px] font-semibold uppercase tracking-wide text-blue-100">Kategori</p>
                    <p class="mt-1 text-xs font-bold">{{ $pengaduan->kategori?->nama ?? '-' }}</p>
                </div>
                <div class="rounded-2xl bg-white/10 p-3.5 ring-1 ring-white/15 backdrop-blur">
                    <p class="text-[10px] font-semibold uppercase tracking-wide text-blue-100">Kejadian</p>
                    <p class="mt-1 text-xs font-bold">{{ $pengaduan->tanggal_kejadian?->format('d/m/Y') }}</p>
                </div>
                <div class="col-span-2 rounded-2xl bg-white/10 p-3.5 ring-1 ring-white/15 backdrop-blur sm:col-span-1">
                    <p class="text-[10px] font-semibold uppercase tracking-wide text-blue-100">Guru BK</p>
                    <p class="mt-1 truncate text-xs font-bold">{{ $pengaduan->assignedGuru?->name ?? 'Belum ditugaskan' }}</p>
                </div>
            </div>
        </div>
    </div>

    @if ($pengaduan->is_urgent && ! $pengaduan->isSelesai())
        <div class="mb-6 flex flex-col gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-red-100 text-red-600"><i data-lucide="siren" class="h-5 w-5"></i></span>
                <div>
                    <p class="text-sm font-bold text-red-800">Laporan ditandai darurat</p>
                    <p class="text-xs text-red-600">Jika Anda dalam bahaya saat ini, segera hubungi Guru BK atau orang dewasa terpercaya di sekolah.</p>
                </div>
            </div>
            @if ($pengaduan->assignedGuru)
                <a href="{{ route('pesan.show', $pengaduan) }}" class="btn-danger btn-sm shrink-0"><i data-lucide="message-circle" class="h-3.5 w-3.5"></i> Hubungi Guru BK</a>
            @endif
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
                            <p class="text-xs text-slate-500">Data yang Anda sampaikan saat mengirim laporan.</p>
                        </div>
                    </div>
                </div>
                <div class="card-body grid gap-5 sm:grid-cols-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Kategori Bullying</p>
                        <p class="mt-1 text-sm font-semibold text-slate-800">{{ $pengaduan->kategori?->nama ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Tanggal Kejadian</p>
                        <p class="mt-1 text-sm font-semibold text-slate-800">{{ $pengaduan->tanggal_kejadian?->locale('id')->translatedFormat('d F Y') }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Lokasi Kejadian</p>
                        <p class="mt-1 flex items-start gap-1.5 text-sm font-semibold text-slate-800"><i data-lucide="map-pin" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-400"></i>{{ $pengaduan->lokasi }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Pelapor</p>
                        <p class="mt-1 flex flex-wrap items-center gap-1.5 text-sm font-semibold text-slate-800">
                            {{ auth()->user()->name }}
                            @if ($pengaduan->is_anonymous)
                                <span class="badge bg-slate-100 text-slate-600 ring-slate-200"><i data-lucide="venetian-mask" class="h-2.5 w-2.5"></i> Anonim</span>
                            @endif
                        </p>
                        <p class="mt-0.5 text-[10px] text-slate-400">{{ $pengaduan->is_anonymous ? 'Identitas disembunyikan dari Guru BK.' : 'Identitas ditampilkan kepada Guru BK.' }}</p>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600"><i data-lucide="align-left" class="h-5 w-5"></i></span>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Kronologi Kejadian</h3>
                            <p class="text-xs text-slate-500">Uraian peristiwa yang dilaporkan.</p>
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
                                <p class="text-xs text-slate-500">{{ $pengaduan->bukti->count() }} berkas dilampirkan.</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body grid gap-3 sm:grid-cols-2">
                        @foreach ($pengaduan->bukti as $file)
                            <a href="{{ route('berkas.show', [$pengaduan, $file]) }}" target="_blank" class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/60 p-3 transition hover:border-brand-300 hover:bg-brand-50/40">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-brand-600 shadow-sm ring-1 ring-slate-200">
                                    <i data-lucide="{{ $file->isImage() ? 'image' : 'file-text' }}" class="h-5 w-5"></i>
                                </span>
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

            @if ($pengaduan->penanganan->isNotEmpty())
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><i data-lucide="clipboard-check" class="h-5 w-5"></i></span>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Catatan Penanganan Guru BK</h3>
                                <p class="text-xs text-slate-500">Tindakan yang telah dilakukan.</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body space-y-3">
                        @foreach ($pengaduan->penanganan as $handling)
                            <div class="rounded-2xl border border-slate-200 p-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="badge bg-emerald-50 text-emerald-700 ring-emerald-600/20"><i data-lucide="check" class="h-3 w-3"></i> {{ $handling->tindakan }}</span>
                                    <span class="text-[10px] font-medium text-slate-400">{{ $handling->tanggal?->locale('id')->translatedFormat('d F Y') }}</span>
                                </div>
                                <p class="mt-2 whitespace-pre-line text-xs leading-relaxed text-slate-600">{{ $handling->catatan }}</p>
                                <p class="mt-2 flex items-center gap-1 text-[10px] text-slate-400"><i data-lucide="user-round" class="h-3 w-3"></i> {{ $handling->guru?->name }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="space-y-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-bold text-slate-900">Progres Pengaduan</h3>
                    <span class="text-[10px] font-semibold text-slate-400">{{ $currentIndex + 1 }}/{{ count($statusKeys) }}</span>
                </div>
                <div class="card-body">
                    <div class="space-y-0">
                        @foreach ($statusKeys as $index => $key)
                            @php
                                $isDone = $index < $currentIndex;
                                $isCurrent = $index === $currentIndex;
                            @endphp
                            <div class="flex gap-3 {{ $loop->last ? '' : 'pb-5' }}">
                                <div class="flex flex-col items-center">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-[10px] font-bold ring-4
                                        {{ $isDone ? 'bg-emerald-500 text-white ring-emerald-50' : ($isCurrent ? 'bg-brand-600 text-white ring-brand-100' : 'bg-slate-100 text-slate-400 ring-slate-50') }}">
                                        @if ($isDone)
                                            <i data-lucide="check" class="h-3.5 w-3.5"></i>
                                        @else
                                            {{ $index + 1 }}
                                        @endif
                                    </span>
                                    @if (! $loop->last)
                                        <span class="mt-1 h-full w-0.5 {{ $isDone ? 'bg-emerald-200' : 'bg-slate-100' }}"></span>
                                    @endif
                                </div>
                                <div class="pt-1">
                                    <p class="text-xs font-bold {{ $isCurrent ? 'text-brand-700' : ($isDone ? 'text-slate-700' : 'text-slate-400') }}">{{ \App\Models\Pengaduan::statusOptions()[$key] }}</p>
                                    <p class="mt-0.5 text-[10px] leading-relaxed text-slate-400">
                                        @if ($key === 'menunggu') Laporan diterima sistem.
                                        @elseif ($key === 'ditinjau') Guru BK memeriksa laporan.
                                        @elseif ($key === 'diproses') Tindakan penanganan dilakukan.
                                        @elseif ($key === 'perlu_tindak_lanjut') Memerlukan tindak lanjut lanjutan.
                                        @else Penanganan dinyatakan selesai.
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            @if ($pengaduan->assignedGuru)
                <div class="card p-5">
                    <h3 class="text-sm font-bold text-slate-900">Guru BK Pendamping</h3>
                    <div class="mt-3 flex items-center gap-3 rounded-2xl bg-slate-50 p-3 ring-1 ring-slate-100">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-brand-600 to-blue-400 text-xs font-bold text-white">{{ $pengaduan->assignedGuru->initials() }}</span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-slate-800">{{ $pengaduan->assignedGuru->name }}</p>
                            <p class="text-[11px] text-slate-500">{{ $pengaduan->assignedGuru->guruBk?->jabatan ?? 'Guru Bimbingan Konseling' }}</p>
                        </div>
                    </div>
                    <a href="{{ route('pesan.show', $pengaduan) }}" class="btn-soft mt-3 w-full">
                        <i data-lucide="message-circle" class="h-4 w-4"></i> Kirim Pesan Privat
                    </a>
                    @if ($pengaduan->unreadMessagesFor(auth()->user()) > 0)
                        <p class="mt-2 flex items-center justify-center gap-1 text-[10px] font-semibold text-brand-600"><i data-lucide="mail" class="h-3 w-3"></i>{{ $pengaduan->unreadMessagesFor(auth()->user()) }} pesan belum dibaca</p>
                    @endif
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-slate-200 bg-white p-5 text-center">
                    <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600"><i data-lucide="user-clock" class="h-5 w-5"></i></span>
                    <p class="mt-2 text-sm font-bold text-slate-700">Menunggu Guru BK</p>
                    <p class="mt-1 text-xs leading-relaxed text-slate-400">Pesan privat dapat dikirim setelah Guru BK ditugaskan untuk menangani laporan ini.</p>
                </div>
            @endif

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

            @if ($pengaduan->pesan->isNotEmpty())
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-sm font-bold text-slate-900">Pesan Terakhir</h3>
                        <a href="{{ route('pesan.show', $pengaduan) }}" class="text-xs font-semibold text-brand-600 hover:underline">Buka</a>
                    </div>
                    <div class="space-y-2 p-4">
                        @foreach ($pengaduan->pesan->sortByDesc('created_at')->take(3) as $message)
                            <div class="rounded-xl {{ $message->sender_id === auth()->id() ? 'bg-brand-50' : 'bg-slate-50' }} p-3">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[10px] font-bold text-slate-600">{{ $message->sender_id === auth()->id() ? 'Anda' : $message->sender?->name }}</span>
                                    <span class="text-[9px] text-slate-400">{{ $message->created_at->format('d/m H:i') }}</span>
                                </div>
                                <p class="mt-1 line-clamp-2 text-[11px] leading-relaxed text-slate-500">{{ $message->isi }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
