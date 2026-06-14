<x-app-layout>

    <x-slot name="header">
        <div class="pt-6 flex justify-between items-center">

            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Laporan Produk Terlaris
                </h2>

                <p class="text-sm text-gray-500">
                    Monitoring produk dengan penjualan tertinggi
                </p>
            </div>

        </div>
    </x-slot>

    <div class="p-6 bg-gray-50 min-h-screen">

        {{-- FILTER --}}
        <div class="bg-white rounded-2xl shadow p-6 mb-6">

            <form method="GET">
                <div class="grid md:grid-cols-4 gap-4 items-end">

                    {{-- Tanggal Awal --}}
                    <div>
                        <label class="text-xs text-gray-500">Tanggal Awal</label>
                        <input type="date" name="tanggal_awal" value="{{ request('tanggal_awal') }}"
                            class="w-full border border-gray-300 rounded-xl h-[48px] px-4 focus:ring-2 focus:ring-blue-200">
                    </div>

                    {{-- Tanggal Akhir --}}
                    <div>
                        <label class="text-xs text-gray-500">Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}"
                            class="w-full border border-gray-300 rounded-xl h-[48px] px-4 focus:ring-2 focus:ring-blue-200">
                    </div>

                    {{-- Unit Usaha --}}
                    <div>
                        <label class="text-xs text-gray-500">Unit Usaha</label>
                        <select name="unit_usaha_id"
                            class="w-full border border-gray-300 rounded-xl h-[48px] px-4 focus:ring-2 focus:ring-blue-200">

                            <option value="">Semua Unit Usaha</option>

                            @foreach ($unitUsaha as $usaha)
                                <option value="{{ $usaha->id }}"
                                    {{ request('unit_usaha_id') == $usaha->id ? 'selected' : '' }}>
                                    {{ $usaha->nama_usaha }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- Button --}}
                    <div>
                        <button type="submit"
                            class="w-full h-[48px] bg-blue-700 hover:bg-blue-800 text-white rounded-xl shadow-md transition">
                            Filter Laporan
                        </button>
                    </div>

                </div>
            </form>

        </div>

        {{-- SUMMARY --}}
        <div class="grid md:grid-cols-3 gap-6 mb-6">

            <div class="bg-white rounded-2xl shadow p-6 hover:shadow-lg transition">
                <p class="text-gray-500 text-sm">Total Produk Terjual</p>
                <h3 class="text-3xl font-bold text-blue-700 mt-2">
                    {{ number_format($totalProduk) }}
                </h3>
            </div>

            <div class="bg-white rounded-2xl shadow p-6 hover:shadow-lg transition">
                <p class="text-gray-500 text-sm">Total Qty Terjual</p>
                <h3 class="text-3xl font-bold text-green-700 mt-2">
                    {{ number_format($totalQty) }}
                </h3>
            </div>

            <div class="bg-white rounded-2xl shadow p-6 hover:shadow-lg transition">
                <p class="text-gray-500 text-sm">Total Omzet</p>
                <h3 class="text-2xl font-bold text-purple-700 mt-2">
                    Rp {{ number_format($totalOmzet, 0, ',', '.') }}
                </h3>
            </div>

        </div>

        {{-- TABLE --}}
        <div class="bg-white rounded-2xl shadow overflow-hidden">

            <div class="px-6 py-4 border-b bg-white">
                <h3 class="font-semibold text-gray-700">
                    Ranking Produk Terlaris
                </h3>
            </div>

            <div class="overflow-x-auto">

                <table id="bestSellerTable" class="w-full">

                    <thead class="bg-gray-100 sticky top-0 z-10">
                        <tr>
                            <th class="px-6 py-4 text-center">Rank</th>
                            <th class="px-6 py-4 text-left">Kode Produk</th>
                            <th class="px-6 py-4 text-left">Nama Produk</th>
                            <th class="px-6 py-4 text-right">Qty Terjual</th>
                            <th class="px-6 py-4 text-right">Omzet</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($produkTerlaris as $index => $item)
                            <tr class="border-t hover:bg-gray-50/70 transition">

                                <td class="px-6 py-4 text-center">

                                    @if ($index == 0)
                                        <span
                                            class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-semibold">
                                            #1 Top
                                        </span>
                                    @elseif($index == 1)
                                        <span
                                            class="bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-xs font-semibold">
                                            #2 Top
                                        </span>
                                    @elseif($index == 2)
                                        <span
                                            class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs font-semibold">
                                            #3 Top
                                        </span>
                                    @else
                                        <span class="font-semibold text-gray-600">
                                            #{{ $index + 1 }}
                                        </span>
                                    @endif

                                </td>

                                <td class="px-6 py-4 text-gray-700">
                                    {{ $item->kode_produk }}
                                </td>

                                <td class="px-6 py-4 font-medium text-gray-800">
                                    {{ $item->nama_produk }}
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <span
                                        class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                                        {{ number_format($item->total_qty) }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-right font-semibold text-blue-700">
                                    Rp {{ number_format($item->total_penjualan, 0, ',', '.') }}
                                </td>

                            </tr>
                        @empty

                            <tr>
                                <td colspan="5" class="text-center py-10 text-gray-500">
                                    Belum ada data penjualan
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- DATATABLES -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    {{-- DATA TABLES --}}
    <script>
        $(document).ready(function() {
            $('#bestSellerTable').DataTable({
                pageLength: 10,
                ordering: true,
                searching: true,
                lengthChange: true,

                dom: '<"flex flex-col md:flex-row md:justify-between md:items-center gap-3 mb-4"lf>rt<"flex flex-col md:flex-row md:justify-between md:items-center gap-3 mt-4"ip>',

                language: {
                    search: "",
                    searchPlaceholder: "Cari produk...",
                    lengthMenu: "Tampilkan _MENU_ data"
                }
            });
        });
    </script>

</x-app-layout>
