<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'name' => 'Kuliner',
            'slug' => 'kuliner',
            'description' => 'Kategori kuliner dan makanan khas daerah',
            'icon' => 'utensils',
            'status' => 'aktif'
        ]);

        Category::create([
            'name' => 'Minuman',
            'slug' => 'minuman',
            'description' => 'Kategori aneka minuman segar dan tradisional',
            'icon' => 'coffee',
            'status' => 'aktif'
        ]);

        Category::create([
            'name' => 'Fashion',
            'slug' => 'fashion',
            'description' => 'Kategori pakaian, aksesoris, dan fashion lokal',
            'icon' => 'tshirt',
            'status' => 'aktif'
        ]);

        Category::create([
            'name' => 'Jasa',
            'slug' => 'jasa',
            'description' => 'Kategori jasa dan layanan UMKM',
            'icon' => 'briefcase',
            'status' => 'aktif'
        ]);

        Category::create([
            'name' => 'Kerajinan',
            'slug' => 'kerajinan',
            'description' => 'Kategori kerajinan tangan dan produk kreatif',
            'icon' => 'hammer',
            'status' => 'aktif'
        ]);
    }
}
