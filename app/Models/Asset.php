<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;

    protected $table = 'assets';

    protected $fillable = [
        'unit_usaha_id',
        'kode_aset',
        'nama_aset',
        'kategori',
        'nilai_perolehan',
        'tanggal_perolehan',
        'kondisi',
        'lokasi',
        'gambar',
    ];

    public function unitUsaha()
    {
        return $this->belongsTo(UnitUsaha::class);
    }
}
