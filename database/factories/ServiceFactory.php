<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);
        return [
            'title' => ucfirst($title),
            'slug' => Str::slug($title),
            'icon' => 'bi-tree',
            'description' => fake()->sentence(),
            'details' => fake()->paragraph(),
            'sort_order' => fake()->numberBetween(1, 10),
            'is_active' => true,
        ];
    }
}
