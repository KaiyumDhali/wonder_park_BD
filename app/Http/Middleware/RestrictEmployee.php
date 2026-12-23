<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// Shudhu "employee" role wala user nijer page (my.*) ar chat chhara ar kothao jete parbe na
class RestrictEmployee
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user || $user->getRoleNames()->all() !== ['employee']) {
            return $next($request);
        }

        if ($request->routeIs('my.*', 'logout', 'login', 'password.*', 'verification.*', 'task_notifications', 'task_notifications.read') || $request->is('lang/*', 'chat/*')) {
            return $next($request);
        }

        abort_unless($request->isMethod('GET') && !$request->ajax() && !$request->expectsJson(), 403);

        return redirect()->route('my.dashboard');
    }
}
