<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Production extends Model
{
    use HasFactory;

    protected $table = 'productions';

    protected $fillable = [
        'unit_usaha_id',
        'product_id',
        'tanggal',
        'jumlah',
        'satuan',
        'keterangan',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function unitUsaha()
    {
        return $this->belongsTo(UnitUsaha::class);
    }
}
