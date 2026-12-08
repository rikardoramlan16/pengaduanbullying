<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Penanganan {{ $pengaduan->nomor_pengaduan }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    <style>
        @page { size: A4; margin: 16mm; }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
            .sheet { box-shadow: none !important; border: 0 !important; margin: 0 !important; max-width: none !important; }
        }
    </style>
</head>
<body class="bg-slate-100 py-8 font-sans text-slate-800">
    <div class="no-print fixed right-4 top-4 z-20 flex gap-2">
        <a href="{{ route('guru.pengaduan.show', $pengaduan) }}" class="btn-secondary"><i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali</a>
        <button type="button" onclick="window.print()" class="btn-primary"><i data-lucide="printer" class="h-4 w-4"></i> Cetak</button>
    </div>

    <div class="sheet mx-auto max-w-4xl border border-slate-200 bg-white p-8 shadow-xl sm:p-12">
        <div class="flex items-start gap-4 border-b-2 border-slate-800 pb-6">
            <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-brand-600 text-white">
                <i data-lucide="shield-check" class="h-8 w-8"></i>
            </span>
            <div class="min-w-0 flex-1">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-500">Bimbingan dan Konseling</p>
                <h1 class="mt-0.5 text-xl font-extrabold tracking-tight text-slate-900">{{ $appSettings['school_name'] ?? 'Sekolah' }}</h1>
                <p class="mt-0.5 text-[11px] leading-relaxed text-slate-500">
                    {{ $appSettings['school_address'] ?? 'Alamat sekolah belum diatur' }}
                    @if (! empty($appSettings['school_phone'])) • Telp. {{ $appSettings['school_phone'] }} @endif
                </p>
            </div>
            <div class="text-right text-[10px] text-slate-500">
                <p class="font-semibold uppercase tracking-wide">Dicetak</p>
                <p>{{ now()->locale('id')->translatedFormat('d F Y') }}</p>
                <p>{{ now()->format('H:i') }} WIB</p>
            </div>
        </div>

        <div class="mt-6 text-center">
            <h2 class="text-lg font-extrabold uppercase tracking-wide text-slate-900">Laporan Penanganan Pengaduan Bullying</h2>
            <p class="mt-1 text-xs font-semibold text-slate-500">Nomor Pengaduan: {{ $pengaduan->nomor_pengaduan }}</p>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-x-8 gap-y-4 text-xs">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Kategori Bullying</p>
                <p class="mt-0.5 font-semibold text-slate-800">{{ $pengaduan->kategori?->nama ?? '-' }}</p>
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Status Akhir</p>
                <p class="mt-0.5 font-semibold text-slate-800">{{ $pengaduan->statusLabel() }}</p>
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Pelapor</p>
                <p class="mt-0.5 font-semibold text-slate-800">
                    {{ $pengaduan->is_anonymous ? 'Anonim (identitas dilindungi)' : ($pengaduan->user?->name ?? '-') }}
                    @if (! $pengaduan->is_anonymous && $pengaduan->user?->siswa?->kelas)
                        <span class="font-normal text-slate-500">— Kelas {{ $pengaduan->user->siswa->kelas }}</span>
                    @endif
                </p>
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Guru BK Penanggung Jawab</p>
                <p class="mt-0.5 font-semibold text-slate-800">{{ $pengaduan->assignedGuru?->name ?? '-' }}</p>
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Tanggal Kejadian</p>
                <p class="mt-0.5 font-semibold text-slate-800">{{ $pengaduan->tanggal_kejadian?->locale('id')->translatedFormat('d F Y') }}</p>
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Tanggal Laporan</p>
                <p class="mt-0.5 font-semibold text-slate-800">{{ $pengaduan->created_at->locale('id')->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>
            <div class="col-span-2">
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Lokasi Kejadian</p>
                <p class="mt-0.5 font-semibold text-slate-800">{{ $pengaduan->lokasi }}</p>
            </div>
            <div class="col-span-2">
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Kronologi Kejadian</p>
                <p class="mt-1 whitespace-pre-line leading-relaxed text-slate-700">{{ $pengaduan->kronologi }}</p>
            </div>
            @if ($pengaduan->pihak_terlibat)
                <div class="col-span-2">
                    <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Pihak yang Terlibat</p>
                    <p class="mt-1 whitespace-pre-line leading-relaxed text-slate-700">{{ $pengaduan->pihak_terlibat }}</p>
                </div>
            @endif
            @if ($pengaduan->bukti->isNotEmpty())
                <div class="col-span-2">
                    <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Bukti Pendukung</p>
                    <ul class="mt-1 list-inside list-disc space-y-0.5 text-slate-700">
                        @foreach ($pengaduan->bukti as $file)
                            <li>{{ $file->nama_file }} ({{ $file->ukuranLabel() }})</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <div class="mt-8">
            <h3 class="border-b border-slate-200 pb-2 text-xs font-bold uppercase tracking-wide text-slate-700">Catatan Penanganan</h3>
            @forelse ($pengaduan->penanganan as $index => $handling)
                <div class="mt-3 border-l-2 border-brand-200 pl-3">
                    <div class="flex items-start justify-between gap-3">
                        <p class="text-xs font-bold text-slate-800">{{ $index + 1 }}. {{ $handling->tindakan }}</p>
                        <p class="shrink-0 text-[10px] font-medium text-slate-400">{{ $handling->tanggal?->format('d/m/Y') }}</p>
                    </div>
                    <p class="mt-1 whitespace-pre-line text-[11px] leading-relaxed text-slate-600">{{ $handling->catatan }}</p>
                    <p class="mt-1 text-[10px] text-slate-400">Dicatat oleh {{ $handling->guru?->name }}</p>
                </div>
            @empty
                <p class="mt-2 text-[11px] text-slate-500">Belum ada catatan penanganan.</p>
            @endforelse
        </div>

        <div class="mt-8">
            <h3 class="border-b border-slate-200 pb-2 text-xs font-bold uppercase tracking-wide text-slate-700">Riwayat Perubahan Status</h3>
            <table class="mt-2 w-full text-left text-[10px]">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-400">
                        <th class="py-1.5 pr-2 font-semibold">Tanggal</th>
                        <th class="py-1.5 pr-2 font-semibold">Status</th>
                        <th class="py-1.5 pr-2 font-semibold">Catatan</th>
                        <th class="py-1.5 font-semibold">Oleh</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pengaduan->riwayatStatus->sortBy('created_at') as $history)
                        <tr class="border-b border-slate-100 text-slate-600">
                            <td class="py-1.5 pr-2 whitespace-nowrap">{{ $history->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-1.5 pr-2 font-semibold">{{ $history->statusLabel() }}</td>
                            <td class="py-1.5 pr-2">{{ $history->catatan ?? '-' }}</td>
                            <td class="py-1.5">{{ $history->user?->name ?? 'Sistem' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-10 flex justify-between gap-8 text-xs">
            <div class="text-center">
                <p class="text-slate-500">Mengetahui,</p>
                <p class="text-slate-500">Kepala Sekolah</p>
                <div class="mt-16 border-t border-slate-300 pt-1 text-slate-700">&nbsp;</div>
            </div>
            <div class="text-center">
                <p class="text-slate-500">{{ now()->locale('id')->translatedFormat('d F Y') }}</p>
                <p class="text-slate-500">Guru Bimbingan Konseling</p>
                <div class="mt-16 border-t border-slate-300 pt-1 font-semibold text-slate-700">{{ $pengaduan->assignedGuru?->name ?? '................................' }}</div>
            </div>
        </div>

        <p class="mt-8 border-t border-slate-100 pt-3 text-center text-[9px] text-slate-400">
            Dokumen ini dihasilkan oleh Sistem Informasi Pengaduan Bullying. Bersifat rahasia dan hanya untuk kepentingan penanganan sekolah.
        </p>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.renderLucideIcons) window.renderLucideIcons();
        });
    </script>
    @vite('resources/js/app.js')
</body>
</html>
