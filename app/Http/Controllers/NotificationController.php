<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use App\Support\DateFmt;
use App\Support\Notify;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    private function prefix(Request $request): string
    {
        return $request->user()->isStudent() ? 'student' : 'admin';
    }

    // the full list (the bell's panel shows the newest ones)
    public function index(Request $request)
    {
        $user = $request->user();

        return view('notifications.index', [
            'items'  => UserNotification::where('user_id', $user->id)->orderByDesc('id')->paginate(20),
            'prefix' => $this->prefix($request),
            'layout' => $user->isStudent() ? 'layouts.student' : 'layouts.app',
            'unread' => Notify::unread($user),
        ]);
    }

    // What the bell asks every few seconds. ?mode=count is the very light version (only two numbers);
    // without it the newest 15 notifications come with it, for the panel.
    public function feed(Request $request)
    {
        $user = $request->user();
        $base = UserNotification::where('user_id', $user->id);

        $payload = [
            'unread' => (clone $base)->whereNull('read_at')->count(),
            'latest' => (int) (clone $base)->max('id'),
        ];

        if ($user->isStudent()) {
            $payload['inbox'] = \App\Support\Inbox::unread($user);
        }

        if ($request->query('mode') === 'count') {
            return response()->json($payload);
        }

        $prefix = $this->prefix($request);

        $payload['items'] = (clone $base)->orderByDesc('id')->limit(15)->get()->map(fn ($n) => [
            'id'    => $n->id,
            'title' => $n->title,
            'body'  => $n->body,
            'read'  => $n->read_at !== null,
            'ago'   => $n->created_at ? $n->created_at->diffForHumans() : '',
            'time'  => $n->created_at ? DateFmt::stamp($n->created_at) : '',
            'open'  => route($prefix . '.notifications.open', $n->id),
        ])->values()->all();

        return response()->json($payload);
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

        return redirect()->route($this->prefix($request) . '.notifications');
    }

    public function readAll(Request $request)
    {
        UserNotification::where('user_id', $request->user()->id)->whereNull('read_at')->update(['read_at' => now()]);
        Notify::forget();

        if ($request->expectsJson()) {
            return response()->json(['unread' => 0]);
        }

        return back()->with('success', 'All notifications were marked as read.');
    }
}