<?php

namespace App\Http\Controllers;

use App\Models\Preguntaf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminPreguntaController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(Auth::user()?->rol === 'ADMIN', 403);

        $status = $request->query('status');   // all / pending / answered
        $q      = $request->query('q');      

        $preguntas = Preguntaf::with('users')
            ->when($status === 'answered', fn($qb) => $qb->whereNotNull('respuesta'))
            ->when($status === 'pending',  fn($qb) => $qb->whereNull('respuesta'))
            ->when($q, fn($qb) => $qb->where('pregunta', 'like', "%{$q}%"))
            ->latest()
            ->paginate(5)
            ->appends(compact('status', 'q')); 

        return view('admin.preguntas.index', compact('preguntas', 'status', 'q'));
    }

    // editar
    public function edit(Preguntaf $preguntaf)
    {
        abort_unless(Auth::user()?->rol === 'ADMIN', 403);

        return view('admin.preguntas.edit', compact('preguntaf'));
    }

    public function show(Preguntaf $preguntaf)
    {
        $Preguntafs = Preguntaf::Paginate(5);
        $accion = 'D';
        $txtbtn = 'confirmar la eliminacion';

        $des = 'disabled';
        return view("Carreras.frm", compact('Preguntaf', 'Preguntafs', 'accion', 'txtbtn', 'des'));
    }



    // actualixar

    public function update(Request $request, Preguntaf $preguntaf)
    {
        $request->validate([
            'respuesta' => 'required|string',
        ]);

        $preguntaf->respuesta = $request->input('respuesta');
        $preguntaf->save();

        return back()->with('success', '¡Respuesta guardada!');
    }



    //elimiar
    public function destroy(Preguntaf $preguntaf)
    {
        abort_unless(Auth::user()?->rol === 'ADMIN', 403);

        $preguntaf->delete();

        return back()->with('success', 'Pregunta eliminada');
    }
}
