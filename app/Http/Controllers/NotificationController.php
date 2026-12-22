<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Display all notifications (paginated) for the authenticated user.
     */
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'all'); // all | unread

        $query = Notification::where('user_id', Auth::id())
            ->latest();

        if ($filter === 'unread') {
            $query->where('is_read', false);
        }

        $notifications = $query->paginate(10)->withQueryString();
        $unreadCount   = Notification::where('user_id', Auth::id())->unread()->count();

        return view('admin.notifications.index', compact('notifications', 'unreadCount', 'filter'));
    }

    /**
     * Mark a single notification as read and optionally redirect.
     */
    public function markRead(Request $request, int $id)
    {
        $notification = Notification::where('user_id', Auth::id())->findOrFail($id);
        $notification->markAsRead();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'unread_count' => Notification::where('user_id', Auth::id())->unread()->count(),
                'action_url' => $notification->action_url
            ]);
        }

        if ($notification->action_url) {
            return redirect($notification->action_url);
        }

        return back();
    }

    /**
     * Mark all notifications as read for the authenticated user.
     */
    public function markAllRead(Request $request)
    {
        Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'unread_count' => 0]);
        }

        return back()->with('success', 'All notifications marked as read.');
    }

    /**
     * Delete a single notification.
     */
    public function destroy(int $id)
    {
        Notification::where('user_id', Auth::id())->findOrFail($id)->delete();

        return back()->with('success', 'Notification deleted.');
    }

    /**
     * Return the latest 10 unread notifications as JSON (for dropdown AJAX).
     */
    public function dropdown()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->latest()
            ->take(10)
            ->get();

        $unreadCount = Notification::where('user_id', Auth::id())->unread()->count();

        return response()->json([
            'notifications' => $notifications->map(fn($n) => [
                'id'          => $n->id,
                'type'        => $n->type,
                'type_class'  => $n->type_css_class,
                'title'       => $n->title,
                'message'     => $n->message,
                'icon'        => $n->default_icon,
                'action_url'  => $n->action_url,
                'is_read'     => $n->is_read,
                'time_ago'    => $n->created_at->diffForHumans(),
            ]),
            'unread_count' => $unreadCount,
        ]);
    }
}
