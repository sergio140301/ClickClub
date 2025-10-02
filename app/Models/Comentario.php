<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comentario extends Model
{
    use HasFactory;
    protected $table = 'comentarios';
    protected $primaryKey = 'comentario_id';
 
    protected $fillable = [
        'comentario',
        'usuario_id',
        'valoracion'
    ];
 

    public function users()
    {
        return $this->belongsTo(User::class, 'usuario_id', 'usuario_id');
    }
}
