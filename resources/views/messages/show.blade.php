@extends('layouts.app')

@section('title', 'Percakapan')
@section('page-title', 'Percakapan')

@php
    $isSiswa = auth()->user()->isSiswa();
    $otherName = $isSiswa
        ? ($pengaduan->assignedGuru?->name ?? 'Guru BK')
        : $pengaduan->pelaporLabel(auth()->user());
    $otherInitials = $isSiswa
        ? ($pengaduan->assignedGuru?->initials() ?? 'BK')
        : ($pengaduan->is_anonymous ? '?' : ($pengaduan->user?->initials() ?? 'SW'));
@endphp

@section('content')
    <x-page-header title="Percakapan Privat" :subtitle="'Pengaduan '.$pengaduan->nomor_pengaduan">
        <a href="{{ route('pesan.index') }}" class="btn-secondary"><i data-lucide="arrow-left" class="h-4 w-4"></i> Semua Pesan</a>
        <a href="{{ $isSiswa ? route('pengaduan.show', $pengaduan) : route('guru.pengaduan.show', $pengaduan) }}" class="btn-secondary"><i data-lucide="file-text" class="h-4 w-4"></i> Detail Pengaduan</a>
    </x-page-header>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="card flex h-[calc(100vh-16rem)] min-h-[520px] flex-col overflow-hidden xl:col-span-2">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-brand-600 to-blue-400 text-xs font-bold text-white">{{ $otherInitials }}</span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold text-slate-900">{{ $otherName }}</p>
                        <p class="flex items-center gap-1 text-[10px] text-slate-500">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            {{ $isSiswa ? 'Guru Bimbingan Konseling' : ($pengaduan->is_anonymous ? 'Pelapor anonim' : 'Siswa') }}
                        </p>
                    </div>
                </div>
                <x-status-badge :status="$pengaduan->status" />
            </div>

            <div id="chat-box" class="flex-1 space-y-3 overflow-y-auto bg-slate-50/60 p-5">
                <div class="mb-4 text-center">
                    <span class="rounded-full bg-white px-3 py-1 text-[10px] font-medium text-slate-400 ring-1 ring-slate-200">Percakapan dimulai untuk pengaduan {{ $pengaduan->nomor_pengaduan }}</span>
                </div>

                @forelse ($pengaduan->pesan as $message)
                    @php $mine = $message->sender_id === auth()->id(); @endphp
                    <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[82%] sm:max-w-[70%]">
                            @if (! $mine)
                                <p class="mb-1 ml-1 text-[10px] font-semibold text-slate-500">{{ $message->sender?->name ?? 'Pengguna' }}</p>
                            @endif
                            <div class="rounded-2xl px-4 py-2.5 text-xs leading-relaxed shadow-sm {{ $mine ? 'rounded-br-md bg-brand-600 text-white' : 'rounded-bl-md bg-white text-slate-700 ring-1 ring-slate-200' }}">
                                <p class="whitespace-pre-line">{{ $message->isi }}</p>
                            </div>
                            <p class="mt-1 flex items-center gap-1 text-[9px] text-slate-400 {{ $mine ? 'justify-end' : 'justify-start' }}">
                                {{ $message->created_at->format('d/m/Y H:i') }}
                                @if ($mine)
                                    <i data-lucide="{{ $message->dibaca_at ? 'check-check' : 'check' }}" class="h-3 w-3 {{ $message->dibaca_at ? 'text-brand-500' : 'text-slate-400' }}"></i>
                                @endif
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="flex h-full flex-col items-center justify-center text-center">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-slate-400 shadow-sm ring-1 ring-slate-200"><i data-lucide="message-circle" class="h-7 w-7"></i></span>
                        <p class="mt-3 text-sm font-semibold text-slate-700">Belum ada pesan</p>
                        <p class="mt-1 max-w-xs text-xs text-slate-400">Mulai percakapan dengan mengirim pesan di bawah. Pesan bersifat privat dan hanya terlihat oleh Anda dan lawan bicara.</p>
                    </div>
                @endforelse
            </div>

            <form method="POST" action="{{ route('pesan.store', $pengaduan) }}" class="border-t border-slate-100 bg-white p-4">
                @csrf
                <div class="flex items-end gap-2">
                    <div class="flex-1">
                        <textarea name="isi" id="message-input" rows="2" required maxlength="2000" class="input resize-none" placeholder="Tulis pesan yang sopan dan jelas...">{{ old('isi') }}</textarea>
                        @error('isi')<p class="error-text">{{ $message }}</p>@enderror
                        <p class="mt-1 text-[10px] text-slate-400">Pesan maksimal 2000 karakter. Tekan Ctrl + Enter untuk mengirim.</p>
                    </div>
                    <button type="submit" class="btn-primary h-11 w-11 shrink-0 !p-0" aria-label="Kirim pesan"><i data-lucide="send" class="h-4 w-4"></i></button>
                </div>
            </form>
        </div>

        <div class="space-y-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-bold text-slate-900">Konteks Pengaduan</h3>
                    <x-status-badge :status="$pengaduan->status" />
                </div>
                <div class="card-body space-y-3 text-xs">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Nomor</p>
                        <p class="mt-0.5 font-bold text-brand-600">{{ $pengaduan->nomor_pengaduan }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Kategori</p>
                        <p class="mt-0.5 font-semibold text-slate-700">{{ $pengaduan->kategori?->nama ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Lokasi Kejadian</p>
                        <p class="mt-0.5 font-semibold text-slate-700">{{ $pengaduan->lokasi }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Pelapor</p>
                        <p class="mt-0.5 font-semibold text-slate-700">{{ $pengaduan->pelaporLabel(auth()->user()) }}</p>
                    </div>
                </div>
            </div>

            @if ($isSiswa && $pengaduan->assignedGuru)
                <div class="card p-5">
                    <h3 class="text-sm font-bold text-slate-900">Guru BK Pendamping</h3>
                    <div class="mt-3 flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-brand-600 to-blue-400 text-xs font-bold text-white">{{ $otherInitials }}</span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-slate-800">{{ $otherName }}</p>
                            <p class="text-[11px] text-slate-500">{{ $pengaduan->assignedGuru->guruBk?->jabatan ?? 'Guru Bimbingan Konseling' }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="card p-5">
                <div class="flex items-center gap-2">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 text-amber-600"><i data-lucide="clock" class="h-4 w-4"></i></span>
                    <p class="text-xs font-semibold text-slate-700">Waktu respons</p>
                </div>
                <p class="mt-2 text-[11px] leading-relaxed text-slate-500">Guru BK akan merespons pesan pada jam sekolah. Jika terjadi bahaya langsung, segera hubungi guru atau orang dewasa terpercaya secara langsung.</p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const box = document.getElementById('chat-box');
            if (box) box.scrollTop = box.scrollHeight;

            const input = document.getElementById('message-input');
            input?.addEventListener('keydown', function (event) {
                if ((event.ctrlKey || event.metaKey) && event.key === 'Enter') {
                    event.preventDefault();
                    input.closest('form').requestSubmit();
                }
            });
        });
    </script>
@endpush
