<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
 
    use HasFactory;
    protected $table = 'usuarios';
    protected $primaryKey = 'usuario_id';
 
    protected $fillable = [
        'user',
        'password',
        'email',
        'telefono',
        'rol'
    ];
 
    // un usuario tiene muchas preguntas frecuentes
    public function preguntafs()
    {
        return $this->hasMany(Preguntaf::class, 'usuario_id', 'usuario_id');
    }
 
    // un usuario tiene muchos comentarios
    public function comentarios()
    {
        return $this->hasMany(Comentario::class, 'usuario_id', 'usuario_id');
    }
    
}
