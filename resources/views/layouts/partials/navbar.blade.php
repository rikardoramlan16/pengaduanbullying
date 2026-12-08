@php
    $user = auth()->user();
    $unread = $layoutUnreadNotifications ?? 0;
@endphp

<header class="sticky top-0 z-30 border-b border-slate-200/80 glass">
    <div class="flex h-20 items-center gap-3 px-4 sm:px-6 lg:px-8">
        <button type="button" data-sidebar-toggle class="btn-icon shrink-0 lg:hidden" aria-label="Buka menu">
            <i data-lucide="menu" class="h-5 w-5"></i>
        </button>

        <div class="min-w-0 flex-1">
            <div class="flex items-center gap-2 text-[11px] font-medium text-slate-400">
                <a href="{{ route('dashboard') }}" class="hidden items-center gap-1 hover:text-brand-600 sm:inline-flex">
                    <i data-lucide="house" class="h-3 w-3"></i> Beranda
                </a>
                <i data-lucide="chevron-right" class="hidden h-3 w-3 sm:block"></i>
                <span class="truncate text-slate-500">@yield('page-title', 'Dashboard')</span>
            </div>
            <h1 class="truncate text-base font-bold text-slate-900 sm:text-lg">@yield('page-title', 'Dashboard')</h1>
        </div>

        <div class="hidden items-center gap-2 rounded-xl border border-slate-200 bg-white/70 px-3 py-2 text-xs font-medium text-slate-500 xl:flex">
            <i data-lucide="calendar-days" class="h-4 w-4 text-brand-500"></i>
            <span>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
        </div>

        @if (($layoutUrgent ?? 0) > 0)
            <a href="{{ $user->isAdmin() ? route('admin.pengaduan.index', ['urgent' => 1]) : route('guru.pengaduan.masuk', ['urgent' => 1]) }}"
               class="hidden items-center gap-2 rounded-xl bg-red-50 px-3 py-2 text-xs font-bold text-red-600 ring-1 ring-red-200 transition hover:bg-red-100 md:flex">
                <span class="relative flex h-2 w-2">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-400 opacity-75"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-red-500"></span>
                </span>
                {{ $layoutUrgent }} Darurat
            </a>
        @endif

        <div class="relative">
            <button type="button" data-dropdown-toggle="notification-panel" class="relative flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-600" aria-label="Notifikasi">
                <i data-lucide="bell" class="h-[19px] w-[19px]"></i>
                @if ($unread > 0)
                    <span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white ring-2 ring-white">{{ $unread > 9 ? '9+' : $unread }}</span>
                @endif
            </button>

            <div id="notification-panel" data-dropdown-panel class="absolute right-0 mt-2 hidden w-[calc(100vw-2rem)] max-w-sm overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl shadow-slate-900/10">
                <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                    <div>
                        <p class="text-sm font-bold text-slate-900">Notifikasi</p>
                        <p class="text-[11px] text-slate-500">{{ $unread }} belum dibaca</p>
                    </div>
                    @if ($unread > 0)
                        <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
                            @csrf
                            <button type="submit" class="text-[11px] font-semibold text-brand-600 hover:underline">Tandai semua</button>
                        </form>
                    @endif
                </div>

                <div class="max-h-80 overflow-y-auto">
                    @forelse ($layoutNotifications ?? [] as $notification)
                        <form method="POST" action="{{ route('notifikasi.baca', $notification) }}">
                            @csrf
                            <button type="submit" class="flex w-full items-start gap-3 border-b border-slate-50 px-4 py-3 text-left transition hover:bg-slate-50 {{ $notification->dibaca_at ? '' : 'bg-brand-50/40' }}">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $notification->iconColor() }}">
                                    <i data-lucide="{{ $notification->icon() }}" class="h-4 w-4"></i>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="flex items-center gap-1.5">
                                        <span class="truncate text-xs font-bold text-slate-800">{{ $notification->judul }}</span>
                                        @if (! $notification->dibaca_at)
                                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-brand-500"></span>
                                        @endif
                                    </span>
                                    <span class="mt-0.5 line-clamp-2 block text-[11px] leading-relaxed text-slate-500">{{ $notification->pesan }}</span>
                                    <span class="mt-1 block text-[10px] font-medium text-slate-400">{{ $notification->created_at->diffForHumans() }}</span>
                                </span>
                            </button>
                        </form>
                    @empty
                        <div class="flex flex-col items-center px-6 py-8 text-center">
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                <i data-lucide="bell-off" class="h-6 w-6"></i>
                            </span>
                            <p class="mt-3 text-sm font-semibold text-slate-700">Belum ada notifikasi</p>
                            <p class="mt-1 text-xs text-slate-400">Informasi terbaru akan muncul di sini.</p>
                        </div>
                    @endforelse
                </div>

                <a href="{{ route('notifikasi.index') }}" class="flex items-center justify-center gap-1.5 border-t border-slate-100 px-4 py-3 text-xs font-semibold text-brand-600 transition hover:bg-brand-50">
                    Lihat semua notifikasi <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                </a>
            </div>
        </div>

        <div class="relative">
            <button type="button" data-dropdown-toggle="user-panel" class="flex items-center gap-2.5 rounded-xl border border-slate-200 bg-white py-1.5 pl-1.5 pr-2.5 transition hover:border-brand-200 hover:bg-brand-50/50">
                @if ($user?->avatar)
                    <img src="{{ asset('storage/'.$user->avatar) }}" alt="{{ $user->name }}" class="h-8 w-8 rounded-lg object-cover">
                @else
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-brand-600 to-blue-400 text-[11px] font-bold text-white">{{ $user?->initials() }}</span>
                @endif
                <span class="hidden text-left sm:block">
                    <span class="block max-w-[120px] truncate text-xs font-bold text-slate-800">{{ $user?->name }}</span>
                    <span class="block text-[10px] font-medium text-slate-500">{{ $user?->roleLabel() }}</span>
                </span>
                <i data-lucide="chevron-down" class="hidden h-3.5 w-3.5 text-slate-400 sm:block"></i>
            </button>

            <div id="user-panel" data-dropdown-panel class="absolute right-0 mt-2 hidden w-60 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl shadow-slate-900/10">
                <div class="flex items-center gap-3 border-b border-slate-100 bg-slate-50/70 px-4 py-3">
                    @if ($user?->avatar)
                        <img src="{{ asset('storage/'.$user->avatar) }}" alt="{{ $user->name }}" class="h-10 w-10 rounded-xl object-cover">
                    @else
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-brand-600 to-blue-400 text-xs font-bold text-white">{{ $user?->initials() }}</span>
                    @endif
                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold text-slate-800">{{ $user?->name }}</p>
                        <p class="truncate text-[11px] text-slate-500">{{ $user?->email }}</p>
                    </div>
                </div>
                <div class="p-2">
                    <a href="{{ route('profil.edit') }}" class="nav-link">
                        <i data-lucide="user-round" class="h-4 w-4"></i> Profil Saya
                    </a>
                    <a href="{{ route('notifikasi.index') }}" class="nav-link">
                        <i data-lucide="bell" class="h-4 w-4"></i> Notifikasi
                        @if ($unread > 0)
                            <span class="ml-auto rounded-full bg-red-100 px-2 py-0.5 text-[10px] font-bold text-red-600">{{ $unread }}</span>
                        @endif
                    </a>
                </div>
                <div class="border-t border-slate-100 p-2">
                    <form id="navbar-logout-form" method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="button" data-confirm data-form="navbar-logout-form" data-title="Keluar dari Aplikasi" data-message="Apakah Anda yakin ingin keluar dari sesi ini?" data-ok="Ya, Keluar" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-red-600 transition hover:bg-red-50">
                            <i data-lucide="log-out" class="h-4 w-4"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
