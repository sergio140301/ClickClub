<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Pago;
use App\Models\VoucherPago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PagoController extends Controller
{
    public function create($citaId)
    {
        $cita = Cita::with(['tipoSesion', 'lugar'])->findOrFail($citaId);

        $precioSesion = $cita->tipoSesion->precio ?? 0; 
        $precioLugar = $cita->lugar->precio ?? 0;

        $precioTotal = $precioSesion + $precioLugar;

        return view('pagos.create', compact('cita', 'precioSesion', 'precioLugar', 'precioTotal'));
    }

    public function store(Request $request)
{
    try {
        $request->validate([
            'cita_id' => 'required|exists:citas,id',
            'metodo_pago' => 'required|string',
            'monto' => 'required|numeric',
            'tipo_sesion_id' => 'required|exists:tipo_sesions,id',
            'lugar_id' => 'required|exists:lugars,id',
        ]);

        $pago = Pago::create([
            'usuario_id' => Auth::user()->usuario_id,
            'cita_id' => $request->cita_id,
            'metodo_pago' => $request->metodo_pago,
            'monto' => $request->monto,
            'tipo_sesion_id' => $request->tipo_sesion_id,
            'lugar_id' => $request->lugar_id,
        ]);

        VoucherPago::create([
            'usuario_id' => Auth::user()->usuario_id,
            'pago_id' => $pago->id,
            'cita_id' => $request->cita_id,
            'tipo_sesion_id' => $request->tipo_sesion_id,
            'lugar_id' => $request->lugar_id,
            'estado' => 'pendiente',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pago y voucher guardados correctamente.'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(), // Aquí se devuelve el error real
        ], 500);
    }
}

}
