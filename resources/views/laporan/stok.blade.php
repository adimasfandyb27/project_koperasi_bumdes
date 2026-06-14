<x-app-layout>

    <x-slot name="header">
        <div class="pt-6 flex justify-between items-center mt-16">

            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Laporan Stok Barang
                </h2>

                <p class="text-sm text-gray-500">
                    Monitoring stok seluruh produk secara real-time
                </p>
            </div>

            <a href="{{ route('laporan.stok.export') }}"
                class="inline-flex items-center justify-center bg-purple-600 hover:bg-purple-700 text-white px-5 py-3 rounded-xl shadow transition">
                Export Stok
            </a>

        </div>
    </x-slot>

    <div class="p-6 bg-gray-50 min-h-screen">

        {{-- SUMMARY --}}
        <div class="grid md:grid-cols-3 gap-6 mb-6">

            <div class="bg-white rounded-2xl shadow p-6 hover:shadow-lg transition">
                <p class="text-gray-500 text-sm">Total Produk</p>
                <h3 class="text-3xl font-bold text-blue-700 mt-2">
                    {{ $products->count() }}
                </h3>
            </div>

            <div class="bg-white rounded-2xl shadow p-6 hover:shadow-lg transition">
                <p class="text-gray-500 text-sm">Total Stok</p>
                <h3 class="text-3xl font-bold text-green-600 mt-2">
                    {{ $products->sum('stok') }}
                </h3>
            </div>

            <div class="bg-white rounded-2xl shadow p-6 hover:shadow-lg transition">
                <p class="text-gray-500 text-sm">Nilai Persediaan</p>
                <h3 class="text-xl font-bold text-indigo-700 mt-2">
                    Rp {{ number_format($totalNilaiStok, 0, ',', '.') }}
                </h3>
            </div>

        </div>

        {{-- TABLE CARD --}}
        <div class="bg-white rounded-2xl shadow overflow-hidden">

            <div class="px-6 py-4 border-b flex justify-between items-center">
                <h3 class="font-semibold text-gray-700">
                    Data Stok Produk
                </h3>

                <span class="text-xs text-gray-500">
                    Data akan otomatis terupdate
                </span>
            </div>

            <div class="overflow-x-auto">

                <table id="stokTable" class="w-full">

                    <thead class="bg-gray-100 text-gray-700">

                        <tr>
                            <th class="p-4 text-left">Kode</th>
                            <th class="p-4 text-left">Produk</th>
                            <th class="p-4 text-left">Kategori</th>
                            <th class="p-4 text-left">Unit Usaha</th>
                            <th class="p-4 text-left">Satuan</th>
                            <th class="p-4 text-right">Harga Beli</th>
                            <th class="p-4 text-right">Harga Jual</th>
                            <th class="p-4 text-center">Stok</th>
                            <th class="p-4 text-right">Nilai Stok</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($products as $product)
                            <tr class="border-t hover:bg-gray-50/60 transition">

                                <td class="p-4 font-medium text-blue-700">
                                    {{ $product->kode_produk }}
                                </td>

                                <td class="p-4 text-gray-800 font-medium">
                                    {{ $product->nama_produk }}
                                </td>

                                <td class="p-4 text-gray-600">
                                    {{ $product->kategori }}
                                </td>

                                <td class="p-4 text-gray-600">
                                    {{ $product->unitUsaha?->nama_usaha }}
                                </td>

                                <td class="p-4 text-gray-600">
                                    {{ $product->satuan }}
                                </td>

                                <td class="p-4 text-right">
                                    Rp {{ number_format($product->harga_beli, 0, ',', '.') }}
                                </td>

                                <td class="p-4 text-right">
                                    Rp {{ number_format($product->harga_jual, 0, ',', '.') }}
                                </td>

                                <td class="p-4 text-center">

                                    @if ($product->stok <= 5)
                                        <span
                                            class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">
                                            {{ $product->stok }}
                                        </span>
                                    @else
                                        <span
                                            class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">
                                            {{ $product->stok }}
                                        </span>
                                    @endif

                                </td>

                                <td class="p-4 text-right font-semibold text-gray-800">
                                    Rp {{ number_format($product->stok * $product->harga_beli, 0, ',', '.') }}
                                </td>

                                <td class="p-4 text-center">

                                    <a href="{{ route('laporan.kartu-stok', $product->id) }}"
                                        class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-sm transition">
                                        Kartu Stok
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="10" class="text-center py-10 text-gray-500">
                                    Data tidak ditemukan
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- jQuery + DataTables (MINIMAL CLEAN) --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {

            $('#stokTable').DataTable({
                pageLength: 10,
                ordering: true,
                searching: true,
                lengthChange: true,
                responsive: true,

                dom: '<"flex flex-col md:flex-row md:justify-between md:items-center gap-3 mb-4"lf>rt<"flex flex-col md:flex-row md:justify-between md:items-center gap-3 mt-4"ip>',

                language: {
                    search: "",
                    searchPlaceholder: "Cari produk...",
                    lengthMenu: "Tampilkan _MENU_ data",
                    paginate: {
                        previous: "‹",
                        next: "›"
                    }
                }
            });

        });
    </script>

</x-app-layout>
