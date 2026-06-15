<?php

namespace App\Models;

use Carbon\Carbon;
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

    public static function generateKode($tanggal)
    {
        $tanggal = Carbon::parse($tanggal);

        $prefix = 'PBL' . $tanggal->format('Ymd');

        $lastSale = self::where('kode_pembelian', 'like', $prefix . '%')
            ->lockForUpdate()
            ->latest('id')
            ->first();

        $nextNumber = 1;

        if ($lastSale) {
            $nextNumber = ((int) substr($lastSale->kode_penjualan, -4)) + 1;
        }

        return $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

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
