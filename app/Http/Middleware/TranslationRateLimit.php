<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class TranslationRateLimit
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $key = 'translation_rate_limit_' . $request->ip();
        $attempts = Cache::get($key, 0);
        
        // Rate limit: 60 requests per minute
        if ($attempts >= 60) {
            return response()->json([
                'success' => false,
                'error' => 'Rate limit exceeded. Please try again later.',
                'retry_after' => 60
            ], 429);
        }
        
        // Increment counter
        Cache::put($key, $attempts + 1, 60); // 60 seconds
        
        return $next($request);
    }
}
