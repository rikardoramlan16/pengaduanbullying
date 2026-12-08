<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GuruBk;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class GuruBkController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', User::ROLE_GURU_BK)->with('guruBk');

        if ($request->filled('q')) {
            $term = $request->q;
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
                    ->orWhereHas('guruBk', fn ($g) => $g->where('nip', 'like', "%{$term}%")->orWhere('jabatan', 'like', "%{$term}%"));
            });
        }

        $guru = $query->latest()->paginate(10)->withQueryString();

        $handledCounts = Pengaduan::whereNotNull('assigned_guru_id')
            ->selectRaw('assigned_guru_id, count(*) as total')
            ->groupBy('assigned_guru_id')
            ->pluck('total', 'assigned_guru_id');

        return view('admin.guru.index', [
            'guru' => $guru,
            'totalGuru' => User::where('role', User::ROLE_GURU_BK)->count(),
            'totalAktif' => User::where('role', User::ROLE_GURU_BK)->where('is_active', true)->count(),
            'handledCounts' => $handledCounts,
        ]);
    }

    public function create()
    {
        return view('admin.guru.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => User::ROLE_GURU_BK,
                'phone' => $validated['phone'] ?? null,
                'is_active' => true,
                'password' => $validated['password'],
            ]);

            GuruBk::create([
                'user_id' => $user->id,
                'nip' => $validated['nip'] ?? null,
                'jabatan' => $validated['jabatan'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
            ]);
        });

        return redirect()->route('admin.guru.index')->with('success', 'Data Guru BK berhasil ditambahkan.');
    }

    public function edit(User $guru)
    {
        abort_unless($guru->isGuruBk(), 404);
        $guru->load('guruBk');

        return view('admin.guru.edit', compact('guru'));
    }

    public function update(Request $request, User $guru)
    {
        abort_unless($guru->isGuruBk(), 404);

        $validated = $request->validate($this->rules($guru));

        DB::transaction(function () use ($request, $guru, $validated) {
            $guru->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'is_active' => $request->boolean('is_active'),
            ]);

            if (! empty($validated['password'])) {
                $guru->password = $validated['password'];
                $guru->save();
            }

            $guru->guruBk()->updateOrCreate([], [
                'nip' => $validated['nip'] ?? null,
                'jabatan' => $validated['jabatan'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
            ]);
        });

        return redirect()->route('admin.guru.index')->with('success', 'Data Guru BK berhasil diperbarui.');
    }

    public function destroy(User $guru)
    {
        abort_unless($guru->isGuruBk(), 404);

        if (Pengaduan::where('assigned_guru_id', $guru->id)->exists()) {
            $guru->update(['is_active' => false]);

            return back()->with('info', 'Guru BK masih memiliki riwayat penanganan, sehingga akun dinonaktifkan (data tetap tersimpan).');
        }

        if ($guru->avatar) {
            Storage::disk('public')->delete($guru->avatar);
        }

        $guru->delete();

        return back()->with('success', 'Data Guru BK berhasil dihapus.');
    }

    private function rules(?User $guru = null): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($guru?->id)],
            'password' => [$guru ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:30'],
            'nip' => ['nullable', 'string', 'max:30', Rule::unique('guru_bk', 'nip')->ignore($guru?->guruBk?->id)],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
