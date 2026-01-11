<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'cost_price',
        'sell_price',
    ];

    // relasi ke detail transaksi
    public function transactionItems()
    {
        return $this->hasMany(TransactionItem::class);
    }
}
