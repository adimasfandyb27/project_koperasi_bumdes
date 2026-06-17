<x-app-layout>

    <x-slot name="header">
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-800">
                Detail Penjualan
            </h2>
            <p class="text-sm text-gray-500">
                Informasi lengkap transaksi penjualan
            </p>
        </div>
    </x-slot>

    <div class="p-6">

        <div class="bg-white rounded-2xl shadow p-6">

            <!-- HEADER INFO -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

                <div>
                    <p class="text-sm text-gray-500">Kode Penjualan</p>
                    <p class="font-semibold">{{ $sale->kode_penjualan }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Tanggal</p>
                    <p class="font-semibold">{{ $sale->tanggal }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Unit Usaha</p>
                    <p class="font-semibold">{{ $sale->unitUsaha->nama_usaha ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">User</p>
                    <p class="font-semibold">{{ $sale->user->name ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Status</p>
                    <span
                        class="px-3 py-1 rounded-full text-white text-sm
                        @if ($sale->status == 'paid') bg-green-600
                        @elseif($sale->status == 'draft') bg-yellow-500
                        @else bg-red-500 @endif">
                        {{ strtoupper($sale->status) }}
                    </span>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Total</p>
                    <p class="font-bold text-lg text-blue-600">
                        Rp {{ number_format($sale->total, 0, ',', '.') }}
                    </p>
                </div>

            </div>

            <!-- DETAIL TABLE -->
            <div class="overflow-x-auto">

                <table class="w-full border">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border p-2">Produk</th>
                            <th class="border p-2">Qty</th>
                            <th class="border p-2">Harga</th>
                            <th class="border p-2">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($sale->details as $detail)
                            <tr>
                                <td class="border p-2">
                                    {{ $detail->product->nama_produk ?? '-' }}
                                </td>

                                <td class="border p-2">
                                    {{ $detail->qty }}
                                </td>

                                <td class="border p-2">
                                    Rp {{ number_format($detail->harga, 0, ',', '.') }}
                                </td>

                                <td class="border p-2">
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach

                    </tbody>

                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-right font-bold p-2">
                                TOTAL
                            </td>
                            <td class="font-bold p-2 text-blue-600">
                                Rp {{ number_format($sale->total, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>

                </table>

            </div>

            <!-- BUTTON -->
            <div class="mt-6 flex justify-end gap-2">

                <a href="{{ route('sales.pdf', $sale->id) }}" target="_blank"
                    class="px-5 py-2 bg-red-600 text-white rounded-xl">
                    Export PDF
                </a>

                <a href="{{ route('sales.index') }}" class="px-5 py-2 bg-gray-200 rounded-xl">
                    Kembali
                </a>

            </div>

        </div>

    </div>

</x-app-layout>
