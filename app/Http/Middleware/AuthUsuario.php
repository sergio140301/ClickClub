<?php

// app/Http/Middleware/AuthUsuario.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthUsuario
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->session()->has('usuario_id')) {
            return redirect()->route('formularioLogin');
        }
        return $next($request);
    }
    
}
