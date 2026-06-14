<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Land extends Model
{
    use HasFactory;

    protected $table = 'lands';

    protected $fillable = [
        'unit_usaha_id',
        'nama_lahan',
        'luas',
        'satuan_luas',
        'lokasi',
        'status',
        'gambar',
    ];

    public function unitUsaha()
    {
        return $this->belongsTo(UnitUsaha::class);
    }
}
