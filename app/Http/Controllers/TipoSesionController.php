<?php

namespace App\Http\Controllers;

use App\Models\TipoSesion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TipoSesionController extends Controller
{
    public function index()
    {
         abort_unless(Auth::user()?->rol === 'ADMIN', 403);
        $tipos = TipoSesion::all();
        return view('tiposesion.index', compact('tipos'));
    }

    public function create()
    {
        return view('tiposesion.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'NombreSesion' => 'required|string|max:100',
            'Descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
        ]);

        TipoSesion::create($request->only('NombreSesion', 'Descripcion', 'precio'));

        return redirect()->route('tiposesion.index')->with('success', 'Tipo de sesión creado correctamente.');
    }

    public function edit(TipoSesion $tiposesion)
    {
        return view('tiposesion.edit', compact('tiposesion'));
    }

    public function update(Request $request, TipoSesion $tiposesion)
    {
        $request->validate([
            'NombreSesion' => 'required|string|max:100',
            'Descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
        ]);

        $tiposesion->update($request->only('NombreSesion', 'Descripcion', 'precio'));


        return redirect()->route('tiposesion.index')->with('success', 'Tipo de sesión actualizado correctamente.');
    }

    public function destroy(TipoSesion $tiposesion)
    {
        $tiposesion->delete();
        return redirect()->route('tiposesion.index')->with('success', 'Tipo de sesión eliminado correctamente.');
    }
    public function mostrarSesiones()
    {
        $tiposSesion = TipoSesion::all(); // trae todos los registros
        return view('compras.index', compact('tiposSesion'));
    }
}
