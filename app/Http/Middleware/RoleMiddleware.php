<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        $roleNames = [
            1 => 'client',
            2 => 'master',
            3 => 'admin',
        ];

        $userRole = $roleNames[$user->role_id] ?? null;

        if (!in_array($userRole, $roles)) {
            abort(403, 'Доступ запрещён');
        }

        return $next($request);
    }
}
