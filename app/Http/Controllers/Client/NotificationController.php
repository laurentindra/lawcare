<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\ClientNotification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = ClientNotification::where('user_id', Auth::id())->latest()->get();
        return view('client.notifications.index', compact('notifications'));
    }

    public function markRead(ClientNotification $notification)
    {
        abort_unless($notification->user_id === Auth::id(), 403);
        $notification->update(['read_at' => now()]);

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllRead()
    {
        ClientNotification::where('user_id', Auth::id())->whereNull('read_at')->update(['read_at' => now()]);
        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function destroy(ClientNotification $notification)
    {
        abort_unless($notification->user_id === Auth::id(), 403);
        $notification->delete();

        return back()->with('success', 'Notifikasi dihapus.');
    }
}