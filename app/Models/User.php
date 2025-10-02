<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
   
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'usuario_id'; 
    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
        'provider',
        'provider_id',
    ];


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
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
