<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UsuarioSeeder extends Seeder
{
    
    public function run(): void
    {
        /// Crear 2 administradores
        Usuario::factory()->create([
            'user' => 'admin1',
            'passw' => bcrypt('admin123'),
            'email' => 'admin1@example.com',
            'telefono' => '1234567890',
            'rol' => 'ADMIN'
        ]);
 
        Usuario::factory()->create([
            'user' => 'admin2',
            'passw' => bcrypt('admin123'),
            'email' => 'admin2@example.com',
            'telefono' => '0987654321',
            'rol' => 'ADMIN'
        ]);
 
        // Crear 10 usuarios normales
        Usuario::factory(10)->create([
            'rol' => 'USUARIO'
        ]);
    }
}
