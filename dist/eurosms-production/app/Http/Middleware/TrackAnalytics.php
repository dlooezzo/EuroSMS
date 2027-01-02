<?php

namespace App\Http\Middleware;

use App\Models\AnalyticsEvent;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackAnalytics
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethod('GET') || $request->ajax() || $request->is('control-panel*', 'up', 'telescope*')) {
            return $response;
        }

        if ($response->isSuccessful()) {
            AnalyticsEvent::create([
                'path' => '/'.ltrim($request->path(), '/'),
                'kind' => 'page_view',
                'occurred_on' => today(),
            ]);
        }

        return $response;
    }
}
