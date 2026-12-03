<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->randomElement(['Kuliner','Minuman','Fashion','Jasa','Kerajinan']);
        return [
            'name' => $name,
            'slug' => Str::slug($name) . '-' . fake()->unique()->numberBetween(1,100),
            'description' => fake()->sentence(10),
            'icon' => 'icon-'.$name,
            'status' => fake()->randomElement(['aktif','nonaktif']),
        ];
    }
}
