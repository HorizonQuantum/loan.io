<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Alat Elektronik', 'slug' => 'alat-elektronik', 'description' => 'Alat-alat elektronik laboratorium'],
            ['name' => 'Alat Tulis', 'slug' => 'alat-tulis', 'description' => 'Alat tulis kantor dan perlengkapan menulis'],
            ['name' => 'Perlengkapan Olahraga', 'slug' => 'perlengkapan-olahraga', 'description' => 'Alat-alat olahraga'],
            ['name' => 'Alat Musik', 'slug' => 'alat-musik', 'description' => 'Alat musik untuk ekstrakurikuler'],
            ['name' => 'Alat Praktikum', 'slug' => 'alat-praktikum', 'description' => 'Alat untuk praktikum lab'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        echo "CategorySeeder berhasil dijalankan! (5 categories created)\n";
    }
}