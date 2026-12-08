@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div class="flex min-h-screen flex-col lg:flex-row">
        <div class="relative hidden overflow-hidden bg-gradient-to-br from-brand-800 via-brand-700 to-blue-500 lg:flex lg:w-[52%] lg:flex-col lg:justify-between lg:p-12">
            <div class="absolute inset-0 bg-grid opacity-60"></div>
            <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-blue-400/20 blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 h-96 w-96 rounded-full bg-sky-300/10 blur-3xl"></div>

            <div class="relative">
                <div class="flex items-center gap-3">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/15 text-white ring-1 ring-white/20 backdrop-blur">
                        <i data-lucide="shield-check" class="h-7 w-7"></i>
                    </span>
                    <div>
                        <p class="text-sm font-extrabold tracking-tight text-white">{{ $appSettings['school_name'] ?? 'Sekolah' }}</p>
                        <p class="text-[11px] font-medium text-blue-100">Sistem Informasi Pengaduan Bullying</p>
                    </div>
                </div>
            </div>

            <div class="relative max-w-lg">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1.5 text-[11px] font-semibold text-blue-50 ring-1 ring-white/20">
                    <i data-lucide="sparkles" class="h-3.5 w-3.5"></i>
                    Lingkungan sekolah yang aman dan nyaman
                </span>
                <h1 class="mt-5 text-4xl font-extrabold leading-[1.15] tracking-tight text-white xl:text-5xl">
                    Suara Anda Aman.<br>Masa Depan Lebih Baik.
                </h1>
                <p class="mt-4 text-sm leading-relaxed text-blue-100">
                    Laporkan tindakan bullying secara aman, rahasia, dan anonim. Guru BK akan menindaklanjuti setiap laporan untuk menciptakan sekolah yang bebas dari perundungan.
                </p>

                <div class="mt-8 grid gap-3 sm:grid-cols-3">
                    <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15 backdrop-blur">
                        <i data-lucide="lock-keyhole" class="h-5 w-5 text-white"></i>
                        <p class="mt-2.5 text-xs font-bold text-white">Rahasia</p>
                        <p class="mt-0.5 text-[10px] leading-relaxed text-blue-100">Identitas pelapor dilindungi.</p>
                    </div>
                    <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15 backdrop-blur">
                        <i data-lucide="user-check" class="h-5 w-5 text-white"></i>
                        <p class="mt-2.5 text-xs font-bold text-white">Ditangani Guru BK</p>
                        <p class="mt-0.5 text-[10px] leading-relaxed text-blue-100">Setiap laporan diperiksa.</p>
                    </div>
                    <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15 backdrop-blur">
                        <i data-lucide="activity" class="h-5 w-5 text-white"></i>
                        <p class="mt-2.5 text-xs font-bold text-white">Pantau Status</p>
                        <p class="mt-0.5 text-[10px] leading-relaxed text-blue-100">Ikuti proses penanganan.</p>
                    </div>
                </div>
            </div>

            <div class="relative flex items-center gap-2 text-[11px] text-blue-100">
                <i data-lucide="shield" class="h-4 w-4"></i>
                <span>Data pengaduan dienkripsi dan hanya diakses oleh pihak berwenang.</span>
            </div>
        </div>

        <div class="flex flex-1 flex-col justify-center bg-slate-50 px-5 py-10 sm:px-10 lg:px-16 xl:px-24">
            <div class="mx-auto w-full max-w-md">
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-600 to-blue-400 text-white shadow-lg shadow-brand-600/25">
                        <i data-lucide="shield-check" class="h-6 w-6"></i>
                    </span>
                    <div>
                        <p class="text-sm font-extrabold text-slate-900">{{ $appSettings['school_name'] ?? 'Sekolah' }}</p>
                        <p class="text-[11px] text-slate-500">Sistem Pengaduan Bullying</p>
                    </div>
                </div>

                <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-900/5 sm:p-8">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-600 ring-1 ring-brand-100">
                        <i data-lucide="log-in" class="h-6 w-6"></i>
                    </div>
                    <h2 class="mt-4 text-2xl font-extrabold tracking-tight text-slate-900">Selamat datang kembali</h2>
                    <p class="mt-1 text-sm text-slate-500">Masuk untuk mengakses dashboard pengaduan.</p>

                    <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
                        @csrf

                        <div>
                            <label for="email" class="label">Alamat email</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <i data-lucide="mail" class="h-4 w-4"></i>
                                </span>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                       class="input pl-10 @error('email') input-error @enderror" placeholder="nama@sekolah.test">
                            </div>
                            @error('email')
                                <p class="error-text"><i data-lucide="circle-alert" class="h-3.5 w-3.5"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="label">Kata sandi</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <i data-lucide="key-round" class="h-4 w-4"></i>
                                </span>
                                <input id="password" name="password" type="password" required autocomplete="current-password"
                                       class="input pl-10 pr-10 @error('password') input-error @enderror" placeholder="Masukkan kata sandi">
                                <button type="button" id="toggle-password" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600" aria-label="Tampilkan kata sandi">
                                    <i data-lucide="eye" class="h-4 w-4"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="error-text"><i data-lucide="circle-alert" class="h-3.5 w-3.5"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <label class="flex items-center gap-2 text-sm text-slate-600">
                            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                            Ingat saya di perangkat ini
                        </label>

                        <button type="submit" class="btn-primary w-full py-3">
                            <i data-lucide="log-in" class="h-4 w-4"></i> Masuk ke Aplikasi
                        </button>
                    </form>

                    <div class="mt-6 rounded-2xl border border-dashed border-slate-200 bg-slate-50 p-4">
                        <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wide text-slate-500">
                            <i data-lucide="test-tube-2" class="h-3.5 w-3.5"></i> Akun demo
                        </div>
                        <div class="mt-2.5 space-y-1.5">
                            @foreach ([
                                ['role' => 'Admin', 'email' => 'admin@sekolah.test', 'color' => 'bg-violet-100 text-violet-700'],
                                ['role' => 'Guru BK', 'email' => 'guru.bk@sekolah.test', 'color' => 'bg-blue-100 text-blue-700'],
                                ['role' => 'Siswa', 'email' => 'siswa@sekolah.test', 'color' => 'bg-emerald-100 text-emerald-700'],
                            ] as $demo)
                                <button type="button" class="flex w-full items-center justify-between gap-2 rounded-lg bg-white px-2.5 py-1.5 text-left ring-1 ring-slate-200 transition hover:ring-brand-300"
                                        data-demo-email="{{ $demo['email'] }}" data-demo-password="password">
                                    <span class="text-[11px] font-medium text-slate-600">{{ $demo['email'] }}</span>
                                    <span class="rounded-full px-2 py-0.5 text-[9px] font-bold {{ $demo['color'] }}">{{ $demo['role'] }}</span>
                                </button>
                            @endforeach
                        </div>
                        <p class="mt-2 text-[10px] text-slate-400">Kata sandi semua akun demo: <span class="font-semibold text-slate-500">password</span></p>
                    </div>
                </div>

                <p class="mt-6 text-center text-[11px] leading-relaxed text-slate-400">
                    Dengan masuk, Anda menyetujui kebijakan kerahasiaan sekolah.<br>
                    Butuh bantuan? Hubungi Guru BK atau administrator sekolah.
                </p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('toggle-password')?.addEventListener('click', function () {
                const input = document.getElementById('password');
                input.type = input.type === 'password' ? 'text' : 'password';
                this.innerHTML = input.type === 'password'
                    ? '<i data-lucide="eye" class="h-4 w-4"></i>'
                    : '<i data-lucide="eye-off" class="h-4 w-4"></i>';
                if (window.renderLucideIcons) window.renderLucideIcons();
            });

            document.querySelectorAll('[data-demo-email]').forEach(function (button) {
                button.addEventListener('click', function () {
                    document.getElementById('email').value = button.dataset.demoEmail;
                    document.getElementById('password').value = button.dataset.demoPassword;
                });
            });
        });
    </script>
@endsection
