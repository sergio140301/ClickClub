<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoSesion extends Model
{

    protected $table = 'tipo_sesions';

    protected $fillable = ['NombreSesion', 'Descripcion','precio'];


    /** @use HasFactory<\Database\Factories\TipoSesionFactory> */
    use HasFactory;

    // Relaciones
    public function pagos()
    {
        return $this->hasMany(Pago::class, 'tipo_sesion_id');
    }
 
    public function vouchers()
    {
        return $this->hasMany(VoucherPago::class, 'tipo_sesion_id');
    }
  

    
}
