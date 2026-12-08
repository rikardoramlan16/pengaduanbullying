<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', User::ROLE_SISWA)->with('siswa');

        if ($request->filled('q')) {
            $term = $request->q;
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
                    ->orWhereHas('siswa', fn ($s) => $s->where('nis', 'like', "%{$term}%")->orWhere('kelas', 'like', "%{$term}%"));
            });
        }

        if ($request->filled('kelas')) {
            $query->whereHas('siswa', fn ($s) => $s->where('kelas', $request->kelas));
        }

        $siswa = $query->latest()->paginate(10)->withQueryString();
        $kelasList = Siswa::whereNotNull('kelas')->distinct()->orderBy('kelas')->pluck('kelas');

        return view('admin.siswa.index', [
            'siswa' => $siswa,
            'kelasList' => $kelasList,
            'totalSiswa' => User::where('role', User::ROLE_SISWA)->count(),
            'totalAktif' => User::where('role', User::ROLE_SISWA)->where('is_active', true)->count(),
        ]);
    }

    public function create()
    {
        return view('admin.siswa.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        DB::transaction(function () use ($request, $validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => User::ROLE_SISWA,
                'phone' => $validated['phone'] ?? null,
                'is_active' => $request->boolean('is_active', true),
                'password' => $validated['password'],
            ]);

            Siswa::create([
                'user_id' => $user->id,
                'nis' => $validated['nis'] ?? null,
                'kelas' => $validated['kelas'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
            ]);
        });

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(User $siswa)
    {
        abort_unless($siswa->isSiswa(), 404);
        $siswa->load('siswa');

        return view('admin.siswa.edit', compact('siswa'));
    }

    public function update(Request $request, User $siswa)
    {
        abort_unless($siswa->isSiswa(), 404);

        $validated = $request->validate($this->rules($siswa));

        DB::transaction(function () use ($request, $siswa, $validated) {
            $siswa->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'is_active' => $request->boolean('is_active'),
            ]);

            if (! empty($validated['password'])) {
                $siswa->password = $validated['password'];
                $siswa->save();
            }

            $siswa->siswa()->updateOrCreate([], [
                'nis' => $validated['nis'] ?? null,
                'kelas' => $validated['kelas'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
            ]);
        });

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(User $siswa)
    {
        abort_unless($siswa->isSiswa(), 404);

        if (Pengaduan::where('user_id', $siswa->id)->exists()) {
            $siswa->update(['is_active' => false]);

            return back()->with('info', 'Siswa memiliki riwayat pengaduan, sehingga akun dinonaktifkan (data pengaduan tetap tersimpan).');
        }

        if ($siswa->avatar) {
            Storage::disk('public')->delete($siswa->avatar);
        }

        $siswa->delete();

        return back()->with('success', 'Data siswa berhasil dihapus.');
    }

    public function toggleActive(User $siswa)
    {
        abort_unless($siswa->isSiswa(), 404);
        $siswa->update(['is_active' => ! $siswa->is_active]);

        return back()->with('success', 'Status akun siswa berhasil diubah.');
    }

    private function rules(?User $siswa = null): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($siswa?->id)],
            'password' => [$siswa ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:30'],
            'nis' => ['nullable', 'string', 'max:30', Rule::unique('siswa', 'nis')->ignore($siswa?->siswa?->id)],
            'kelas' => ['nullable', 'string', 'max:50'],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
