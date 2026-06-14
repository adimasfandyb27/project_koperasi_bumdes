<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $table = 'services';

    protected $fillable = [
        'unit_usaha_id',
        'nama_jasa',
        'harga',
        'deskripsi',
    ];

    public function unitUsaha()
    {
        return $this->belongsTo(UnitUsaha::class);
    }
}
