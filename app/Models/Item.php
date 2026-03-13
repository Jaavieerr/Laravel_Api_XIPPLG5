<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'quantity',
        'image'
    ];

    // Relasi: Item milik satu Kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi: Satu Item punya banyak Transaksi
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
