<?php

namespace Database\Factories\Showcase\Models;

use App\Showcase\Models\Certification;
use Illuminate\Database\Eloquent\Factories\Factory;

class CertificationFactory extends Factory
{
    protected $model = Certification::class;

    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(),
            'name' => fake()->company(),
            'issuing_body' => fake()->company(),
            'logo' => 'images/certifications/placeholder.png',
            'order' => fake()->numberBetween(1, 10),
        ];
    }
}
