<?php

namespace Database\Factories\Showcase\Models;

use App\Showcase\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(2),
            'title' => fake()->words(2, true),
            'summary' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'icon' => 'thermometer',
            'order' => fake()->numberBetween(1, 10),
        ];
    }
}
