<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->notifikasi();

        if ($request->get('filter') === 'unread') {
            $query->whereNull('dibaca_at');
        }

        $notifikasi = $query->paginate(15)->withQueryString();

        $unreadCount = $request->user()->notifikasi()->whereNull('dibaca_at')->count();

        return view('notifications.index', compact('notifikasi', 'unreadCount'));
    }

    public function markRead(Request $request, Notifikasi $notifikasi)
    {
        abort_unless($notifikasi->user_id === $request->user()->id, 403);

        if (! $notifikasi->dibaca_at) {
            $notifikasi->update(['dibaca_at' => now()]);
        }

        if ($notifikasi->url && str_starts_with($notifikasi->url, url('/'))) {
            return redirect($notifikasi->url);
        }

        return back();
    }

    public function markAllRead(Request $request)
    {
        $request->user()->notifikasi()->whereNull('dibaca_at')->update(['dibaca_at' => now()]);

        return back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    }
}
