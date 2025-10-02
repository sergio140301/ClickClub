<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Lugar;
use App\Models\TipoSesion;
use App\Models\VoucherPago;
use App\Models\Cita;
use Illuminate\Http\Request;

class ComprasController extends Controller
{
    public function index()
    {
        $tiposSesion = TipoSesion::all();
        $lugares = Lugar::all();

        $hoy = Carbon::now('America/Mexico_City')->format('Y-m-d');
        $lugarId = $lugares->first()?->id ?? null;

        $horariosDisponibles = $this->obtenerHorariosDisponibles($hoy);


        $fechaInicio = Carbon::now()->format('Y-m-d');
        $fechaFin = Carbon::now()->addDays(5)->format('Y-m-d');


        $citasConVoucherIds = VoucherPago::pluck('cita_id')->toArray();


        $citasOcupadas = Cita::whereIn('id', $citasConVoucherIds)
            ->whereBetween('fecha', [$fechaInicio, $fechaFin])
            ->get()
            ->map(function ($cita) {
                return [
                    'fecha' => $cita->fecha,
                    'hora' => substr($cita->hora, 0, 5),
                    'lugar_id' => $cita->lugar_id,
                ];
            });



        return view('compras.index', compact('tiposSesion', 'lugares', 'horariosDisponibles', 'citasOcupadas'));
    }


    private function obtenerHorariosDisponibles($fecha)
    {
        $intervalo = 240;
        $horaInicio = Carbon::createFromTime(9, 0);
        $horaFin = Carbon::createFromTime(24, 0);
        $horariosPosibles = [];

        while ($horaInicio <= $horaFin) {
            $horariosPosibles[] = $horaInicio->format('h:ia');
            $horaInicio->addMinutes($intervalo);
        }

        // Validar solo citas con voucher
        $citasConVoucherIds = VoucherPago::pluck('cita_id')->toArray();

        // Obtener citas ocupadas para esa fecha (independiente del lugar)
        $citasExistentes = Cita::whereIn('id', $citasConVoucherIds)

            ->pluck('hora')
            ->map(fn($h) => Carbon::createFromFormat('H:i:s', $h))
            ->toArray();

        $horariosDisponibles = [];

        foreach ($horariosPosibles as $horaStr) {
            $hora = Carbon::createFromFormat('h:ia', $horaStr);

            $hayEmpalme = false;
            foreach ($citasExistentes as $citaHora) {
                $diff = $hora->diffInHours($citaHora, false);
                if (abs($diff) < 4) {
                    $hayEmpalme = true;
                    break;
                }
            }

            $horariosDisponibles[] = [
                'hora' => $horaStr,
                'disponible' => !$hayEmpalme
            ];
        }

        return $horariosDisponibles;
    }
}
