<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Verifica si el usuario está autenticado y si tiene rol 'ADMIN'
        if (Auth::check() && Auth::user()->rol === 'ADMIN') {
            return $next($request);
        }

        // Si no es admin, redirige a la página de inicio o a donde quieras
        return redirect('/')->with('error', 'No tienes permiso para acceder a esta área.');
    }
}
