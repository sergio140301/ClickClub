<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    
    public function showLoginForm()
    {
        return view('auth.login');
    }


    public function login(Request $request)
    {
        // Validar datos
        $credentials = $request->validate([
            'user' => 'required|string',
            'passw' => 'required|string',
        ]);
        

        // Buscar usuario por nombre
        $usuario = Usuario::where('user', $credentials['user'])->first();

  
        if ($usuario && Hash::check($credentials['passw'], $usuario->passw)) {
            // Guardar info 
            Session::put('usuario_id', $usuario->usuario_id);
            Session::put('user', $usuario->user);
            
            return redirect()->intended('/'); 
        }
 
        return back()->withErrors(['user' => 'Usuario o contraseña incorrectos'])->withInput();
    }

    public function logout(Request $request)
    {
        Session::flush();
        return redirect('/login');
    }
}
