<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kuliner = Category::where('slug', 'kuliner')->first();
        $minuman = Category::where('slug', 'minuman')->first();
        $fashion = Category::where('slug', 'fashion')->first();
        $jasa = Category::where('slug', 'jasa')->first();
        $kerajinan = Category::where('slug', 'kerajinan')->first();

        Product::create([
            'category_id' => $kuliner->id,
            'name' => 'Coto Makassar',
            'sku' => 'KUL-001',
            'price' => 25000,
            'stock' => 50,
            'description' => 'Coto Makassar khas dengan daging sapi empuk',
            'image' => null,
            'status' => 'ready'
        ]);

        Product::create([
            'category_id' => $minuman->id,
            'name' => 'Es Pisang Ijo',
            'sku' => 'MIN-001',
            'price' => 15000,
            'stock' => 30,
            'description' => 'Es pisang ijo segar khas Makassar',
            'image' => null,
            'status' => 'ready'
        ]);

        Product::create([
            'category_id' => $fashion->id,
            'name' => 'Baju Bodo Modern',
            'sku' => 'FSH-001',
            'price' => 150000,
            'stock' => 20,
            'description' => 'Baju bodo modern khas Bugis Makassar',
            'image' => null,
            'status' => 'ready'
        ]);

        Product::create([
            'category_id' => $jasa->id,
            'name' => 'Jasa Desain Logo UMKM',
            'sku' => 'JSA-001',
            'price' => 100000,
            'stock' => 10,
            'description' => 'Jasa pembuatan logo untuk UMKM',
            'image' => null,
            'status' => 'ready'
        ]);

        Product::create([
            'category_id' => $kerajinan->id,
            'name' => 'Anyaman Lontar',
            'sku' => 'KRJ-001',
            'price' => 75000,
            'stock' => 15,
            'description' => 'Kerajinan anyaman lontar handmade',
            'image' => null,
            'status' => 'ready'
        ]);
    }
}
