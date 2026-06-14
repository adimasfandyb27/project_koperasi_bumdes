<?php

namespace App\Exports;

use App\Models\Sales;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SalesExport implements FromCollection, WithHeadings
{
    protected $start;
    protected $end;

    public function __construct($start = null, $end = null)
    {
        $this->start = $start;
        $this->end = $end;
    }

    public function collection(): Collection
    {
        $query = Sales::with([
            'unitUsaha',
            'user',
            'details.product'
        ]);

        if ($this->start) {
            $query->whereDate('tanggal', '>=', $this->start);
        }

        if ($this->end) {
            $query->whereDate('tanggal', '<=', $this->end);
        }

        $sales = $query->get();

        $data = [];

        foreach ($sales as $sale) {
            foreach ($sale->details as $detail) {
                $data[] = [
                    'kode_penjualan' => $sale->kode_penjualan,
                    'tanggal'        => $sale->tanggal,
                    'unit_usaha'     => $sale->unitUsaha->nama_usaha ?? '-',
                    'user'           => $sale->user->name ?? '-',
                    'produk'         => $detail->product->nama_produk ?? '-',
                    'qty'            => $detail->qty,
                    'harga'          => $detail->harga,
                    'subtotal'       => $detail->subtotal,
                    'total'          => $sale->total,
                    'status'         => $sale->status,
                ];
            }
        }

        return collect($data);
    }

    public function headings(): array
    {
        return [
            'Kode Penjualan',
            'Tanggal',
            'Unit Usaha',
            'User',
            'Produk',
            'Qty',
            'Harga',
            'Subtotal',
            'Total',
            'Status',
        ];
    }
}
