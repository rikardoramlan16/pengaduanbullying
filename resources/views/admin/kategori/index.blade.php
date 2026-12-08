@extends('layouts.app')

@section('title', 'Kategori Bullying')
@section('page-title', 'Kategori Bullying')

@php
    $warnaPreview = [
        'blue' => 'bg-blue-500',
        'red' => 'bg-red-500',
        'amber' => 'bg-amber-500',
        'emerald' => 'bg-emerald-500',
        'violet' => 'bg-violet-500',
        'sky' => 'bg-sky-500',
    ];
    $totalKategori = $kategori->total();
    $totalAktif = $kategori->getCollection()->where('is_active', true)->count();
    $totalDipakai = $kategori->getCollection()->sum('pengaduan_count');
@endphp

@section('content')
    <x-page-header title="Kategori Bullying" subtitle="Atur jenis-jenis bullying yang dapat dipilih pada formulir pengaduan.">
        <a href="{{ route('admin.pengaduan.index') }}" class="btn-secondary">
            <i data-lucide="folder-open" class="h-4 w-4"></i> Data Pengaduan
        </a>
    </x-page-header>

    <div class="grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Total Kategori" :value="$totalKategori" icon="tags" tone="blue" hint="Kategori terdaftar" />
        <x-stat-card label="Kategori Aktif" :value="$totalAktif" icon="check-circle-2" tone="emerald" hint="Tampil di formulir" />
        <x-stat-card label="Dipakai Pengaduan" :value="$totalDipakai" icon="folder-open" tone="violet" hint="Pada halaman ini" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="xl:col-span-1">
            <div class="card">
                <div class="card-header">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600"><i data-lucide="tag" class="h-5 w-5"></i></span>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Tambah Kategori</h3>
                            <p class="text-xs text-slate-500">Kategori baru untuk pelapor.</p>
                        </div>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.kategori.store') }}" class="card-body space-y-4">
                    @csrf
                    <div>
                        <label for="nama" class="label">Nama kategori <span class="text-red-500">*</span></label>
                        <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required maxlength="100" class="input @error('nama') input-error @enderror" placeholder="Contoh: Perundungan fisik">
                        @error('nama')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="deskripsi" class="label">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="500" class="input resize-y @error('deskripsi') input-error @enderror" placeholder="Penjelasan singkat kategori ini...">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="warna" class="label">Warna label <span class="text-red-500">*</span></label>
                        <select id="warna" name="warna" required class="input @error('warna') input-error @enderror">
                            @foreach (\App\Models\KategoriBullying::warnaOptions() as $key => $label)
                                <option value="{{ $key }}" @selected(old('warna', 'blue') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('warna')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                    <label class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-2.5">
                        <span>
                            <span class="block text-sm font-semibold text-slate-700">Aktifkan kategori</span>
                            <span class="block text-[11px] text-slate-400">Langsung tampil di formulir pengaduan.</span>
                        </span>
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true)) class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    </label>
                    <button type="submit" class="btn-primary w-full"><i data-lucide="plus" class="h-4 w-4"></i> Tambah Kategori</button>
                </form>
            </div>

            <div class="mt-4 rounded-2xl border border-blue-200 bg-blue-50 p-4">
                <div class="flex items-center gap-2 text-xs font-bold text-blue-800"><i data-lucide="info" class="h-4 w-4"></i> Tentang kategori</div>
                <p class="mt-1 text-[11px] leading-relaxed text-blue-700">
                    Kategori yang sudah digunakan pada pengaduan tidak dapat dihapus permanen, hanya dinonaktifkan agar riwayat laporan tetap utuh.
                </p>
            </div>
        </div>

        <div class="xl:col-span-2">
            <div class="card">
                <div class="card-header">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-600"><i data-lucide="tags" class="h-5 w-5"></i></span>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Daftar Kategori</h3>
                            <p class="text-xs text-slate-500">{{ $kategori->total() }} kategori terdaftar</p>
                        </div>
                    </div>
                    <span class="badge bg-slate-100 text-slate-600 ring-slate-200">Kelola label</span>
                </div>

                <div class="table-wrap">
                    @if ($kategori->isNotEmpty())
                        <table class="table-base">
                            <thead>
                                <tr>
                                    <th>Kategori</th>
                                    <th>Pengaduan</th>
                                    <th>Status</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($kategori as $item)
                                    <tr>
                                        <td>
                                            <div class="flex items-start gap-2.5">
                                                <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full {{ $warnaPreview[$item->warna] ?? 'bg-blue-500' }}"></span>
                                                <div class="min-w-0">
                                                    <p class="text-xs font-bold text-slate-800">{{ $item->nama }}</p>
                                                    <p class="mt-0.5 max-w-xs text-[10px] leading-relaxed text-slate-400">{{ $item->deskripsi ?: 'Tanpa deskripsi.' }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-slate-100 text-slate-600 ring-slate-200"><i data-lucide="folder" class="h-3 w-3"></i> {{ $item->pengaduan_count }} laporan</span>
                                        </td>
                                        <td>
                                            @if ($item->is_active)
                                                <span class="badge bg-emerald-50 text-emerald-700 ring-emerald-600/20"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Aktif</span>
                                            @else
                                                <span class="badge bg-slate-100 text-slate-500 ring-slate-200"><span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span> Nonaktif</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            <div class="flex items-center justify-end gap-1.5">
                                                <button type="button" class="btn-icon h-8 w-8" title="Edit kategori"
                                                        data-edit-kategori
                                                        data-action="{{ route('admin.kategori.update', $item) }}"
                                                        data-nama="{{ $item->nama }}"
                                                        data-deskripsi="{{ $item->deskripsi }}"
                                                        data-warna="{{ $item->warna }}"
                                                        data-active="{{ $item->is_active ? '1' : '0' }}">
                                                    <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                                </button>
                                                <form id="toggle-kategori-{{ $item->id }}" method="POST" action="{{ route('admin.kategori.toggle', $item) }}">
                                                    @csrf
                                                    <button type="button" class="btn-icon h-8 w-8" title="{{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"
                                                            data-confirm data-form="toggle-kategori-{{ $item->id }}"
                                                            data-title="{{ $item->is_active ? 'Nonaktifkan Kategori' : 'Aktifkan Kategori' }}"
                                                            data-message="{{ $item->is_active ? 'Kategori tidak akan tampil pada formulir pengaduan baru.' : 'Kategori akan kembali tampil pada formulir pengaduan.' }}"
                                                            data-ok="Ya, Lanjutkan" data-danger="{{ $item->is_active ? 'true' : 'false' }}">
                                                        <i data-lucide="{{ $item->is_active ? 'toggle-right' : 'toggle-left' }}" class="h-3.5 w-3.5"></i>
                                                    </button>
                                                </form>
                                                <form id="hapus-kategori-{{ $item->id }}" method="POST" action="{{ route('admin.kategori.destroy', $item) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn-icon h-8 w-8 hover:!border-red-200 hover:!bg-red-50 hover:!text-red-600" title="Hapus kategori"
                                                            data-confirm data-form="hapus-kategori-{{ $item->id }}"
                                                            data-title="Hapus Kategori"
                                                            data-message="Kategori {{ $item->nama }} akan dihapus. Jika sudah dipakai pengaduan, kategori hanya dinonaktifkan."
                                                            data-ok="Ya, Hapus">
                                                        <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <x-empty-state icon="tags" title="Belum ada kategori" description="Tambahkan kategori melalui formulir di samping." />
                    @endif
                </div>

                @if ($kategori->hasPages())
                    <div class="border-t border-slate-100 px-5 py-4">{{ $kategori->links() }}</div>
                @endif
            </div>
        </div>
    </div>

    <div id="kategori-edit-modal" class="fixed inset-0 z-[85] hidden">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" data-close-kategori></div>
        <div class="absolute inset-x-4 top-1/2 mx-auto max-w-lg -translate-y-1/2 rounded-3xl bg-white shadow-2xl sm:inset-x-auto sm:left-1/2 sm:w-full sm:-translate-x-1/2">
            <form id="kategori-edit-form" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-50 text-brand-600"><i data-lucide="tag" class="h-4 w-4"></i></span>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Edit Kategori</h3>
                            <p class="text-xs text-slate-500">Perbarui nama, warna, dan status kategori.</p>
                        </div>
                    </div>
                    <button type="button" class="btn-icon h-8 w-8" data-close-kategori aria-label="Tutup"><i data-lucide="x" class="h-4 w-4"></i></button>
                </div>
                <div class="space-y-4 p-5">
                    <div>
                        <label for="edit-nama" class="label">Nama kategori <span class="text-red-500">*</span></label>
                        <input id="edit-nama" name="nama" type="text" required maxlength="100" class="input" placeholder="Nama kategori">
                    </div>
                    <div>
                        <label for="edit-deskripsi" class="label">Deskripsi</label>
                        <textarea id="edit-deskripsi" name="deskripsi" rows="3" maxlength="500" class="input resize-y" placeholder="Deskripsi kategori..."></textarea>
                    </div>
                    <div>
                        <label for="edit-warna" class="label">Warna label <span class="text-red-500">*</span></label>
                        <select id="edit-warna" name="warna" required class="input">
                            @foreach (\App\Models\KategoriBullying::warnaOptions() as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <label class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-2.5">
                        <span class="text-sm font-semibold text-slate-700">Kategori aktif</span>
                        <input id="edit-active" type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    </label>
                </div>
                <div class="flex items-center justify-end gap-2 border-t border-slate-100 px-5 py-4">
                    <button type="button" class="btn-secondary" data-close-kategori>Batal</button>
                    <button type="submit" class="btn-primary"><i data-lucide="save" class="h-4 w-4"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('kategori-edit-modal');
            const form = document.getElementById('kategori-edit-form');
            const nama = document.getElementById('edit-nama');
            const deskripsi = document.getElementById('edit-deskripsi');
            const warna = document.getElementById('edit-warna');
            const active = document.getElementById('edit-active');

            const openModal = (button) => {
                if (!modal || !form) return;
                form.action = button.dataset.action;
                nama.value = button.dataset.nama || '';
                deskripsi.value = button.dataset.deskripsi || '';
                warna.value = button.dataset.warna || 'blue';
                active.checked = button.dataset.active === '1';
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
                nama.focus();
            };

            const closeModal = () => {
                modal?.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            };

            document.querySelectorAll('[data-edit-kategori]').forEach((button) => {
                button.addEventListener('click', () => openModal(button));
            });
            document.querySelectorAll('[data-close-kategori]').forEach((button) => {
                button.addEventListener('click', closeModal);
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') closeModal();
            });
        });
    </script>
@endpush
