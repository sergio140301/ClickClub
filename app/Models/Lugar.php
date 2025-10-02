<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lugar extends Model
{
    protected $fillable = ['nombre', 'seleccionado','precio'];


    /** @use HasFactory<\Database\Factories\LugarFactory> */
    use HasFactory;

protected $table = 'lugars';
    

    
    
}
