<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComentarioController extends Controller
{
    public function index(Request $request)
{
    $order      = $request->get('order', 'recent');
    $filtrarPor = $request->get('user');
    $soloMios   = $request->boolean('mine');

    $comentarios = Comentario::with('users')
        ->when($filtrarPor, function ($query) use ($filtrarPor) {
            $query->whereHas('users', function ($sub) use ($filtrarPor) {
                $sub->where('name', 'like', "%{$filtrarPor}%");
            });
        })
        ->when($soloMios, function ($query) {
            $query->where('usuario_id', Auth::id());
        })
        ->when($order === 'old', fn($query) => $query->oldest())
        ->when($order === 'best', fn($query) => $query->orderByDesc('valoracion'))
        ->when($order === 'recent', fn($query) => $query->latest())
        ->paginate(3)
        ->appends(compact('order', 'filtrarPor', 'soloMios'));

    return view('comentarios.index', [
        'comentarios' => $comentarios,
        'order'       => $order,
        'user'        => $filtrarPor,
        'mine'        => $soloMios,
    ]);
}

    public function store(Request $request)
    {
        $request->validate([
            'comentario' => 'required|string|max:255',
            'valoracion' => 'nullable|integer|min:1|max:5',
        ]);

        Comentario::create([
            'comentario' => $request->comentario,
            'valoracion' => $request->valoracion,
            'usuario_id' => Auth::id(),
        ]);

        return back()->with('success', '¡Comentario publicado!');
    }

    public function edit(Comentario $comentario)
    {
        abort_unless(Auth::id() === $comentario->usuario_id, 403);
        return view('comentarios.edit', compact('comentario'));
    }

    public function update(Request $request, Comentario $comentario)
    {
        abort_unless(Auth::id() === $comentario->usuario_id, 403);

        $request->validate([
            'comentario' => 'required|string|max:255',
            'valoracion' => 'nullable|integer|min:1|max:5',
        ]);

        $comentario->update([
            'comentario' => $request->comentario,
            'valoracion' => $request->valoracion,
        ]);

        return redirect()->route('comentarios.index', ['mine' => 1])
            ->with('success', 'Comentario actualizado correctamente.');
    }

    public function destroy(string $id)
    {
        $comentario = Comentario::where('comentario_id', '=', $id)->firstOrFail();
        abort_unless(Auth::id() === $comentario->usuario_id, 403);

        $comentario->delete();

        return redirect()->route('comentarios.index', ['mine' => 1])
            ->with('success', 'Comentario eliminado correctamente.');
    }
}
