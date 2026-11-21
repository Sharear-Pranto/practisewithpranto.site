<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use App\Support\Notify;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('notifications.index', [
            'items'  => UserNotification::where('user_id', $user->id)->orderByDesc('id')->paginate(20),
            'prefix' => $user->isStudent() ? 'student' : 'admin',
            'layout' => $user->isStudent() ? 'layouts.student' : 'layouts.app',
            'unread' => Notify::unread($user),
        ]);
    }

    // Marks one of your own notifications as read and goes to the page it is about.
    public function open(Request $request, int $notification)
    {
        $user = $request->user();
        $item = UserNotification::where('user_id', $user->id)->findOrFail($notification);

        if (!$item->read_at) {
            $item->forceFill(['read_at' => now()])->save();
            Notify::forget();
        }

        $path = (string) $item->url;

        if ($path !== '' && str_starts_with($path, '/') && !str_starts_with($path, '//')) {
            return redirect($request->getSchemeAndHttpHost() . $path);
        }

        return redirect()->route(($user->isStudent() ? 'student' : 'admin') . '.notifications');
    }

    public function readAll(Request $request)
    {
        UserNotification::where('user_id', $request->user()->id)->whereNull('read_at')->update(['read_at' => now()]);
        Notify::forget();

        return back()->with('success', 'All notifications were marked as read.');
    }
}