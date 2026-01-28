<?php

namespace Database\Seeders;

use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Item;
use Illuminate\Database\Seeder;

class BorrowingDetailSeeder extends Seeder
{
    public function run()
    {
        $borrowings = Borrowing::all();
        $items = Item::all();

        // Peminjaman 1 (3 item)
        BorrowingDetail::create(['borrowing_id' => 1, 'item_id' => 1, 'quantity' => 2, 'returned_quantity' => 2, 'status' => 'returned']);
        BorrowingDetail::create(['borrowing_id' => 1, 'item_id' => 3, 'quantity' => 1, 'returned_quantity' => 1, 'status' => 'returned']);
        BorrowingDetail::create(['borrowing_id' => 1, 'item_id' => 7, 'quantity' => 1, 'returned_quantity' => 1, 'status' => 'returned']);

        // Peminjaman 2 (2 item)
        BorrowingDetail::create(['borrowing_id' => 2, 'item_id' => 5, 'quantity' => 10, 'returned_quantity' => 0, 'status' => 'borrowed']);
        BorrowingDetail::create(['borrowing_id' => 2, 'item_id' => 10, 'quantity' => 1, 'returned_quantity' => 0, 'status' => 'borrowed']);

        // Peminjaman 3 (4 item)
        BorrowingDetail::create(['borrowing_id' => 3, 'item_id' => 4, 'quantity' => 2, 'returned_quantity' => 0, 'status' => 'borrowed']);
        BorrowingDetail::create(['borrowing_id' => 3, 'item_id' => 8, 'quantity' => 4, 'returned_quantity' => 0, 'status' => 'borrowed']);
        BorrowingDetail::create(['borrowing_id' => 3, 'item_id' => 12, 'quantity' => 1, 'returned_quantity' => 0, 'status' => 'borrowed']);
        BorrowingDetail::create(['borrowing_id' => 3, 'item_id' => 13, 'quantity' => 3, 'returned_quantity' => 0, 'status' => 'borrowed']);

        // Peminjaman 4 (2 item)
        BorrowingDetail::create(['borrowing_id' => 4, 'item_id' => 2, 'quantity' => 1, 'returned_quantity' => 1, 'status' => 'returned']);
        BorrowingDetail::create(['borrowing_id' => 4, 'item_id' => 6, 'quantity' => 1, 'returned_quantity' => 1, 'status' => 'returned']);

        echo "BorrowingDetailSeeder berhasil dijalankan! (11 borrowing details created)\n";
    }
}