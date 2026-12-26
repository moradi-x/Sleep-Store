<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::guard()->check()) {
            return redirect()->route(
                $role === 'admin' ? 'admin.login' : 'login'
            );
        }

        $user = Auth::guard()->user();

        if ($user->role !== $role) {
            abort(403, 'شما اجازه دسترسی به این بخش را ندارید.');
        }

        if (!$user->is_active) {
            Auth::guard()->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route(
                $role === 'admin' ? 'admin.login' : 'login'
            );
        }

        return $next($request);
    }
}