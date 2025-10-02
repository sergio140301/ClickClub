<?php

namespace Database\Seeders;

use App\Models\Preguntaf;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PreguntafSeeder extends Seeder
{
    
    public function run(): void
    {
        Preguntaf::factory(30)->create();
    }
}
