<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'item_id',
        'transaction_type',
        'quantity',
        'notes',
        'borrow_date',
        'return_date'
    ];

    // Relasi: Transaksi milik satu User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Transaksi milik satu Item
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
