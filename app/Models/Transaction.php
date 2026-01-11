<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'customer_name',
        'subtotal',
        'total_cost',
        'expense',
        'profit',
        'note',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    // relasi ke item transaksi
    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }
}
