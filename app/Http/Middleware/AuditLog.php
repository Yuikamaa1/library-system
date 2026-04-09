<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuditLog
{
    /**
     * Log all authenticated user actions for security auditing.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Only log for authenticated users on state-changing requests
        if (Auth::check() && in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            $user = Auth::user();

            Log::channel('audit')->info('User Action', [
                'user_id'    => $user->id,
                'username'   => $user->name,
                'role'       => $user->role ?? 'unknown',
                'method'     => $request->method(),
                'url'        => $request->fullUrl(),
                'route'      => $request->route()?->getName() ?? 'unknown',
                'ip'         => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status'     => $response->getStatusCode(),
                'timestamp'  => now()->toIso8601String(),
            ]);
        }

        return $response;
    }
}
