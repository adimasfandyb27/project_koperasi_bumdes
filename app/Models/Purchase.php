<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $table = 'purchases';

    protected $fillable = [
        'kode_pembelian',
        'tanggal',
        'supplier_id',
        'user_id',
        'unit_usaha_id',
        'subtotal',
        'diskon',
        'grand_total',
        'status',
        'keterangan',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function unitUsaha()
    {
        return $this->belongsTo(UnitUsaha::class);
    }
    public function details()
    {
        return $this->hasMany(PurchaseDetail::class, 'purchase_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
