<?php

namespace Database\Factories;

use App\Models\Restaurante;
use App\Models\Seccion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Restaurante>
 */
class RestauranteFactory extends Factory
{
    protected $model = Restaurante::class;

    public function definition(): array
    {
        return [
            'id_seccion' => Seccion::factory(),
            'nombre' => fake()->company(),
            'fotografia' => fake()->optional()->imageUrl(640, 480, 'restaurant'),
            'resena' => fake()->optional()->paragraph(),
            'direccion' => fake()->address(),
            'rango_precios' => fake()->randomElement(['$', '$$', '$$$', '$$$$']),
            'ubicacion_url' => 'https://maps.google.com/?q=' . urlencode(fake()->address()),
        ];
    }
}