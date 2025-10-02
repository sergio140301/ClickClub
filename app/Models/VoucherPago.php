<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoucherPago extends Model
{

    protected $fillable = [
        'usuario_id',
        'pago_id',
        'lugar_id',
        'cita_id',
        'tipo_sesion_id',
        'estado',
        'reagendado',
    ];
protected $casts = [
    'reagendado' => 'boolean',
];

    /** @use HasFactory<\Database\Factories\VoucherPagoFactory> */
    use HasFactory;

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id', 'usuario_id');
    }

    public function pago()
    {
        return $this->belongsTo(Pago::class, 'pago_id');
    }

    public function lugar()
    {
        return $this->belongsTo(Lugar::class, 'lugar_id');
    }

    public function cita()
    {
        return $this->belongsTo(Cita::class, 'cita_id');
    }

    public function tipoSesion()
    {
        return $this->belongsTo(TipoSesion::class, 'tipo_sesion_id');
    }
}
