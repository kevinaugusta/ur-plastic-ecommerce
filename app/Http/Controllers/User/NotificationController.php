<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $query = Notification::forUser(auth()->id());

        if ($request->has('type') && $request->type) {
            if ($request->type === 'starred') {
                $query->where('is_starred', true);
            } elseif ($request->type === 'archived') {
                $query->where('is_archived', true);
            } else {
                $query->where('type', $request->type)->where('is_archived', false);
            }
        } else {
            $query->where('is_archived', false);
        }

        if ($request->has('search') && $request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $notifications = $query->latest()->paginate(20);

        $inboxCount = Notification::forUser(auth()->id())->where('is_archived', false)->unread()->count();
        $starredCount = Notification::forUser(auth()->id())->where('is_starred', true)->count();

        return view('user.notifications.index', compact('notifications', 'inboxCount', 'starredCount'));
    }

    public function markRead($id)
    {
        Notification::forUser(auth()->id())->where('id', $id)->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }

    public function toggleStar($id)
    {
        $notif = Notification::forUser(auth()->id())->where('id', $id)->firstOrFail();
        $notif->update(['is_starred' => !$notif->is_starred]);
        return response()->json(['success' => true, 'is_starred' => $notif->is_starred]);
    }

    public function archive($id)
    {
        Notification::forUser(auth()->id())->where('id', $id)->update(['is_archived' => true]);
        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        Notification::forUser(auth()->id())->where('id', $id)->delete();
        return response()->json(['success' => true]);
    }
}
