<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Product;

class UnitUsaha extends Model
{
    use HasFactory;

    protected $table = 'unit_usahas';

    protected $fillable = [
        'kode',
        'nama_usaha',
        'jenis_usaha',
        'deskripsi',
        'status',
    ];


    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function assets()
    {
        return $this->hasMany(Asset::class);
    }

    public function lands()
    {
        return $this->hasMany(Land::class);
    }

    public function productions()
    {
        return $this->hasMany(Production::class);
    }

    public function sales()
    {
        return $this->hasMany(Sales::class);
    }
}
