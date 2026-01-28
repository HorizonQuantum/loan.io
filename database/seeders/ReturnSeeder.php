<?php

namespace Database\Seeders;

use App\Models\ItemReturn;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ReturnSeeder extends Seeder
{
    public function run()
    {
        $returns = [
            [
                'borrowing_id' => 1,
                'borrowing_detail_id' => 1,
                'return_date' => Carbon::now()->subDays(2),
                'quantity_returned' => 2,
                'fine_per_item' => 0,
                'notes' => 'Dikembalikan dalam kondisi baik',
            ],
            [
                'borrowing_id' => 1,
                'borrowing_detail_id' => 2,
                'return_date' => Carbon::now()->subDays(2),
                'quantity_returned' => 1,
                'fine_per_item' => 0,
                'notes' => 'Dikembalikan tepat waktu',
            ],
            [
                'borrowing_id' => 1,
                'borrowing_detail_id' => 3,
                'return_date' => Carbon::now()->subDays(2),
                'quantity_returned' => 1,
                'fine_per_item' => 0,
                'notes' => null,
            ],
            [
                'borrowing_id' => 4,
                'borrowing_detail_id' => 10,
                'return_date' => Carbon::now()->subDays(7),
                'quantity_returned' => 1,
                'fine_per_item' => 5000,
                'notes' => 'Telat 1 hari, dikenakan denda Rp 5.000',
            ],
            [
                'borrowing_id' => 4,
                'borrowing_detail_id' => 11,
                'return_date' => Carbon::now()->subDays(7),
                'quantity_returned' => 1,
                'fine_per_item' => 5000,
                'notes' => 'Telat 1 hari, dikenakan denda Rp 5.000',
            ],
        ];

        foreach ($returns as $return) {
            ItemReturn::create($return);
        }

        echo "ReturnSeeder berhasil dijalankan! (5 returns created)\n";
    }
}