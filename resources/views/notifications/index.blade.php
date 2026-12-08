@extends('layouts.app')

@section('title', 'Notifikasi')
@section('page-title', 'Notifikasi')

@section('content')
    <x-page-header title="Notifikasi" subtitle="Informasi terbaru tentang pengaduan dan pesan Anda.">
        @if ($unreadCount > 0)
            <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
                @csrf
                <button type="submit" class="btn-primary"><i data-lucide="check-check" class="h-4 w-4"></i> Tandai Semua Dibaca</button>
            </form>
        @endif
    </x-page-header>

    <div class="card">
        <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600"><i data-lucide="bell" class="h-5 w-5"></i></span>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Kotak Notifikasi</h3>
                    <p class="text-xs text-slate-500">{{ $unreadCount }} notifikasi belum dibaca</p>
                </div>
            </div>
            <div class="flex gap-1 rounded-xl bg-slate-100 p-1">
                <a href="{{ route('notifikasi.index') }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ request('filter') !== 'unread' ? 'bg-white text-brand-700 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">Semua</a>
                <a href="{{ route('notifikasi.index', ['filter' => 'unread']) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ request('filter') === 'unread' ? 'bg-white text-brand-700 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">Belum Dibaca</a>
            </div>
        </div>

        <div class="divide-y divide-slate-50">
            @forelse ($notifikasi as $notification)
                <form method="POST" action="{{ route('notifikasi.baca', $notification) }}">
                    @csrf
                    <button type="submit" class="flex w-full items-start gap-4 px-5 py-4 text-left transition hover:bg-slate-50/80 {{ $notification->dibaca_at ? '' : 'bg-brand-50/30' }}">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $notification->iconColor() }}">
                            <i data-lucide="{{ $notification->icon() }}" class="h-5 w-5"></i>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-bold text-slate-800">{{ $notification->judul }}</span>
                                @if (! $notification->dibaca_at)
                                    <span class="rounded-full bg-brand-600 px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wide text-white">Baru</span>
                                @endif
                            </span>
                            <span class="mt-1 block text-xs leading-relaxed text-slate-500">{{ $notification->pesan }}</span>
                            <span class="mt-1.5 flex items-center gap-2 text-[10px] text-slate-400">
                                <span class="flex items-center gap-1"><i data-lucide="clock" class="h-3 w-3"></i>{{ $notification->created_at->locale('id')->translatedFormat('d F Y, H:i') }}</span>
                                @if ($notification->pengaduan)
                                    <span>•</span>
                                    <span>{{ $notification->pengaduan->nomor_pengaduan }}</span>
                                @endif
                            </span>
                        </span>
                        <i data-lucide="chevron-right" class="mt-2 h-4 w-4 shrink-0 text-slate-300"></i>
                    </button>
                </form>
            @empty
                <x-empty-state icon="bell-off" title="Tidak ada notifikasi" description="Semua informasi terbaru akan tampil di sini." />
            @endforelse
        </div>

        @if ($notifikasi->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">{{ $notifikasi->links() }}</div>
        @endif
    </div>
@endsection
