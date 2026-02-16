<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        if (!$request->user()->hasRole($role)) {
            Log::warning("Unauthorized Access Attempt", [
                'user_id' => $request->user()->id,
                'required_role' => $role,
                'user_role' => $request->user()->role,
                'ip' => $request->ip()
            ]);

            abort(Response::HTTP_FORBIDDEN, "Access Denied: Required role '{$role}' is missing.");
        }

        return $next($request);
    }
}