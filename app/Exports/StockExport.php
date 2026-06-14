<?php

namespace App\Exports;

use App\Models\Product;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StockExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection(): Collection
    {
        $products = Product::with([
            'purchaseDetails',
            'salesDetails'
        ])->get();

        $data = [];

        foreach ($products as $product) {

            // TOTAL MASUK
            $totalMasuk = $product->purchaseDetails->sum('qty');

            // TOTAL KELUAR
            $totalKeluar = $product->salesDetails->sum('qty');

            // SISA STOK
            $stokAkhir = $totalMasuk - $totalKeluar;

            $data[] = [
                'produk'        => $product->nama_produk,
                'stok_masuk'    => $totalMasuk,
                'stok_keluar'   => $totalKeluar,
                'stok_akhir'    => $stokAkhir,
                'harga_modal'   => $product->harga_modal ?? 0,
                'harga_jual'    => $product->harga_jual ?? 0,
            ];
        }

        return collect($data);
    }

    public function headings(): array
    {
        return [
            'Produk',
            'Stok Masuk',
            'Stok Keluar',
            'Stok Akhir',
            'Harga Modal',
            'Harga Jual',
        ];
    }
}
