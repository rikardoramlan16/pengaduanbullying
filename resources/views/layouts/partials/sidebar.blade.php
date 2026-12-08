@php
    $user = auth()->user();
    $isSiswa = $user?->isSiswa();
    $isGuru = $user?->isGuruBk();
    $isAdmin = $user?->isAdmin();
    $linkClass = fn (bool $active) => 'sidebar-link '.($active ? 'sidebar-link-active' : '');
    $badgeClass = fn (bool $active) => 'ml-auto rounded-full px-2 py-0.5 text-[10px] font-bold '.($active ? 'bg-white/20 text-white' : 'bg-red-100 text-red-600');
    $messageActive = request()->routeIs('pesan.*');
@endphp

<aside id="app-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-slate-200/80 bg-white transition-transform duration-300 lg:translate-x-0">
    <div class="flex h-20 items-center gap-3 border-b border-slate-100 px-5">
        <a href="{{ route('dashboard') }}" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-600 to-blue-400 text-white shadow-lg shadow-brand-600/25">
            <i data-lucide="shield-check" class="h-6 w-6"></i>
        </a>
        <div class="min-w-0 flex-1">
            <p class="truncate text-sm font-extrabold tracking-tight text-slate-900">{{ $appSettings['school_name'] ?? 'Sekolah' }}</p>
            <p class="truncate text-[11px] font-medium text-slate-500">Sistem Pengaduan Bullying</p>
        </div>
        <button type="button" data-sidebar-close class="btn-icon shrink-0 lg:hidden" aria-label="Tutup menu">
            <i data-lucide="x" class="h-4 w-4"></i>
        </button>
    </div>

    <div class="px-4 pt-4">
        <div class="flex items-center gap-3 rounded-2xl bg-slate-50 p-3 ring-1 ring-slate-100">
            @if ($user?->avatar)
                <img src="{{ asset('storage/'.$user->avatar) }}" alt="Foto {{ $user->name }}" class="h-9 w-9 rounded-xl object-cover">
            @else
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-600 text-xs font-bold text-white">{{ $user?->initials() }}</span>
            @endif
            <div class="min-w-0 flex-1">
                <p class="truncate text-xs font-bold text-slate-800">{{ $user?->name }}</p>
                <p class="text-[10px] font-semibold uppercase tracking-wide text-brand-600">{{ $user?->roleLabel() }}</p>
            </div>
            <span class="h-2 w-2 shrink-0 rounded-full bg-emerald-500" title="Akun aktif"></span>
        </div>
    </div>

    <nav class="mt-4 flex-1 space-y-1 overflow-y-auto px-4 pb-4">
        <p class="px-3 pb-1.5 pt-1 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Menu Utama</p>

        @if ($isSiswa)
            <a href="{{ route('dashboard') }}" class="{{ $linkClass(request()->routeIs('dashboard')) }}">
                <i data-lucide="layout-dashboard" class="h-[18px] w-[18px]"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('pengaduan.create') }}" class="{{ $linkClass(request()->routeIs('pengaduan.create')) }}">
                <i data-lucide="plus-circle" class="h-[18px] w-[18px]"></i>
                <span>Buat Pengaduan</span>
            </a>
            <a href="{{ route('pengaduan.index') }}" class="{{ $linkClass(request()->routeIs('pengaduan.index', 'pengaduan.show')) }}">
                <i data-lucide="history" class="h-[18px] w-[18px]"></i>
                <span>Riwayat Pengaduan</span>
            </a>
            <a href="{{ route('pengaduan.status') }}" class="{{ $linkClass(request()->routeIs('pengaduan.status')) }}">
                <i data-lucide="activity" class="h-[18px] w-[18px]"></i>
                <span>Status Pengaduan</span>
            </a>
            <a href="{{ route('pesan.index') }}" class="{{ $linkClass($messageActive) }}">
                <i data-lucide="messages-square" class="h-[18px] w-[18px]"></i>
                <span>Pesan</span>
                @if (($layoutUnreadMessages ?? 0) > 0)
                    <span class="{{ $badgeClass($messageActive) }}">{{ $layoutUnreadMessages }}</span>
                @endif
            </a>
            <a href="{{ route('profil.edit') }}" class="{{ $linkClass(request()->routeIs('profil.*')) }}">
                <i data-lucide="user-round" class="h-[18px] w-[18px]"></i>
                <span>Profil Saya</span>
            </a>
        @endif

        @if ($isGuru)
            <a href="{{ route('dashboard') }}" class="{{ $linkClass(request()->routeIs('dashboard')) }}">
                <i data-lucide="layout-dashboard" class="h-[18px] w-[18px]"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('guru.pengaduan.masuk') }}" class="{{ $linkClass(request()->routeIs('guru.pengaduan.masuk')) }}">
                <i data-lucide="inbox" class="h-[18px] w-[18px]"></i>
                <span>Pengaduan Masuk</span>
                @if (($layoutGuruNew ?? 0) > 0)
                    <span class="{{ $badgeClass(request()->routeIs('guru.pengaduan.masuk')) }}">{{ $layoutGuruNew }}</span>
                @endif
            </a>
            <a href="{{ route('guru.pengaduan.pemeriksaan') }}" class="{{ $linkClass(request()->routeIs('guru.pengaduan.pemeriksaan')) }}">
                <i data-lucide="search-check" class="h-[18px] w-[18px]"></i>
                <span>Pemeriksaan Pengaduan</span>
            </a>
            <a href="{{ route('guru.pengaduan.penanganan') }}" class="{{ $linkClass(request()->routeIs('guru.pengaduan.penanganan')) }}">
                <i data-lucide="clipboard-list" class="h-[18px] w-[18px]"></i>
                <span>Proses Penanganan</span>
            </a>
            <a href="{{ route('guru.pengaduan.riwayat') }}" class="{{ $linkClass(request()->routeIs('guru.pengaduan.riwayat')) }}">
                <i data-lucide="history" class="h-[18px] w-[18px]"></i>
                <span>Riwayat Pengaduan</span>
            </a>
            <a href="{{ route('guru.laporan.index') }}" class="{{ $linkClass(request()->routeIs('guru.laporan.*')) }}">
                <i data-lucide="file-text" class="h-[18px] w-[18px]"></i>
                <span>Laporan Bullying</span>
            </a>
            <a href="{{ route('pesan.index') }}" class="{{ $linkClass($messageActive) }}">
                <i data-lucide="messages-square" class="h-[18px] w-[18px]"></i>
                <span>Pesan</span>
                @if (($layoutUnreadMessages ?? 0) > 0)
                    <span class="{{ $badgeClass($messageActive) }}">{{ $layoutUnreadMessages }}</span>
                @endif
            </a>
            <a href="{{ route('profil.edit') }}" class="{{ $linkClass(request()->routeIs('profil.*')) }}">
                <i data-lucide="user-round" class="h-[18px] w-[18px]"></i>
                <span>Profil Saya</span>
            </a>
        @endif

        @if ($isAdmin)
            <a href="{{ route('dashboard') }}" class="{{ $linkClass(request()->routeIs('dashboard', 'admin.dashboard')) }}">
                <i data-lucide="layout-dashboard" class="h-[18px] w-[18px]"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.siswa.index') }}" class="{{ $linkClass(request()->routeIs('admin.siswa.*')) }}">
                <i data-lucide="graduation-cap" class="h-[18px] w-[18px]"></i>
                <span>Data Siswa</span>
            </a>
            <a href="{{ route('admin.guru.index') }}" class="{{ $linkClass(request()->routeIs('admin.guru.*')) }}">
                <i data-lucide="user-check" class="h-[18px] w-[18px]"></i>
                <span>Data Guru BK</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="{{ $linkClass(request()->routeIs('admin.users.*')) }}">
                <i data-lucide="users" class="h-[18px] w-[18px]"></i>
                <span>Data Pengguna</span>
            </a>
            <a href="{{ route('admin.kategori.index') }}" class="{{ $linkClass(request()->routeIs('admin.kategori.*')) }}">
                <i data-lucide="tags" class="h-[18px] w-[18px]"></i>
                <span>Kategori Bullying</span>
            </a>
            <a href="{{ route('admin.pengaduan.index') }}" class="{{ $linkClass(request()->routeIs('admin.pengaduan.*')) }}">
                <i data-lucide="folder-open" class="h-[18px] w-[18px]"></i>
                <span>Data Pengaduan</span>
                @if (($layoutPending ?? 0) > 0)
                    <span class="{{ $badgeClass(request()->routeIs('admin.pengaduan.*')) }}">{{ $layoutPending }}</span>
                @endif
            </a>
            <a href="{{ route('admin.laporan.index') }}" class="{{ $linkClass(request()->routeIs('admin.laporan.*')) }}">
                <i data-lucide="chart-column" class="h-[18px] w-[18px]"></i>
                <span>Laporan Statistik</span>
            </a>
            <a href="{{ route('admin.pengaturan.index') }}" class="{{ $linkClass(request()->routeIs('admin.pengaturan.*')) }}">
                <i data-lucide="settings" class="h-[18px] w-[18px]"></i>
                <span>Pengaturan</span>
            </a>
        @endif
    </nav>

    <div class="space-y-3 border-t border-slate-100 p-4">
        @if (($layoutUrgent ?? 0) > 0 && ! $isSiswa)
            <a href="{{ $isAdmin ? route('admin.pengaduan.index', ['urgent' => 1]) : route('guru.pengaduan.masuk', ['urgent' => 1]) }}"
               class="block rounded-2xl bg-gradient-to-br from-red-500 to-rose-600 p-3.5 text-white shadow-lg shadow-red-500/20 transition hover:-translate-y-0.5">
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wide">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-white opacity-75"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-white"></span>
                    </span>
                    Laporan Darurat
                </div>
                <p class="mt-1.5 text-[11px] leading-relaxed text-red-50">{{ $layoutUrgent }} laporan membutuhkan penanganan segera.</p>
            </a>
        @elseif ($isSiswa)
            <div class="rounded-2xl bg-gradient-to-br from-brand-600 to-blue-500 p-3.5 text-white">
                <div class="flex items-center gap-2 text-xs font-bold">
                    <i data-lucide="life-buoy" class="h-4 w-4"></i> Butuh bantuan?
                </div>
                <p class="mt-1.5 text-[11px] leading-relaxed text-blue-50">
                    @if (! empty($appSettings['urgent_hotline']))
                        Hubungi hotline {{ $appSettings['urgent_hotline'] }} atau Guru BK melalui menu Pesan.
                    @else
                        Jika Anda dalam bahaya, segera hubungi Guru BK atau orang dewasa terpercaya di sekolah.
                    @endif
                </p>
            </div>
        @endif

        <form id="sidebar-logout-form" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="button"
                    data-confirm
                    data-form="sidebar-logout-form"
                    data-title="Keluar dari Aplikasi"
                    data-message="Apakah Anda yakin ingin keluar dari sesi ini?"
                    data-ok="Ya, Keluar"
                    class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-500 transition hover:bg-red-50 hover:text-red-600">
                <i data-lucide="log-out" class="h-[18px] w-[18px]"></i>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>
