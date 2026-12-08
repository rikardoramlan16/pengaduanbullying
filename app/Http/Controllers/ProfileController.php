<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user()->load(['siswa', 'guruBk']);

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $rules = [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        if ($user->isSiswa()) {
            $rules += [
                'nis' => ['nullable', 'string', 'max:30', Rule::unique('siswa', 'nis')->ignore($user->siswa?->id)],
                'kelas' => ['nullable', 'string', 'max:50'],
                'jenis_kelamin' => ['nullable', 'in:L,P'],
                'tanggal_lahir' => ['nullable', 'date', 'before:today'],
                'alamat' => ['nullable', 'string', 'max:500'],
            ];
        } elseif ($user->isGuruBk()) {
            $rules += [
                'nip' => ['nullable', 'string', 'max:30', Rule::unique('guru_bk', 'nip')->ignore($user->guruBk?->id)],
                'jabatan' => ['nullable', 'string', 'max:100'],
                'alamat' => ['nullable', 'string', 'max:500'],
            ];
        }

        $validated = $request->validate($rules);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        $user->save();

        if ($user->isSiswa()) {
            $user->siswa()->updateOrCreate([], [
                'nis' => $validated['nis'] ?? null,
                'kelas' => $validated['kelas'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
            ]);
        } elseif ($user->isGuruBk()) {
            $user->guruBk()->updateOrCreate([], [
                'nip' => $validated['nip'] ?? null,
                'jabatan' => $validated['jabatan'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
            ]);
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $request->user()->update(['password' => $validated['password']]);

        return back()->with('success', 'Kata sandi berhasil diperbarui.');
    }
}
