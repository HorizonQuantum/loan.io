<?php

namespace Database\Seeders;

use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class BorrowingSeeder extends Seeder
{
    public function run()
    {
        $peminjam = User::where('role', 'borrower')->take(3)->get();
        $petugas = User::where('role', 'officer')->first();

        $borrowings = [
            [
                'user_id' => $peminjam[0]->id,
                'officer_id' => $petugas->id,
                'borrow_date' => Carbon::now()->subDays(10),
                'expected_return_date' => Carbon::now()->subDays(3),
                'actual_return_date' => Carbon::now()->subDays(2),
                'status' => 'returned',
                'total_items' => 3,
                'notes' => 'Peminjaman untuk praktikum fisika',
            ],
            [
                'user_id' => $peminjam[1]->id,
                'officer_id' => $petugas->id,
                'borrow_date' => Carbon::now()->subDays(5),
                'expected_return_date' => Carbon::now()->addDays(2),
                'actual_return_date' => null,
                'status' => 'approved',
                'total_items' => 2,
                'notes' => 'Peminjaman untuk ekstrakurikuler',
            ],
            [
                'user_id' => $peminjam[2]->id,
                'officer_id' => null,
                'borrow_date' => Carbon::now()->subDays(1),
                'expected_return_date' => Carbon::now()->addDays(7),
                'actual_return_date' => null,
                'status' => 'pending',
                'total_items' => 4,
                'notes' => 'Peminjaman untuk kegiatan pramuka',
            ],
            [
                'user_id' => $peminjam[0]->id,
                'officer_id' => $petugas->id,
                'borrow_date' => Carbon::now()->subDays(15),
                'expected_return_date' => Carbon::now()->subDays(8),
                'actual_return_date' => Carbon::now()->subDays(7),
                'status' => 'late',
                'total_items' => 2,
                'notes' => 'Telat mengembalikan 1 hari',
            ],
        ];

        foreach ($borrowings as $borrowing) {
            Borrowing::create($borrowing);
        }

        echo "BorrowingSeeder berhasil dijalankan! (4 borrowings created)\n";
    }
}