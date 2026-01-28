<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemReturn extends Model
{
    protected $table = 'returns';

    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function borrowingDetail()
    {
        return $this->belongsTo(BorrowingDetail::class);
    }
}
