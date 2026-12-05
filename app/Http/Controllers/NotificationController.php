<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Menampilkan notifikasi milik customer yang sedang login
    public function index()
    {
        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->paginate(10);

        $unreadCount = auth()->user()
            ->notifications()
            ->whereNull('read_at')
            ->count();

        return view('notifications.index', compact(
            'notifications',
            'unreadCount'
        ));
    }

    // Menandai satu notifikasi sebagai sudah dibaca
    public function markAsRead(UserNotification $notification)
    {
        $ownedNotification = auth()->user()
            ->notifications()
            ->findOrFail($notification->id);

        if (!$ownedNotification->read_at) {
            $ownedNotification->update([
                'read_at' => now(),
            ]);
        }

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    // Menandai semua notifikasi sebagai sudah dibaca
    public function markAllAsRead()
    {
        auth()->user()
            ->notifications()
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);

        return back()->with('success', 'Semua notifikasi sudah dibaca.');
    }
}
