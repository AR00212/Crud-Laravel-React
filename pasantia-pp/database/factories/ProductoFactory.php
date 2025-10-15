<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Categoria;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Producto>
 */
class ProductoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
       'nombre' => $this->faker->word (),
        'descripcion' => $this->faker->paragraph(),
        'categoria'=> $this->faker->randomElement(['gaseosas',
        'lacteos', 'accesorios']),
        //'categoria_id'=>User::inRandomOrder()->first()
        'categoria_id' => Categoria::inRandomOrder()->first()?->id ?? Categoria::factory()->create()->id,
];

    }
}
