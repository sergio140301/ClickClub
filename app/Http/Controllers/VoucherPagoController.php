<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Pago;
use App\Models\User;
use App\Models\Lugar;
use App\Models\TipoSesion;
use App\Models\VoucherPago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class VoucherPagoController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $voucher = VoucherPago::with(['usuario', 'lugar', 'cita', 'tipoSesion', 'pago'])
            ->where('usuario_id', $user->usuario_id)
            ->latest()
            ->first();

        return view('voucherpagos.index', compact('voucher'));
    }


    public function confirmar(Request $request, $id)
    {
        $request->validate([
            'metodo_pago' => 'required|string|in:Paypal,Tarjeta',
        ]);

        $voucher = VoucherPago::findOrFail($id);

        if ($voucher->usuario_id !== Auth::user()->usuario_id) {
            abort(403, 'No autorizado para confirmar este voucher.');
        }

        $voucher->metodo_pago = $request->metodo_pago;
        $voucher->confirmado = true;
        $voucher->fecha_confirmacion = now();
        $voucher->save();

        return redirect()->route('voucherpagos.show', $voucher->id);
    }

    public function create()
    {
        $usuarios = User::all();
        $pagos = Pago::all();
        $lugares = Lugar::all();
        $citas = Cita::all();
        $tiposSesion = TipoSesion::all();

        return view('voucherpagos.create', compact('usuarios', 'pagos', 'lugares', 'citas', 'tiposSesion'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'pago_id' => 'required|exists:pagos,id',
            'lugar_id' => 'required|exists:lugares,id',
            'cita_id' => 'required|exists:citas,id',
            'tipo_sesion_id' => 'required|exists:tipo_sesions,id',
        ]);

        VoucherPago::create($request->all());
$cita = Cita::find($request->cita_id);
$cita->confirmada = true;
$cita->save();

        return redirect()->route('voucherpagos.index')->with('success', 'Voucher creado correctamente.');
    }

    public function show($id)
    {
        $voucher = VoucherPago::with(['usuario', 'pago', 'lugar', 'cita', 'tipoSesion'])->findOrFail($id);
        return view('voucherpagos.show', compact('voucher'));
    }



    public function edit(VoucherPago $voucherpago)
    {
        $usuarios = User::all();
        $pagos = Pago::all();
        $lugares = Lugar::all();
        $citas = Cita::all();
        $tiposSesion = TipoSesion::all();

        return view('voucherpagos.edit', compact('voucherpago', 'usuarios', 'pagos', 'lugares', 'citas', 'tiposSesion'));
    }

  public function update(Request $request, $id)
{
    $request->validate([
        'fecha' => 'required|date',
        'hora' => 'required|date_format:H:i',
    ]);

    $voucher = VoucherPago::with('cita')->findOrFail($id);

    $nuevaFecha = $request->fecha;
    $nuevaHora = $request->hora;
    $citaIdActual = $voucher->cita_id;

    // Verificar si ya existe una cita con la misma fecha y hora (excluyendo la actual)
    $existeEmpalme = \App\Models\Cita::where('fecha', $nuevaFecha)
        ->where('hora', $nuevaHora)
        ->where('id', '!=', $citaIdActual)
        ->exists();

    if ($existeEmpalme) {
        return back()->withErrors([
            'hora' => 'Ya existe una cita agendada en esa fecha y hora.'
        ])->withInput();
    }

    // Actualizar la cita
    $voucher->cita->update([
        'fecha' => $nuevaFecha,
        'hora' => $nuevaHora,
    ]);

    // Marcar el voucher como reagendado y pendiente
    $voucher->reagendado = true;
    $voucher->estado = 'pendiente';
    $voucher->save();

    return redirect()->route('admin.citas.index')->with('success', 'Cita reagendada correctamente.');
}




    public function destroy(VoucherPago $voucherpago)
    {
        $voucherpago->delete();
        return redirect()->route('voucherpagos.index')->with('success', 'Voucher eliminado.');
    }
}
