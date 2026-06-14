<?php

namespace App\Exports;

use App\Models\Purchase;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PurchaseExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    protected $start;
    protected $end;

    public function __construct($start = null, $end = null)
    {
        $this->start = $start;
        $this->end = $end;
    }

    public function collection(): Collection
    {
        $query = Purchase::with([
            'supplier',
            'user',
            'details.product'
        ]);

        if ($this->start) {
            $query->whereDate('tanggal', '>=', $this->start);
        }

        if ($this->end) {
            $query->whereDate('tanggal', '<=', $this->end);
        }

        $purchases = $query->get();

        $data = [];

        foreach ($purchases as $purchase) {
            foreach ($purchase->details as $detail) {
                $data[] = [
                    'kode_pembelian' => $purchase->kode_pembelian,
                    'tanggal'        => $purchase->tanggal,
                    'supplier'       => $purchase->supplier->nama_supplier ?? '-',
                    'user'           => $purchase->user->name ?? '-',
                    'produk'         => $detail->product->nama_produk ?? '-',
                    'qty'            => $detail->qty,
                    'harga'          => $detail->harga,
                    'subtotal'       => $detail->subtotal,
                    'grand_total'    => $purchase->grand_total,
                    'status'         => $purchase->status,
                ];
            }
        }

        return collect($data);
    }

    public function headings(): array
    {
        return [
            'Kode Pembelian',
            'Tanggal',
            'Supplier',
            'User',
            'Produk',
            'Qty',
            'Harga',
            'Subtotal',
            'Grand Total',
            'Status',
        ];
    }
}
