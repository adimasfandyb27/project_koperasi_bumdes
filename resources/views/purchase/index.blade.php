<x-app-layout>

    <x-slot name="header">
        <div class="mt-16 flex flex-col md:flex-row md:justify-between md:items-center gap-4">

            <div>
                <h2 class="text-2xl font-bold text-gray-900">Data Pembelian</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Kelola data pembelian Koperasi BUMDes
                </p>
            </div>

            @can('purchase.create')
                <a href="{{ route('purchase.create') }}"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-xl shadow-sm transition">
                    + Tambah Pembelian
                </a>
            @endcan

        </div>
    </x-slot>

    <div class="p-6 space-y-6">

        {{-- STAT --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="bg-white rounded-2xl p-6 border shadow-sm">
                <p class="text-sm text-gray-500">Total Transaksi</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2">{{ $purchase->count() }}</h3>
            </div>

            <div class="bg-white rounded-2xl p-6 border shadow-sm">
                <p class="text-sm text-gray-500">Total Grand Total</p>
                <h3 class="text-3xl font-bold text-green-600 mt-2">
                    Rp {{ number_format($purchase->sum('grand_total'), 0, ',', '.') }}
                </h3>
            </div>

            <div class="bg-white rounded-2xl p-6 border shadow-sm">
                <p class="text-sm text-gray-500">Supplier Terlibat</p>
                <h3 class="text-3xl font-bold text-indigo-600 mt-2">
                    {{ $purchase->pluck('supplier_id')->unique()->count() }}
                </h3>
            </div>

        </div>

        {{-- FILTER --}}
        <div class="bg-white border rounded-2xl shadow-sm p-5">

            <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">

                {{-- SEARCH --}}
                <div class="relative">
                    <span class="absolute left-3 top-2.5 text-gray-400">🔎</span>
                    <input type="text" id="customSearch" placeholder="Cari kode / supplier..."
                        class="pl-9 pr-4 py-2.5 border rounded-xl w-full md:w-80 focus:ring-2 focus:ring-indigo-500">
                </div>

                {{-- EXPORT --}}
                <form method="GET" action="{{ route('purchase.export.pdf') }}" class="flex gap-2 flex-wrap">

                    <input type="date" name="start" class="border rounded-xl px-3 py-2">
                    <input type="date" name="end" class="border rounded-xl px-3 py-2">

                    <button class="bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 rounded-xl">
                        Export PDF
                    </button>

                </form>

            </div>

        </div>

        {{-- TABLE --}}
        <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">

            <div class="overflow-x-auto max-h-[700px] overflow-y-auto">

                <table id="purchaseTable" class="w-full text-sm">

                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase sticky top-0 z-10">
                        <tr>
                            <th class="px-6 py-4 bg-gray-50 text-left">No</th>
                            <th class="px-6 py-4 bg-gray-50 text-left">Kode</th>
                            <th class="px-6 py-4 bg-gray-50 text-left">Tanggal</th>
                            <th class="px-6 py-4 bg-gray-50 text-left">Supplier</th>
                            <th class="px-6 py-4 bg-gray-50 text-right">Subtotal</th>
                            <th class="px-6 py-4 bg-gray-50 text-right">Grand Total</th>
                            <th class="px-6 py-4 bg-gray-50 text-center">Status</th>
                            <th class="px-6 py-4  bg-gray-50">
                                <div class="flex items-center justify-center ">
                                    Aksi
                                </div>
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($purchase as $item)
                            <tr class="hover:bg-gray-50 transition">

                                <td class="px-6 py-4">{{ $loop->iteration }}</td>

                                <td class="px-6 py-4 font-semibold text-indigo-600">
                                    {{ $item->kode_pembelian }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $item->supplier->nama_supplier ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-right">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4 text-right font-bold">
                                    Rp {{ number_format($item->grand_total, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4 text-center">

                                    @if ($item->status == 'received')
                                        <span class="px-3 py-1 text-xs rounded-full bg-green-50 text-green-700 border">
                                            Received
                                        </span>
                                    @elseif($item->status == 'draft')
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

                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-2">

                                        @can('purchase.edit')
                                            <a href="{{ route('purchase.edit', $item->id) }}"
                                                class="px-3 py-1.5 text-xs rounded-lg bg-indigo-100 text-indigo-700 hover:bg-indigo-200">
                                                Edit
                                            </a>
                                        @endcan

                                        @can('purchase.view')
                                            <a href="{{ route('purchase.show', $item->id) }}"
                                                class="px-3 py-1.5 text-xs rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200">
                                                Detail
                                            </a>
                                        @endcan

                                        @can('purchase.delete')
                                            <form action="{{ route('purchase.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button onclick="return confirm('Hapus data ini?')"
                                                    class="px-3 py-1.5 text-xs rounded-lg bg-red-100 text-red-700 hover:bg-red-200">
                                                    Delete
                                                </button>
                                            </form>
                                        @endcan

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-12 text-gray-500">
                                    Belum ada data pembelian
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- DATATABLES --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {

            let table = $('#purchaseTable').DataTable({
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
