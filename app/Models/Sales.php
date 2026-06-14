<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sales extends Model
{
    use HasFactory;

    protected $table = 'sales';

    protected $fillable = [
        'kode_penjualan',
        'tanggal',
        'unit_usaha_id',
        'user_id',
        'total',
        'status',
        'keterangan',
    ];

    public function details()
    {
        return $this->hasMany(SaleDetail::class, 'sale_id');
    }

    public function unitUsaha()
    {
        return $this->belongsTo(UnitUsaha::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }


}
