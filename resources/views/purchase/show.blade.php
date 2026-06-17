<x-app-layout>

    <x-slot name="header">
        <div class="mt-16 flex justify-between items-center">

            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Detail Pembelian
                </h2>

                <p class="text-sm text-gray-500">
                    Informasi transaksi pembelian
                </p>
            </div>

            <div class="flex gap-2">

                <a href="{{ route('purchase.pdf', $purchase->id) }}" target="_blank"
                    class="px-5 py-3 bg-red-600 text-white rounded-xl hover:bg-red-700">
                    Export PDF
                </a>

                <a href="{{ route('purchase.index') }}" class="px-5 py-3 bg-gray-200 rounded-xl">
                    Kembali
                </a>

            </div>

        </div>
    </x-slot>

    <div class="p-6 space-y-6">

        <!-- Header Transaksi -->
        <div class="bg-white rounded-2xl shadow p-6">

            <h3 class="text-lg font-semibold mb-4">
                Informasi Pembelian
            </h3>

            <div class="grid md:grid-cols-2 gap-4">

                <div>
                    <span class="text-gray-500">Kode Pembelian</span>
                    <p class="font-semibold">
                        {{ $purchase->kode_pembelian }}
                    </p>
                </div>

                <div>
                    <span class="text-gray-500">Tanggal</span>
                    <p class="font-semibold">
                        {{ \Carbon\Carbon::parse($purchase->tanggal)->format('d-m-Y') }}
                    </p>
                </div>

                <div>
                    <span class="text-gray-500">Supplier</span>
                    <p class="font-semibold">
                        {{ $purchase->supplier->nama_supplier ?? '-' }}
                    </p>
                </div>

                <div>
                    <span class="text-gray-500">Unit Usaha</span>
                    <p class="font-semibold">
                        {{ $purchase->unitUsaha->nama_usaha ?? '-' }}
                    </p>
                </div>

                <div>
                    <span class="text-gray-500">User Input</span>
                    <p class="font-semibold">
                        {{ $purchase->user->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <span class="text-gray-500">Status</span>

                    <p>
                        <span
                            class="px-3 py-1 rounded-full text-sm
                            @if ($purchase->status == 'received') bg-green-100 text-green-700
                            @elseif($purchase->status == 'draft')
                                bg-yellow-100 text-yellow-700
                            @else
                                bg-red-100 text-red-700 @endif">

                            {{ ucfirst($purchase->status) }}

                        </span>
                    </p>

                </div>

            </div>

            @if ($purchase->keterangan)
                <div class="mt-4">

                    <span class="text-gray-500">
                        Keterangan
                    </span>

                    <p class="mt-1">
                        {{ $purchase->keterangan }}
                    </p>

                </div>
            @endif

        </div>

        <!-- Detail Barang -->
        <div class="bg-white rounded-2xl shadow overflow-hidden">

            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold">
                    Detail Barang
                </h3>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-gray-100">

                        <tr>
                            <th class="px-6 py-4 text-left">No</th>
                            <th class="px-6 py-4 text-left">Produk</th>
                            <th class="px-6 py-4 text-center">Qty</th>
                            <th class="px-6 py-4 text-right">Harga</th>
                            <th class="px-6 py-4 text-right">Subtotal</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($purchase->details as $detail)
                            <tr class="border-t">

                                <td class="px-6 py-4">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $detail->product->nama_produk ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-center">
                                    {{ number_format($detail->qty, 2) }}
                                </td>

                                <td class="px-6 py-4 text-right">
                                    Rp {{ number_format($detail->harga, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4 text-right font-semibold">
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center py-8 text-gray-500">
                                    Tidak ada detail barang
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        <!-- Ringkasan -->
        <div class="bg-white rounded-2xl shadow p-6">

            <div class="max-w-md ml-auto">

                <div class="flex justify-between py-2">
                    <span>Subtotal</span>

                    <span>
                        Rp {{ number_format($purchase->subtotal, 0, ',', '.') }}
                    </span>
                </div>

                <div class="flex justify-between py-2">
                    <span>Diskon</span>

                    <span>
                        Rp {{ number_format($purchase->diskon, 0, ',', '.') }}
                    </span>
                </div>

                <hr class="my-2">

                <div class="flex justify-between py-2">

                    <span class="font-bold text-lg">
                        Grand Total
                    </span>

                    <span class="font-bold text-lg text-blue-700">
                        Rp {{ number_format($purchase->grand_total, 0, ',', '.') }}
                    </span>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
