<?php

namespace App\Models;

use Carbon\Carbon;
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

    public static function generateKode($tanggal)
    {
         $tanggal = Carbon::parse($tanggal);

        $prefix = 'PTN' . $tanggal->format('Ymd');

        $lastSale = self::where('kode_penjualan', 'like', $prefix . '%')
            ->lockForUpdate()
            ->latest('id')
            ->first();

        $nextNumber = 1;

        if ($lastSale) {
            $nextNumber = ((int) substr($lastSale->kode_penjualan, -4)) + 1;
        }

        return $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }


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
