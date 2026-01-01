<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class RateLimitMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $limiter = 'api'): Response
    {
        // Obtenir le limiter depuis le RateLimiter
        $limiter = RateLimiter::limiter($limiter);

        if ($limiter && ! RateLimiter::attempt($limiter, 1)) {
            return $this->buildResponse($request, $limiter);
        }

        return $next($request);
    }

    /**
     * Build the rate limit exceeded response.
     */
    private function buildResponse(Request $request, Limit $limiter): Response
    {
        $retryAfter = RateLimiter::availableIn($limiter->key);

        return response()->json([
            'success' => false,
            'message' => 'Trop de requêtes. Veuillez ralentir.',
            'error_code' => 'RATE_LIMIT_EXCEEDED',
            'retry_after' => $retryAfter,
        ], 429, [
            'Retry-After' => $retryAfter,
            'X-RateLimit-Limit' => $limiter->limit,
            'X-RateLimit-Remaining' => max(0, $limiter->limit - 1),
            'X-RateLimit-Reset' => now()->addSeconds($retryAfter)->timestamp,
        ]);
    }
}
