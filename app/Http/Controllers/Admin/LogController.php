<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Support\CourseScope;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LogController extends Controller
{
    private function day(?string $value, bool $end): ?Carbon
    {
        if (!$value || strtotime($value) === false) {
            return null;
        }

        $date = Carbon::parse($value, config('display.timezone', 'Asia/Dhaka'));

        return ($end ? $date->endOfDay() : $date->startOfDay())->utc();
    }

    public function index(Request $request)
    {
        $actor = $request->user();
        $query = ActivityLog::query();

        // a moderator limited to courses only sees what they did themselves
        if (CourseScope::isLimited($actor)) {
            $query->where('user_id', $actor->id);
        }

        $categories = (clone $query)->selectRaw("DISTINCT SUBSTRING_INDEX(action, '.', 1) AS category")->orderBy('category')->pluck('category')->all();

        if (in_array($request->query('role'), ['admin', 'moderator', 'student'], true)) {
            $query->where('role', $request->query('role'));
        }

        if ($request->filled('category') && in_array($request->query('category'), $categories, true)) {
            $query->where('action', 'like', $request->query('category') . '.%');
        }

        if ($request->filled('who')) {
            $query->where('user_name', 'like', '%' . trim((string) $request->query('who')) . '%');
        }

        if ($from = $this->day($request->query('from'), false)) {
            $query->where('created_at', '>=', $from);
        }

        if ($to = $this->day($request->query('to'), true)) {
            $query->where('created_at', '<=', $to);
        }

        if ($request->filled('q')) {
            $like = '%' . trim((string) $request->query('q')) . '%';

            $query->where(function ($w) use ($like) {
                $w->where('description', 'like', $like)
                    ->orWhere('action', 'like', $like)
                    ->orWhere('user_name', 'like', $like)
                    ->orWhere('ip', 'like', $like);
            });
        }

        return view('admin.logs.index', [
            'logs'       => $query->orderByDesc('id')->paginate(50)->withQueryString(),
            'categories' => $categories,
            'limited'    => CourseScope::isLimited($actor),
        ]);
    }
}