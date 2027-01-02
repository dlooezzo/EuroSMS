<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnalyticsEvent;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function index(Request $request): View
    {
        $start = $request->date('from')?->startOfDay() ?? now()->subDays(30)->startOfDay();
        $end = $request->date('to')?->endOfDay() ?? now()->endOfDay();

        $events = AnalyticsEvent::query()
            ->whereBetween('occurred_on', [$start->toDateString(), $end->toDateString()])
            ->get();
        $summary = [
            'views' => $events->count(),
            'days' => $events->groupBy('occurred_on')->count(),
            'popular' => $events->groupBy('path')->sortByDesc->count()->take(10),
        ];
        $daily = $events->groupBy(fn ($event): string => $event->occurred_on->format('Y-m-d'))
            ->map->count()
            ->sortKeys();

        return view('admin.analytics', compact('summary', 'daily', 'start', 'end'));
    }
}
