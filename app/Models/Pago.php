<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
     protected $fillable = ['metodo_pago', 'monto', 'usuario_id', 'tipo_sesion_id', 'cita_id', 'lugar_id'];


    /** @use HasFactory<\Database\Factories\PagoFactory> */
    use HasFactory;

       public function usuario()
    {
        return $this->belongsTo(User::class);
    }

    public function tipoSesion()
    {
        return $this->belongsTo(TipoSesion::class);
    }

    public function cita()
    {
        return $this->belongsTo(Cita::class);
    }

    public function lugar()
    {
        return $this->belongsTo(Lugar::class);
    }
}
