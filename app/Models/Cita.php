<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cita extends Model
{
    use HasFactory;

    protected $fillable = [
        'usuario_id',
        'lugar_id',
        'tipo_sesion_id',
        'fecha',
        'hora',
        'confirmada',

    ];

    public static function getFechasDisponibles($dias = 7)
    {
        $fechas = [];
        $hoy = Carbon::now('America/Mexico_City')->startOfDay();


        for ($i = 0; $i < $dias; $i++) {
            $fecha = $hoy->copy()->addDays($i)->format('Y-m-d');

            // Horarios de 9:00 a 17:00 cada 30 mins
            $horasTotales = collect(range(9, 16))->flatMap(function ($hora) {
                return [$hora . ':00', $hora . ':30'];
            });

            $horasOcupadas = self::where('fecha', $fecha)
                ->pluck('hora')
                ->map(fn($h) => substr($h, 0, 5));

            $disponibles = $horasTotales->diff($horasOcupadas);

            if ($disponibles->isNotEmpty()) {
                $fechas[] = $fecha;
            }
        }

        return $fechas;
    }

    public function getHoraFormateadaAttribute()
    {
       return Carbon::parse($this->fecha)
        ->setTimezone('America/Mexico_City')
        ->locale('es')
        ->isoFormat('dddd D [de] MMMM [de] YYYY');
    }
    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id', 'usuario_id');
    }

    public function lugar()
    {
        return $this->belongsTo(Lugar::class, 'lugar_id');
    }

    public function tipoSesion()
    {
        return $this->belongsTo(TipoSesion::class, 'tipo_sesion_id');
    }
}
