```blade
<x-app-layout>

    <x-slot name="header">
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-800">
                Kartu Stok Produk
            </h2>

            <p class="text-sm text-gray-500">
                Riwayat pergerakan stok produk
            </p>
        </div>
    </x-slot>

    <div class="p-6">

        <!-- Informasi Produk -->
        <div class="bg-white rounded-2xl shadow p-6 mb-6">

            <div class="grid md:grid-cols-2 gap-6">

                <div>
                    <p class="text-sm text-gray-500">Kode Produk</p>
                    <h4 class="font-semibold text-lg">
                        {{ $product->kode_produk }}
                    </h4>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Nama Produk</p>
                    <h4 class="font-semibold text-lg">
                        {{ $product->nama_produk }}
                    </h4>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Kategori</p>
                    <h4 class="font-semibold">
                        {{ $product->kategori }}
                    </h4>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Unit Usaha</p>
                    <h4 class="font-semibold">
                        {{ $product->unitUsaha?->nama_usaha }}
                    </h4>
                </div>

            </div>

        </div>

        <!-- Ringkasan -->
        <div class="grid md:grid-cols-4 gap-4 mb-6">

            <div class="bg-white rounded-2xl shadow p-5">
                <p class="text-gray-500 text-sm">
                    Stok Saat Ini
                </p>

                <h3 class="text-3xl font-bold text-blue-700">
                    {{ $product->stok }}
                </h3>
            </div>

            <div class="bg-white rounded-2xl shadow p-5">
                <p class="text-gray-500 text-sm">
                    Total Masuk
                </p>

                <h3 class="text-3xl font-bold text-green-700">
                    {{ $movements->sum('qty_masuk') }}
                </h3>
            </div>

            <div class="bg-white rounded-2xl shadow p-5">
                <p class="text-gray-500 text-sm">
                    Total Keluar
                </p>

                <h3 class="text-3xl font-bold text-red-700">
                    {{ $movements->sum('qty_keluar') }}
                </h3>
            </div>

            <div class="bg-white rounded-2xl shadow p-5">
                <p class="text-gray-500 text-sm">
                    Harga Beli
                </p>

                <h3 class="text-xl font-bold">
                    Rp {{ number_format($product->harga_beli, 0, ',', '.') }}
                </h3>
            </div>

        </div>

        <!-- Filter -->
        <div class="bg-white rounded-2xl shadow p-6 mb-6">

            <form method="GET">

                <div class="grid md:grid-cols-3 gap-4">

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Tanggal Awal
                        </label>

                        <input type="date"
                            name="tanggal_awal"
                            value="{{ request('tanggal_awal') }}"
                            class="w-full border rounded-xl px-4 py-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Tanggal Akhir
                        </label>

                        <input type="date"
                            name="tanggal_akhir"
                            value="{{ request('tanggal_akhir') }}"
                            class="w-full border rounded-xl px-4 py-2">
                    </div>

                    <div class="flex items-end">
                        <button
                            class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-2 rounded-xl">

                            Filter

                        </button>
                    </div>

                </div>

            </form>

        </div>

        <!-- Tabel -->
        <div class="bg-white rounded-2xl shadow overflow-hidden">

            <div class="px-6 py-4 border-b">

                <h3 class="font-semibold text-gray-700">
                    Riwayat Pergerakan Stok
                </h3>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-gray-100">

                        <tr>
                            <th class="p-3 text-left">Tanggal</th>
                            <th class="p-3 text-left">Referensi</th>
                            <th class="p-3 text-left">Tipe</th>
                            <th class="p-3 text-center">Masuk</th>
                            <th class="p-3 text-center">Keluar</th>
                            <th class="p-3 text-center">Saldo</th>
                            <th class="p-3 text-left">Keterangan</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($movements as $item)

                            <tr class="border-t hover:bg-gray-50">

                                <td class="p-3">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                                </td>

                                <td class="p-3 font-medium">
                                    {{ $item->referensi }}
                                </td>

                                <td class="p-3">

                                    @if ($item->tipe == 'purchase')
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                                            Purchase
                                        </span>
                                    @elseif ($item->tipe == 'sale')
                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs">
                                            Sale
                                        </span>
                                    @elseif ($item->tipe == 'production')
                                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs">
                                            Production
                                        </span>
                                    @else
                                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">
                                            Adjustment
                                        </span>
                                    @endif

                                </td>

                                <td class="p-3 text-center text-green-700 font-semibold">
                                    {{ $item->qty_masuk }}
                                </td>

                                <td class="p-3 text-center text-red-700 font-semibold">
                                    {{ $item->qty_keluar }}
                                </td>

                                <td class="p-3 text-center font-bold">
                                    {{ $item->saldo }}
                                </td>

                                <td class="p-3">
                                    {{ $item->keterangan }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7"
                                    class="text-center py-8 text-gray-500">

                                    Belum ada riwayat pergerakan stok

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        <div class="mt-6">

            <a href="{{ route('laporan.stok') }}"
                class="bg-gray-200 hover:bg-gray-300 px-5 py-3 rounded-xl">

                ← Kembali ke Laporan Stok

            </a>

        </div>

    </div>

</x-app-layout>
```
