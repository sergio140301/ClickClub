<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Cita;
use App\Models\VoucherPago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminCitaController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(Auth::user()?->rol === 'ADMIN', 403);

        // Si no viene estado, por defecto usar 'pendiente'
        $estado = $request->query('estado', 'pendiente');

        // Validar que el estado sea válido
        if (!in_array($estado, ['pendiente', 'cumplido'])) {
            abort(404);
        }

        // Totales de citas para mostrar arriba en la vista
        $totalPendientes = VoucherPago::where('estado', 'pendiente')->count();
        $totalFinalizadas = VoucherPago::where('estado', 'cumplido')->count();

        $vouchers = VoucherPago::with(['usuario', 'tipoSesion', 'lugar', 'cita'])
            ->where('estado', $estado)
            ->orderByDesc('created_at')
            ->paginate(10)
            ->appends(['estado' => $estado]);

        return view('admin.citas.index', compact('vouchers', 'totalPendientes', 'totalFinalizadas', 'estado'));
    }




    public function revertirEstado($id)
    {
        $voucher = VoucherPago::findOrFail($id);
        $voucher->estado = 'pendiente';
        $voucher->save();

        return back()->with('success', 'Estado revertido a pendiente.');
    }


public function edit($id)
{
    $voucher = VoucherPago::with('cita', 'lugar', 'usuario')->findOrFail($id);

    $intervalo =    240; // cada X minutos
    $horaInicio = Carbon::createFromTime(9, 0); //HORAS INICIO
    $horaFin = Carbon::createFromTime(24, 0); //HORAS FIN 
   $horariosPosibles = [];
while ($horaInicio <= $horaFin) {
    $horariosPosibles[] = $horaInicio->format('h:ia'); // formato 12h, ej: 5:00pm
    $horaInicio->addMinutes($intervalo);
}

    // Obtener citas existentes para la misma fecha y lugar (excluyendo la actual)
    $citasExistentes = Cita::where('fecha', $voucher->cita->fecha)
        ->where('lugar_id', $voucher->cita->lugar_id)
        ->where('id', '!=', $voucher->cita->id)
        ->where('fecha', '>=', Carbon::now('America/Mexico_City')->format('Y-m-d'))

        ->pluck('hora')
        ->map(fn($h) => Carbon::createFromFormat('H:i:s', $h))
        ->toArray();

    $horariosDisponibles = [];

    foreach ($horariosPosibles as $horaStr) {
        $hora = Carbon::createFromFormat('h:ia', $horaStr);


        // Validar si existe alguna cita muy cercana (menos de 4 horas de diferencia)
        $hayEmpalme = false;
        foreach ($citasExistentes as $citaHora) {
            $diff = $hora->diffInHours($citaHora, false);
            if (abs($diff) < 4) {
                $hayEmpalme = true;
                break;
            }
        }

        $horariosDisponibles[$horaStr] = !$hayEmpalme;
    }

    // Obtener fechas disponibles
    $fechasDisponibles = Cita::getFechasDisponibles();

    return view('admin.citas.edit', compact('voucher', 'horariosDisponibles', 'fechasDisponibles'));
}




    public function update(Request $request, $id)
{
    $request->validate([
        'fecha' => 'required|date',
        'hora' => 'required',
    ]);

    $voucher = VoucherPago::with('cita')->findOrFail($id);

    $horaFormateada = date('H:i:s', strtotime($request->hora));

    // Obtener citas existentes para la misma fecha y lugar, excluyendo esta cita
    $citasExistentes = Cita::where('fecha', $request->fecha)
        ->where('lugar_id', $voucher->cita->lugar_id)
        ->where('id', '!=', $voucher->cita->id)
        ->pluck('hora')
        ->map(fn($h) => Carbon::createFromFormat('H:i:s', $h))
        ->toArray();

    $horaNueva = Carbon::createFromFormat('H:i:s', $horaFormateada);

    foreach ($citasExistentes as $citaHora) {
        if ($horaNueva->diffInHours($citaHora, false) < 4) {
            return back()->withErrors([
                'hora' => 'La nueva hora debe tener al menos 4 horas de diferencia con otras citas existentes.'
            ])->withInput();
        }
    }

    // Si pasa validación, actualizar
    $voucher->cita->update([
        'fecha' => $request->fecha,
        'hora' => $horaFormateada,
    ]);

    $voucher->reagendado = true;
    $voucher->estado = 'pendiente';
    $voucher->save();

    return redirect()->route('admin.citas.index')->with('success', 'Cita reagendada correctamente.');
}





    public function confirmar($id)
    {
        $voucher = VoucherPago::findOrFail($id);
        $voucher->estado = 'cumplido';
        $voucher->save();

        return redirect()->back()->with('success', 'Cita marcada como finalizada.');
    }

    public function marcarCumplido($id)
    {
        $voucher = VoucherPago::findOrFail($id);
        $voucher->estado = 'cumplido';
        $voucher->save();

        return redirect()->back()->with('success', 'La cita fue marcada como cumplida.');
    }
}
