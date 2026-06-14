<x-app-layout>

    <x-slot name="header">
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-800">
                Laporan Pembelian
            </h2>
            <p class="text-sm text-gray-500">
                Data laporan transaksi pembelian
            </p>
        </div>
    </x-slot>

    <div class="p-6 space-y-6">

        <!-- FILTER (Enterprise Card) -->
        {{-- <div class="bg-white rounded-2xl shadow p-6">
            <form method="GET">

                <div class="grid md:grid-cols-5 gap-4">

                    <div>
                        <label class="text-sm text-gray-600 mb-2 block">Tanggal Awal</label>
                        <input type="date" name="tanggal_awal" value="{{ request('tanggal_awal') }}"
                            class="w-full border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="text-sm text-gray-600 mb-2 block">Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}"
                            class="w-full border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="text-sm text-gray-600 mb-2 block">Supplier</label>
                        <select name="supplier_id"
                            class="w-full border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500">

                            <option value="">Semua Supplier</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">
                                    {{ $supplier->nama_supplier }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div>
                        <label class="text-sm text-gray-600 mb-2 block">Unit Usaha</label>
                        <select name="unit_usaha_id"
                            class="w-full border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500">

                            <option value="">Semua Unit</option>
                            @foreach ($unitUsaha as $usaha)
                                <option value="{{ $usaha->id }}">
                                    {{ $usaha->nama_usaha }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div>
                        <label class="text-sm text-gray-600 mb-2 block">Status</label>
                        <select name="status"
                            class="w-full border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500">

                            <option value="">Semua</option>
                            <option value="draft">Draft</option>
                            <option value="received">Received</option>
                            <option value="cancel">Cancel</option>

                        </select>
                    </div>

                </div>

                <div class="mt-5 flex justify-end">
                    <button class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-3 rounded-xl shadow">
                        Filter Data
                    </button>
                </div>

            </form>
        </div> --}}

        <!-- CHART CARD -->
        <div class="bg-white rounded-2xl shadow p-6">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">
                Grafik Pembelian Harian
            </h3>
            <canvas id="purchaseChart"></canvas>
        </div>

        <!-- SUMMARY CARD -->
        <div class="bg-orange-50 border border-orange-200 rounded-2xl p-6">
            <p class="text-sm text-orange-700 font-medium">
                Total Pembelian
            </p>
            <h3 class="text-3xl font-bold text-orange-800 mt-2">
                Rp {{ number_format($grandTotal, 0, ',', '.') }}
            </h3>
        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-2xl shadow overflow-hidden">
            <div class="overflow-x-auto">

                <table id="purchaseTable" class="w-full text-sm">

                    <thead class="bg-gray-100 sticky top-0 z-10">
                        <tr>
                            <th class="p-3 text-left">Kode</th>
                            <th class="p-3 text-left">Tanggal</th>
                            <th class="p-3 text-left">Supplier</th>
                            <th class="p-3 text-left">Unit Usaha</th>
                            <th class="p-3 text-center">Status</th>
                            <th class="p-3 text-right">Total</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($purchases as $purchase)
                            <tr class="border-t hover:bg-gray-50 transition">
                                <td class="p-3 font-medium text-blue-700">
                                    {{ $purchase->kode_pembelian }}
                                </td>

                                <td class="p-3">
                                    {{ $purchase->tanggal }}
                                </td>

                                <td class="p-3">
                                    {{ $purchase->supplier?->nama_supplier }}
                                </td>

                                <td class="p-3">
                                    {{ $purchase->unitUsaha?->nama_usaha }}
                                </td>

                                <td class="p-3 text-center">
                                    <span
                                        class="px-3 py-1 rounded-full text-xs
                                        @if ($purchase->status == 'received') bg-green-100 text-green-700
                                        @elseif($purchase->status == 'draft') bg-yellow-100 text-yellow-700
                                        @else bg-red-100 text-red-700 @endif">

                                        {{ ucfirst($purchase->status) }}

                                    </span>
                                </td>

                                <td class="p-3 text-right font-semibold">
                                    Rp {{ number_format($purchase->grand_total, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-10 text-gray-500">
                                    Data tidak ditemukan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>
        </div>

    </div>

    <!-- CHART -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('purchaseChart');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Total Pembelian',
                    data: @json($chartData),
                    borderColor: 'rgb(249, 115, 22)',
                    backgroundColor: 'rgba(249, 115, 22, 0.2)',
                    tension: 0.3
                }]
            }
        });
    </script>

    <!-- DATATABLES -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <script>
        $('#purchaseTable').DataTable({
            pageLength: 10,
            ordering: true,
            responsive: true
        });
    </script>

</x-app-layout>
