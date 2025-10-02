<?php

namespace App\Http\Controllers;

use App\Models\Lugar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LugarController extends Controller
{
    public function index()
    {
         abort_unless(Auth::user()?->rol === 'ADMIN', 403);
        $lugares = Lugar::all();
        return view('lugares.index', compact('lugares'));
    }

    public function create()
    {
        return view('lugares.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0',
        ]);

        Lugar::create([
            'nombre' => $request->nombre,
            'precio' => $request->precio,
            'seleccionado' => false,
        ]);

        return redirect()->route('admin.lugares.index')->with('success', 'Lugar creado correctamente.');
    }

    public function edit(Lugar $lugar)
    {
        return view('lugares.edit', compact('lugar'));
    }

    public function update(Request $request, Lugar $lugar)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0',
            'seleccionado' => 'nullable|boolean',
        ]);

        $lugar->update([
            'nombre' => $request->nombre,
            'precio' => $request->precio,
             'seleccionado' => $request->has('seleccionado') ? true : null,
        ]);

        return redirect()->route('admin.lugares.index')->with('success', 'Lugar actualizado correctamente.');
    }

    public function destroy(Lugar $lugar)
    {
        $lugar->delete();
        return redirect()->route('admin.lugares.index')->with('success', 'Lugar eliminado correctamente.');
    }
    public function show(Lugar $lugar)
{
    // Por ahora puedes redirigir o mostrar un mensaje
    return redirect()->route('admin.lugares.index');
}

}
