<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    
    public function index()
    {
        $teacher = Auth::user()->teacherProfile;

        $notifications = Notification::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        $unreadCount = Notification::where('user_id', Auth::id())
            ->whereNull('read_at')
            ->count();

        return view('teacher.notifications.index', compact(
            'teacher',
            'notifications',
            'unreadCount'
        ));
    }
        
    public function markAsRead($id)
    {
        $notification = Notification::where('user_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();

        $notification->update([
            'read_at' => now(),
        ]);

        return back()->with('success', 'Notifikasi telah dibaca.');
    }

    
    public function markAllAsRead()
    {
        Notification::where('user_id', Auth::id())
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);

        return back()->with('success', 'Semua notifikasi telah dibaca.');
    }
}