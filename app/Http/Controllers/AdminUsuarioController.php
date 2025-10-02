<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Preguntaf;
use Illuminate\Http\Request;   
use Illuminate\Support\Facades\Auth;

class AdminUsuarioController extends Controller
{
    public function index()
{
    $this->authorizeAdmin();

    $usuarios = User::withCount([
        // alias "pendientes_count"
        'preguntafs as pendientes_count' => fn ($q) => $q->whereNull('respuesta')
    ])->paginate(10);

    return view('admin.usuarios.index', compact('usuarios'));
}
    //  Preguntas de un usuario  
    public function preguntas(User $user, Request $request)
    {
        $this->authorizeAdmin();    

        $status = $request->query('status', 'all');  //filtro 

        $preguntas = Preguntaf::where('usuario_id', $user->usuario_id)
            ->when($status === 'answered', fn($q) => $q->whereNotNull('respuesta'))
            ->when($status === 'pending',  fn($q) => $q->whereNull   ('respuesta'))
            ->latest()
            ->paginate(8)
            ->appends(['status' => $status]);        

        return view('admin.usuarios.preguntasUser',
            compact('user', 'preguntas', 'status'));
    }
    
    private function authorizeAdmin()
    {
        abort_unless(Auth::check() && Auth::user()->rol === 'ADMIN', 403);
    }

     //elimiar
    public function destroy(User $user)
    {
        abort_unless(Auth::user()?->rol === 'ADMIN', 403);

        $user->delete();

        return back()->with('success','Pregunta eliminada');
    }
}
