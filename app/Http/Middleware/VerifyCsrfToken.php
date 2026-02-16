<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     * 
     * Note: Only exclude routes that truly need to be stateless (webhooks, APIs)
     * All user-facing routes should include CSRF protection.
     */
    protected $except = [
        // Add any webhook or external API endpoints here
        // 'webhook/*',
        // 'api/external/*',
    ];

    /**
     * Handle an incoming request.
     */
    public function handle($request, Closure $next)
    {
        try {
            return parent::handle($request, $next);
        } catch (TokenMismatchException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'CSRF token mismatch. Please refresh the page and try again.',
                    'error' => 'csrf_mismatch'
                ], 419);
            }

            return redirect()
                ->back()
                ->with('error', 'Your session has expired. Please refresh the page and try again.')
                ->withInput();
        }
    }
}
