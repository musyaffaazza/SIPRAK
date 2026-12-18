<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $requiredRole): Response
    {
        $user = Auth::user();
        if (!$user?->hasRole(strtolower($requiredRole))) {
            abort(403, 'Akses ditolak. Halaman ini hanya dapat diakses oleh role yang sesuai.');
        }

        return $next($request);
    }
}
