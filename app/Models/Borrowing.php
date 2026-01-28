<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    protected $casts = [
        'borrow_date' => 'date',
    ];
    
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->borrow_code = 'BOR-' . date('Ym') . '-' . str_pad(Borrowing::whereMonth('created_at', now()->month)->count() + 1, 3, '0', STR_PAD_LEFT);
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function officer()
    {
        return $this->belongsTo(User::class, 'officer_id');
    }

    public function borrowingDetails()
    {
        return $this->hasMany(BorrowingDetail::class);
    }

    public function returns()
    {
        return $this->hasMany(ItemReturn::class);
    }

    public function getTotalFineAttribute()
    {
        return $this->returns->sum('fine_per_item');
    }
}
