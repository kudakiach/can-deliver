<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MeasureResponseTime
{
    public function handle(Request $request, Closure $next): Response
    {
        $start = microtime(true);

        $response = $next($request);

        $end = microtime(true);

        $duration = round(($end - $start) * 1000, 2);

        // Add response time to the response headers
        $response->headers->set(
            'X-Response-Time',
            $duration . ' ms'
        );

        // Log response time
        logger()->info('Page response time', [
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'duration_ms' => $duration,
        ]);

        return $response;
    }
}