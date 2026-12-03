<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $category = Category::inRandomOrder()->first();
        $catName = $category ? $category->name : 'Kuliner';

        $productName = match($catName) {
            'Kuliner' => fake()->randomElement(['Coto Makassar', 'Nasi Goreng', 'Pallubasa', 'Ayam Geprek']),
            'Minuman' => fake()->randomElement(['Es Pisang Ijo', 'Es Teh Jumbo', 'Kopi Susu Gula Aren', 'Jus Alpukat']),
            'Fashion' => fake()->randomElement(['Baju Bodo', 'Butik Luna', 'Hijab Premium', 'Kaos Makassar']),
            'Jasa' => fake()->randomElement(['Laundry Kilat', 'Bengkel Motor', 'Una Creative Lab', 'Fotocopy']),
            'Kerajinan' => fake()->randomElement(['Souvenir Kayu', 'Anyaman Bambu', 'Kriya Senja', 'Miniatur']),
            default => fake()->words(2, true),
        };

        return [
            'category_id' => $category ? $category->id : 1,
            'name' => $productName,
            'sku' => fake()->unique()->bothify('SKU-####'),
            'price' => fake()->numberBetween(10000, 500000),
            'stock' => fake()->numberBetween(1, 100),
            'description' => fake()->paragraphs(5, true),
            'image' => null,
            'status' => fake()->randomElement(['ready','habis']),
        ];
    }
}
