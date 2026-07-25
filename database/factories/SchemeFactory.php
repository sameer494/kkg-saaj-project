<?php

namespace Database\Factories;

use App\Models\Scheme;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Scheme>
 */
class SchemeFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->words(4, true);
        return [
            'title' => ucfirst($title),
            'slug' => Str::slug($title),
            'description' => fake()->paragraph(),
            'eligibility' => fake()->paragraph(),
            'benefits' => fake()->paragraph(),
            'is_active' => true,
        ];
    }
}
