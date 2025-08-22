<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $allowedRoles = ['siswa', 'koordinator_ekskul', 'koordinator_sekolah','bendahara'];

        if (!in_array($user->role, $allowedRoles)) {
            abort('Unauthorized access.');
            return redirect()->route('login');
        }

        return $next($request);
    }
}
