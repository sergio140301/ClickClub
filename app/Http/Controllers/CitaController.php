<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Cita;
use App\Models\Lugar;
use App\Models\TipoSesion;
use App\Models\VoucherPago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CitaController extends Controller
{
    public function create()
    {
        // Limpias citas pendientes sin voucher viejas
        $this->eliminarCitasPendientesSinVoucherAntiguas();

        $tiposSesion = TipoSesion::all();
        $lugarId = session('lugar_seleccionado');
        $lugarSeleccionado = $lugarId ? Lugar::find($lugarId) : null;

        // Aquí obtienes las citas ocupadas con fecha y hora en formato HH:mm
        $citasOcupadas = Cita::select('fecha', 'hora')->get()->map(function ($cita) {
            return [
                'fecha' => $cita->fecha,
                'hora' => substr($cita->hora, 0, 5), // Solo HH:mm
            ];
        });

        // Envíalo a la vista
        return view('citas.create', compact('tiposSesion', 'lugarSeleccionado', 'citasOcupadas'));
    }


    public function store(Request $request)
    {
        $this->eliminarCitasPendientesSinVoucherAntiguas();

        try {
            $lugarId = session('lugar_seleccionado');

            $validated = $request->validate([
                'dia' => 'required|date',
                'hora' => 'required|date_format:H:i',
                'tipo_sesion_id' => 'required|exists:tipo_sesions,id',
                'lugar_id' => 'required|exists:lugars,id',
            ]);

            $usuario = Auth::user();

            $existeEmpalme = Cita::where('fecha', $validated['dia'])
                ->where('hora', $validated['hora'])
                ->exists();


            if ($existeEmpalme) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ya hay una cita programada en ese lugar, día y hora. Por favor elige otro horario.'
                ]);
            }

            $cita = Cita::create([
                'usuario_id' => $usuario->usuario_id,
                'fecha' => $validated['dia'],
                'hora' => $validated['hora'],
                'tipo_sesion_id' => $validated['tipo_sesion_id'],
                'lugar_id' => $validated['lugar_id'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Cita agendada correctamente',
                'cita_id' => $cita->id,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error interno: ' . $e->getMessage()
            ], 500);
        }
    }

    public function actualizarCitasOcupadas()
    {
     $citas = Cita::where('fecha', '>=', Carbon::now('America/Mexico_City')->format('Y-m-d'))

            ->get()
            ->map(function ($cita) {
                return [
                    'fecha' => $cita->fecha,
                    'hora' => substr($cita->hora, 0, 5)
                ];
            });

        return response()->json($citas);
    }
    public function getCitasOcupadas(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date',
            'lugar_id' => 'required|integer'
        ]);

        $citas = Cita::where('fecha', $request->fecha)
            ->where('lugar_id', $request->lugar_id)
            ->get()
            ->map(function ($cita) {
                return [
                    'hora' => substr($cita->hora, 0, 5)
                ];
            });

        return response()->json($citas);
    }
    public function getHorariosDisponibles(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date',
            'lugar_id' => 'required|integer',
        ]);

        // Horarios base que quieres mostrar (5PM, 7PM, 9PM)
        $horariosBase = ['17:00', '19:00', '21:00'];

        // Obtener todas las citas para esa fecha y lugar
        $ocupadas = Cita::where('fecha', $request->fecha)
            ->where('lugar_id', $request->lugar_id)
            ->pluck('hora')
            
            ->map(fn($h) => substr($h, 0, 5))
            ->toArray();

        return response()->json(
            array_map(function ($hora) use ($ocupadas) {
                return [
                    'hora' => $hora,
                    'disponible' => !in_array($hora, $ocupadas)
                ];
            }, $horariosBase)
        );
    }



    private function eliminarCitasPendientesSinVoucherAntiguas()
    {
        $limite = Carbon::now()->subMinutes(2); //AQUI LOS MINUTOS 

        $citasConVoucher = VoucherPago::pluck('cita_id')->toArray();


        Cita::whereNotIn('id', $citasConVoucher)
            ->where('created_at', '<', $limite)
            ->delete();
    }



    public function resumen()
    {
        $user = Auth::user();

        $cita = Cita::where('usuario_id', $user->usuario_id)
            ->latest()
            ->first();

        $vouchers = VoucherPago::with(['usuario', 'pago', 'lugar', 'cita', 'tipoSesion'])
            ->where('usuario_id', $user->usuario_id)
            ->latest()
            ->get();

        return view('usuario.resumen', compact('cita', 'user', 'vouchers'));
    }
}
