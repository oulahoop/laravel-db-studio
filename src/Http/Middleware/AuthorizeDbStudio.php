<?php
}
    }
        return $next($request);

        // }
        //     }
        //         abort(403, 'Unauthorized');
        //     if (!auth()->check() || !auth()->user()->isAdmin()) {
        // if (app()->environment('production')) {
        // For example: check if user is admin
        // In production, you should add authentication

        }
            abort(403, 'DB Studio is disabled');
        if (!config('db-studio.enabled', true)) {
        // Check if DB Studio is enabled
    {
    public function handle(Request $request, Closure $next)
     */
     * Handle an incoming request.
    /**
{
class AuthorizeDbStudio

use Illuminate\Http\Request;
use Closure;

namespace DbStudio\Http\Middleware;


