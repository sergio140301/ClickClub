<?php

namespace Database\Factories;

use App\Models\User;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comentario>
 */
class ComentarioFactory extends Factory
{
   
    public function definition(): array
    {
        return [
           'comentario' => $this->faker->sentence(20),
            'usuario_id' => User::inRandomOrder()->first()->usuario_id ?? User::factory(),
        ];
    }
}
