<?php

namespace App\Http\Controllers;

use App\Models\BuktiPengaduan;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BuktiController extends Controller
{
    public function show(Request $request, Pengaduan $pengaduan, BuktiPengaduan $bukti)
    {
        abort_unless($pengaduan->canBeViewedBy($request->user()), 403, 'Anda tidak berwenang mengakses berkas ini.');
        abort_unless($bukti->pengaduan_id === $pengaduan->id, 404);
        abort_unless(Storage::disk('local')->exists($bukti->path), 404);

        return response()->file(Storage::disk('local')->path($bukti->path), [
            'Content-Type' => $bukti->mime_type ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="'.$bukti->nama_file.'"',
        ]);
    }
}
