<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run()
    {
        $items = [
            // Alat Elektronik
            ['category_id' => 1, 'name' => 'Multimeter Digital', 'code' => 'MT-001', 'description' => 'Alat ukur listrik digital', 'stock' => 10, 'available_stock' => 8, 'condition' => 'good'],
            ['category_id' => 1, 'name' => 'Oscilloscope', 'code' => 'OSC-002', 'description' => 'Alat ukur gelombang listrik', 'stock' => 5, 'available_stock' => 3, 'condition' => 'good'],
            ['category_id' => 1, 'name' => 'Power Supply', 'code' => 'PS-003', 'description' => 'Sumber daya listrik adjustable', 'stock' => 8, 'available_stock' => 6, 'condition' => 'good'],
            
            // Alat Tulis
            ['category_id' => 2, 'name' => 'Papan Whiteboard', 'code' => 'WB-004', 'description' => 'Papan tulis putih ukuran 120x90cm', 'stock' => 15, 'available_stock' => 12, 'condition' => 'good'],
            ['category_id' => 2, 'name' => 'Spidol Whiteboard', 'code' => 'SP-005', 'description' => 'Pack isi 6 warna', 'stock' => 50, 'available_stock' => 45, 'condition' => 'good'],
            ['category_id' => 2, 'name' => 'Proyektor LCD', 'code' => 'PJ-006', 'description' => 'Proyektor untuk presentasi', 'stock' => 7, 'available_stock' => 5, 'condition' => 'maintenance'],
            
            // Perlengkapan Olahraga
            ['category_id' => 3, 'name' => 'Bola Basket', 'code' => 'BB-007', 'description' => 'Bola basket ukuran standar', 'stock' => 12, 'available_stock' => 9, 'condition' => 'good'],
            ['category_id' => 3, 'name' => 'Raket Badminton', 'code' => 'RB-008', 'description' => 'Raket badminton carbon fiber', 'stock' => 20, 'available_stock' => 18, 'condition' => 'good'],
            ['category_id' => 3, 'name' => 'Net Voli', 'code' => 'NV-009', 'description' => 'Jaring voli standar', 'stock' => 5, 'available_stock' => 4, 'condition' => 'damaged'],
            
            // Alat Musik
            ['category_id' => 4, 'name' => 'Gitar Akustik', 'code' => 'GA-010', 'description' => 'Gitar akustik Yamaha', 'stock' => 6, 'available_stock' => 4, 'condition' => 'good'],
            ['category_id' => 4, 'name' => 'Keyboard', 'code' => 'KB-011', 'description' => 'Keyboard 61 keys', 'stock' => 4, 'available_stock' => 2, 'condition' => 'good'],
            
            // Alat Praktikum
            ['category_id' => 5, 'name' => 'Mikroskop', 'code' => 'MK-012', 'description' => 'Mikroskop biologis', 'stock' => 8, 'available_stock' => 6, 'condition' => 'good'],
            ['category_id' => 5, 'name' => 'Tabung Reaksi', 'code' => 'TR-013', 'description' => 'Set isi 50 tabung reaksi', 'stock' => 30, 'available_stock' => 25, 'condition' => 'good'],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }

        echo "ItemSeeder berhasil dijalankan! (13 items created)\n";
    }
}