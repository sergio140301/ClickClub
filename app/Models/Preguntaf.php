<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Preguntaf extends Model
{

    use HasFactory;
    protected $table = 'preguntafs';
    protected $primaryKey = 'preguntaf_id';
 
    protected $fillable = [
        'pregunta',
        'respuesta',
        'usuario_id'
    ];
 
    // una pregunta pertenece a un usuario
    public function users()
    {
        return $this->belongsTo(User::class, 'usuario_id', 'usuario_id');
    }
}
