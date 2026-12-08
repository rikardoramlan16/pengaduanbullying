<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Pesan;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function __construct(private NotificationService $notifications)
    {
    }

    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isSiswa()) {
            $query = Pengaduan::where('user_id', $user->id)
                ->where(function ($q) {
                    $q->whereNotNull('assigned_guru_id')->orWhereHas('pesan');
                });
        } elseif ($user->isGuruBk()) {
            $query = Pengaduan::where('assigned_guru_id', $user->id);
        } else {
            abort(403);
        }

        $conversations = $query->with(['kategori', 'assignedGuru', 'user', 'pesan.sender'])
            ->withCount(['pesan as unread_count' => fn ($q) => $q->where('receiver_id', $user->id)->whereNull('dibaca_at')])
            ->latest()
            ->paginate(10);

        return view('messages.index', compact('conversations'));
    }

    public function show(Request $request, Pengaduan $pengaduan)
    {
        $user = $request->user();
        $this->authorizeConversation($user, $pengaduan);

        $pengaduan->load(['kategori', 'assignedGuru', 'user', 'pesan.sender']);

        Pesan::where('pengaduan_id', $pengaduan->id)
            ->where('receiver_id', $user->id)
            ->whereNull('dibaca_at')
            ->update(['dibaca_at' => now()]);

        return view('messages.show', compact('pengaduan'));
    }

    public function store(Request $request, Pengaduan $pengaduan)
    {
        $user = $request->user();
        $this->authorizeConversation($user, $pengaduan);

        $validated = $request->validate([
            'isi' => ['required', 'string', 'min:1', 'max:2000'],
        ], [
            'isi.required' => 'Pesan tidak boleh kosong.',
            'isi.max' => 'Pesan maksimal 2000 karakter.',
        ]);

        $pengaduan->loadMissing('assignedGuru', 'user');

        if ($user->isSiswa()) {
            abort_unless($pengaduan->assignedGuru, 403, 'Pesan dapat dikirim setelah Guru BK ditugaskan.');
            $receiver = $pengaduan->assignedGuru;
        } else {
            $receiver = $pengaduan->user;
        }

        Pesan::create([
            'pengaduan_id' => $pengaduan->id,
            'sender_id' => $user->id,
            'receiver_id' => $receiver->id,
            'isi' => $validated['isi'],
        ]);

        $this->notifications->newMessage($pengaduan, $user, $receiver);

        return back()->with('success', 'Pesan berhasil dikirim.');
    }

    private function authorizeConversation($user, Pengaduan $pengaduan): void
    {
        if ($user->isSiswa()) {
            abort_unless($pengaduan->user_id === $user->id, 403, 'Anda tidak berhak mengakses percakapan ini.');
        } elseif ($user->isGuruBk()) {
            abort_unless($pengaduan->assigned_guru_id === $user->id, 403, 'Ambil alih pengaduan terlebih dahulu untuk berkomunikasi.');
        } else {
            abort(403);
        }
    }
}
