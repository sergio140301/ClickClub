<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminComentarioController extends Controller
{

    public function index(Request $request)
    {
        abort_unless(Auth::check() && Auth::user()->rol === 'ADMIN', 403);

        $order = $request->query('order', 'recent'); // recent, old, best
        $q     = $request->query('q'); // búsqueda por texto

        $comentarios = Comentario::with('users')
            ->when($q, function ($query) use ($q) {
                $query->where(function ($subquery) use ($q) {
                    $subquery->where('comentario', 'like', "%{$q}%")
                             ->orWhereHas('users', function ($userQuery) use ($q) {
                                 $userQuery->where('name', 'like', "%{$q}%");
                             });
                });
            })
            ->when($order === 'old', fn ($query) => $query->oldest())
            ->when($order === 'best', fn ($query) => $query->orderByDesc('valoracion'))
            ->when($order === 'recent', fn ($query) => $query->latest())
            ->paginate(10)
            ->appends(compact('order', 'q'));

        return view('admin.comentarios.index', compact('comentarios', 'order', 'q'))
               ->with('status', 'all');
    }

    /* ELIMINAR COMENTARIO */
    public function destroy(Comentario $comentario)
    {
        abort_unless(Auth::check() && Auth::user()->rol === 'ADMIN', 403);

        $comentario->delete();

        return back()->with('success', 'Comentario eliminado');
    }
}
