<?php

namespace App\Http\Controllers;

use App\Models\Preguntaf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PreguntafController extends Controller
{
    public function index(Request $request)
    { 
        $order = $request->query('order', 'recent');
        $mine  = $request->boolean('mine');
        $q     = $request->query('q');        

        $preguntas = Preguntaf::with('users')
            ->when($mine, fn($qBuilder) => $qBuilder->where('usuario_id', Auth::id()))
            ->when($q,   fn($qb) => $qb->where('pregunta', 'like', "%{$q}%"))
            ->when($order === 'old', fn($qb) => $qb->oldest(), fn($qb) => $qb->latest())
            ->paginate(4)
            ->appends(compact('order', 'mine', 'q'));   

        return view('preguntas.index', compact('preguntas', 'order', 'mine', 'q'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'pregunta' => 'required|string|max:255',
        ]);

        Preguntaf::create([
            'pregunta'  => $request->pregunta,
            'usuario_id'  => Auth::id(),
        ]);

        return back()->with('success', '¡Pregunta publicado!');
    }


    public function show(Preguntaf $preguntaf)
    {
        //
    }

    public function edit(Preguntaf $preguntaf)
    {
        // Solo el dueño puede editar
        abort_unless(Auth::id() === $preguntaf->usuario_id, 403);

        return view('preguntas.edit', compact('preguntaf'));
    }

    public function update(Request $request, Preguntaf $preguntaf)
    {
        // Solo el dueño puede actualizar
        abort_unless(Auth::id() === $preguntaf->usuario_id, 403);

        $data = $request->validate([
            'pregunta' => 'required|string|max:255',
        ]);

        $preguntaf->update($data);

        return redirect()->route('preguntas.index', ['mine' => 1])
            ->with('success', 'Pregunta actualizada correctamente.');
    }

    public function destroy(Preguntaf $preguntaf)
    {
        // Solo el dueño puede borrar
        abort_unless(Auth::id() === $preguntaf->usuario_id, 403);

        $preguntaf->delete();

        return redirect()->route('preguntas.index', ['mine' => 1])
            ->with('success', 'Pregunta eliminada correctamente.');
    }
}
