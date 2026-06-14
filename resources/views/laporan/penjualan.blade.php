<x-app-layout>

    <x-slot name="header">
        <div class="mt-16 flex flex-col md:flex-row md:justify-between md:items-center gap-4">

            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    Laporan Penjualan
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Data laporan transaksi penjualan
                </p>
            </div>

        </div>
    </x-slot>

    <div class="p-6 space-y-6">

        {{-- FILTER --}}
        {{-- <div class="bg-white border rounded-2xl shadow-sm p-5">

            <form method="GET">

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                    <div>
                        <label class="text-sm text-gray-600">Tanggal Awal</label>
                        <input type="date" name="tanggal_awal" value="{{ request('tanggal_awal') }}"
                            class="w-full border rounded-xl px-4 py-2 mt-1">
                    </div>

                    <div>
                        <label class="text-sm text-gray-600">Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}"
                            class="w-full border rounded-xl px-4 py-2 mt-1">
                    </div>

                    <div>
                        <label class="text-sm text-gray-600">Unit Usaha</label>
                        <select name="unit_usaha_id" class="w-full border rounded-xl px-4 py-2 mt-1">

                            <option value="">Semua Unit</option>

                            @foreach ($unitUsaha as $usaha)
                                <option value="{{ $usaha->id }}"
                                    {{ request('unit_usaha_id') == $usaha->id ? 'selected' : '' }}>
                                    {{ $usaha->nama_usaha }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div>
                        <label class="text-sm text-gray-600">Status</label>
                        <select name="status" class="w-full border rounded-xl px-4 py-2 mt-1">

                            <option value="">Semua</option>
                            <option value="draft">Draft</option>
                            <option value="paid">Paid</option>
                            <option value="cancel">Cancel</option>

                        </select>
                    </div>

                </div>

                <div class="mt-4">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl">
                        Filter Data
                    </button>
                </div>

            </form>

        </div> --}}

        {{-- SUMMARY --}}
        <div class="bg-green-50 border border-green-200 rounded-2xl p-5">
            <p class="text-sm text-green-700">Total Penjualan</p>
            <h3 class="text-3xl font-bold text-green-800 mt-1">
                Rp {{ number_format($grandTotal, 0, ',', '.') }}
            </h3>
        </div>

        {{-- CHART --}}
        <div class="bg-white border rounded-2xl shadow-sm p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-900">
                Grafik Penjualan
            </h3>
            <canvas id="salesChart"></canvas>
        </div>

        {{-- TABLE --}}
        <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">

            {{-- SEARCH --}}
            <div class="p-5 border-b flex justify-between items-center">
                <h3 class="font-semibold text-gray-900">Data Transaksi</h3>

                <input type="text" id="customSearch" placeholder="Cari kode / user / unit..."
                    class="border rounded-xl px-4 py-2 w-64 focus:ring-2 focus:ring-indigo-500">
            </div>

            {{-- TABLE WRAPPER --}}
            <div class="overflow-x-auto max-h-[650px] overflow-y-auto">

                <table id="reportTable" class="w-full text-sm">

                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase sticky top-0 z-10">
                        <tr>
                            <th class="px-6 py-4 text-left">Kode</th>
                            <th class="px-6 py-4 text-left">Tanggal</th>
                            <th class="px-6 py-4 text-left">Unit Usaha</th>
                            <th class="px-6 py-4 text-left">User</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Total</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($sales as $sale)
                            <tr class="hover:bg-gray-50 transition">

                                <td class="px-6 py-4 font-semibold text-indigo-600">
                                    {{ $sale->kode_penjualan }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $sale->tanggal }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $sale->unitUsaha?->nama_usaha }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $sale->user?->name }}
                                </td>

                                <td class="px-6 py-4 text-center">

                                    @if ($sale->status == 'paid')
                                        <span class="px-3 py-1 text-xs rounded-full bg-green-50 text-green-700 border">
                                            Paid
                                        </span>
                                    @elseif($sale->status == 'draft')
                                        <span
                                            class="px-3 py-1 text-xs rounded-full bg-yellow-50 text-yellow-700 border">
                                            Draft
                                        </span>
                                    @else
                                        <span class="px-3 py-1 text-xs rounded-full bg-red-50 text-red-700 border">
                                            Cancel
                                        </span>
                                    @endif

                                </td>

                                <td class="px-6 py-4 text-right font-semibold">
                                    Rp {{ number_format($sale->total, 0, ',', '.') }}
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-12 text-gray-500">
                                    Data tidak ditemukan
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- CHART JS --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        new Chart(document.getElementById('salesChart'), {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Total Penjualan',
                    data: @json($chartData),
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79,70,229,0.1)',
                    tension: 0.3
                }]
            }
        });
    </script>

    {{-- DATATABLES --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {

            let table = $('#reportTable').DataTable({
                pageLength: 10,
                lengthChange: false,
                dom: 'rt<"bottom"ip>',
                ordering: true
            });

            $('#customSearch').on('keyup', function() {
                table.search(this.value).draw();
            });

        });
    </script>

</x-app-layout>
