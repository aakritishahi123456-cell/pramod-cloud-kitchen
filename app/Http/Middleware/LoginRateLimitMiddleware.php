<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class LoginRateLimitMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $key = 'login-attempt:' . $request->ip();
        
        // Rate limit: 5 attempts per minute per IP
        $executed = RateLimiter::attempt(
            $key,
            $perMinute = 5,
            function() {
                // This callback is executed when the rate limit is not exceeded
            },
            $decaySeconds = 60
        );
        
        if (!$executed) {
            $seconds = RateLimiter::availableIn($key);
            
            return response()->json([
                'message' => 'Too many login attempts. Please try again in ' . $seconds . ' seconds.',
                'retry_after' => $seconds
            ], Response::HTTP_TOO_MANY_REQUESTS);
        }
        
        return $next($request);
    }
}
