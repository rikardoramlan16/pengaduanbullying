<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public const KEYS = [
        'school_name',
        'school_address',
        'school_phone',
        'school_email',
        'app_description',
        'urgent_hotline',
        'anonymous_enabled',
    ];

    public function index()
    {
        $settings = [];
        foreach (self::KEYS as $key) {
            $settings[$key] = Pengaturan::get($key);
        }

        return view('admin.pengaturan.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'school_name' => ['required', 'string', 'max:150'],
            'school_address' => ['nullable', 'string', 'max:500'],
            'school_phone' => ['nullable', 'string', 'max:50'],
            'school_email' => ['nullable', 'email', 'max:150'],
            'app_description' => ['nullable', 'string', 'max:500'],
            'urgent_hotline' => ['nullable', 'string', 'max:100'],
            'anonymous_enabled' => ['nullable', 'boolean'],
        ]);

        foreach (self::KEYS as $key) {
            $value = $key === 'anonymous_enabled'
                ? ($request->boolean('anonymous_enabled') ? '1' : '0')
                : ($validated[$key] ?? '');

            Pengaturan::set($key, $value);
        }

        return back()->with('success', 'Pengaturan aplikasi berhasil disimpan.');
    }
}
