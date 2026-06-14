<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $table = 'products';

    protected $fillable = [
        'unit_usaha_id',
        'kode_produk',
        'nama_produk',
        'kategori',
        'satuan',
        'harga_beli',
        'harga_jual',
        'stok',
        'gambar',
    ];

    public function unitUsaha()
    {
        return $this->belongsTo(UnitUsaha::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }
    public function purchaseDetails()
    {
        return $this->hasMany(PurchaseDetail::class);
    }

    public function salesDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }
}
