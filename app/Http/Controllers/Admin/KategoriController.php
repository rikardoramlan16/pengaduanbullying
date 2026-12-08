<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriBullying;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = KategoriBullying::withCount('pengaduan')->orderBy('nama')->paginate(10);

        return view('admin.kategori.index', compact('kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:kategori_bullying,nama'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'warna' => ['required', Rule::in(array_keys(KategoriBullying::warnaOptions()))],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'nama.unique' => 'Nama kategori sudah digunakan.',
        ]);

        KategoriBullying::create([
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'warna' => $validated['warna'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Kategori bullying berhasil ditambahkan.');
    }

    public function update(Request $request, KategoriBullying $kategori)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('kategori_bullying', 'nama')->ignore($kategori->id)],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'warna' => ['required', Rule::in(array_keys(KategoriBullying::warnaOptions()))],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $kategori->update([
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'warna' => $validated['warna'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Kategori bullying berhasil diperbarui.');
    }

    public function destroy(KategoriBullying $kategori)
    {
        if (Pengaduan::where('kategori_id', $kategori->id)->exists()) {
            $kategori->update(['is_active' => false]);

            return back()->with('info', 'Kategori sudah digunakan pada pengaduan, sehingga hanya dinonaktifkan.');
        }

        $kategori->delete();

        return back()->with('success', 'Kategori bullying berhasil dihapus.');
    }

    public function toggleActive(KategoriBullying $kategori)
    {
        $kategori->update(['is_active' => ! $kategori->is_active]);

        return back()->with('success', 'Status kategori berhasil diubah.');
    }
}
