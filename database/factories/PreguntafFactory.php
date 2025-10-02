<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PreguntafFactory extends Factory
{
    
    public function definition(): array
    {
        return [
            'pregunta' => $this->faker->sentence(10),
            'respuesta' => $this->faker->sentence(15),
            'usuario_id' => User::inRandomOrder()->first()->usuario_id ?? User::factory(),
        ];
    }
}
