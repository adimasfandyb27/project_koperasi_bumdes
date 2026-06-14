<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;

    protected $table = 'stock_movements';

    protected $fillable = [
        'product_id',
        'tanggal',
        'tipe',
        'qty_masuk',
        'qty_keluar',
        'saldo',
        'referensi',
        'keterangan'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
