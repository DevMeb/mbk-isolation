<?php

namespace Database\Factories\Showcase\Models;

use App\Showcase\Models\Chantier;
use App\Showcase\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

class ChantierFactory extends Factory
{
    protected $model = Chantier::class;

    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(),
            'title' => fake()->sentence(4),
            'service_id' => Service::factory(),
            'sector' => fake()->randomElement(['particulier', 'professionnel', 'industriel', 'collectivite']),
            'description' => fake()->paragraph(),
            'cover_image' => 'images/chantiers/placeholder.jpg',
        ];
    }
}
