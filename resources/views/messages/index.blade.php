@extends('layouts.app')

@section('title', 'Pesan')
@section('page-title', 'Pesan')

@section('content')
    <x-page-header title="Pesan Privat" subtitle="Komunikasi aman antara siswa dan Guru BK terkait pengaduan." />

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="space-y-3 xl:col-span-2">
            @forelse ($conversations as $conversation)
                @php $last = $conversation->pesan->last(); @endphp
                <a href="{{ route('pesan.show', $conversation) }}" class="card block p-4 transition hover:-translate-y-0.5 hover:shadow-lg">
                    <div class="flex items-start gap-3">
                        @if (auth()->user()->isSiswa())
                            @if ($conversation->assignedGuru?->avatar)
                                <img src="{{ asset('storage/'.$conversation->assignedGuru->avatar) }}" alt="" class="h-11 w-11 shrink-0 rounded-xl object-cover">
                            @else
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-brand-600 to-blue-400 text-xs font-bold text-white">{{ $conversation->assignedGuru?->initials() ?? 'BK' }}</span>
                            @endif
                        @else
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-slate-700 text-xs font-bold text-white">
                                {{ $conversation->is_anonymous ? '?' : $conversation->user?->initials() }}
                            </span>
                        @endif

                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <p class="truncate text-sm font-bold text-slate-800">
                                    @if (auth()->user()->isSiswa())
                                        {{ $conversation->assignedGuru?->name ?? 'Guru BK' }}
                                    @else
                                        {{ $conversation->pelaporLabel(auth()->user()) }}
                                        @if ($conversation->is_anonymous)
                                            <span class="badge ml-1 bg-slate-100 text-slate-500 ring-slate-200"><i data-lucide="venetian-mask" class="h-2.5 w-2.5"></i> Anonim</span>
                                        @endif
                                    @endif
                                </p>
                                <span class="shrink-0 text-[10px] text-slate-400">{{ ($last?->created_at ?? $conversation->updated_at)->diffForHumans() }}</span>
                            </div>
                            <p class="mt-0.5 text-[11px] font-medium text-brand-600">{{ $conversation->nomor_pengaduan }} • {{ $conversation->kategori?->nama }}</p>
                            <div class="mt-1.5 flex items-center justify-between gap-2">
                                <p class="line-clamp-1 text-xs text-slate-500">
                                    @if ($last)
                                        <span class="font-medium text-slate-600">{{ $last->sender_id === auth()->id() ? 'Anda' : $last->sender?->name }}:</span> {{ $last->isi }}
                                    @else
                                        <span class="italic text-slate-400">Belum ada pesan. Mulai percakapan sekarang.</span>
                                    @endif
                                </p>
                                @if ($conversation->unread_count > 0)
                                    <span class="shrink-0 rounded-full bg-brand-600 px-2 py-0.5 text-[10px] font-bold text-white">{{ $conversation->unread_count }} baru</span>
                                @endif
                            </div>
                        </div>
                        <i data-lucide="chevron-right" class="mt-3 h-4 w-4 shrink-0 text-slate-300"></i>
                    </div>
                </a>
            @empty
                <div class="card">
                    <x-empty-state icon="messages-square" title="Belum ada percakapan" description="Percakapan akan tersedia setelah Guru BK ditugaskan untuk menangani pengaduan Anda.">
                        @if (auth()->user()->isSiswa())
                            <a href="{{ route('pengaduan.index') }}" class="btn-soft btn-sm">Lihat Pengaduan Saya</a>
                        @else
                            <a href="{{ route('guru.pengaduan.masuk') }}" class="btn-soft btn-sm">Lihat Pengaduan Masuk</a>
                        @endif
                    </x-empty-state>
                </div>
            @endforelse

            @if ($conversations->hasPages())
                <div>{{ $conversations->links() }}</div>
            @endif
        </div>

        <div class="space-y-6">
            <div class="card overflow-hidden">
                <div class="bg-gradient-to-br from-brand-600 to-blue-500 p-5 text-white">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/15 ring-1 ring-white/20"><i data-lucide="lock-keyhole" class="h-5 w-5"></i></span>
                    <h3 class="mt-3 text-sm font-bold">Percakapan Terlindungi</h3>
                    <p class="mt-1 text-[11px] leading-relaxed text-blue-50">Pesan hanya dapat dibaca oleh Anda dan Guru BK yang menangani laporan. Identitas pelapor anonim tetap dilindungi.</p>
                </div>
                <div class="space-y-2.5 p-5 text-[11px] leading-relaxed text-slate-500">
                    <p class="flex gap-2"><i data-lucide="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-500"></i> Gunakan bahasa yang sopan dan jelas.</p>
                    <p class="flex gap-2"><i data-lucide="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-500"></i> Sertakan informasi yang relevan dengan laporan.</p>
                    <p class="flex gap-2"><i data-lucide="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-500"></i> Guru BK akan merespons pada jam sekolah.</p>
                </div>
            </div>

            <div class="card p-5">
                <div class="flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-red-50 text-red-600"><i data-lucide="siren" class="h-5 w-5"></i></span>
                    <div>
                        <p class="text-sm font-bold text-slate-900">Darurat?</p>
                        <p class="text-[11px] text-slate-500">Jangan menunggu balasan pesan.</p>
                    </div>
                </div>
                <p class="mt-2 text-[11px] leading-relaxed text-slate-500">
                    Jika Anda dalam bahaya saat ini, segera hubungi Guru BK{{ ! empty($appSettings['urgent_hotline']) ? ' di '.$appSettings['urgent_hotline'] : '' }} atau orang dewasa terpercaya di sekolah.
                </p>
            </div>
        </div>
    </div>
@endsection
