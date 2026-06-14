<x-app-layout>

    <x-slot name="header">

        <div
            class="mt-16 relative overflow-hidden rounded-3xl bg-gradient-to-r from-amber-600 via-orange-600 to-yellow-600 p-8 shadow-xl">

            <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -mr-20 -mt-20">
            </div>

            <div class="absolute bottom-0 left-0 w-56 h-56 bg-black/5 rounded-full -ml-20 -mb-20">
            </div>

            <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                <div>

                    <div
                        class="inline-flex items-center px-3 py-1 rounded-full bg-white/20 text-white text-xs font-medium mb-3">

                        SUPPLIER MANAGEMENT

                    </div>

                    <h2 class="text-3xl font-bold text-white">
                        Data Supplier
                    </h2>

                    <p class="text-amber-100 mt-2">
                        Kelola supplier dan mitra pemasok koperasi secara terpusat
                    </p>

                </div>

                <a href="{{ route('supplier.create') }}"
                    class="inline-flex items-center gap-2 bg-white text-orange-700 px-6 py-3 rounded-2xl font-medium shadow-lg hover:scale-105 transition">

                    + Tambah Supplier

                </a>

            </div>

        </div>

    </x-slot>

    <div class="p-6 space-y-6">

        {{-- STAT CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div
                class="bg-white/80 backdrop-blur-xl border border-white/30 rounded-3xl p-6 shadow-sm hover:shadow-lg transition">

                <p class="text-sm text-slate-500">
                    Total Supplier
                </p>

                <h3 class="text-3xl font-bold text-slate-900 mt-2">
                    {{ $supplier->count() }}
                </h3>

            </div>

            <div
                class="bg-white/80 backdrop-blur-xl border border-white/30 rounded-3xl p-6 shadow-sm hover:shadow-lg transition">

                <p class="text-sm text-slate-500">
                    Supplier Aktif
                </p>

                <h3 class="text-3xl font-bold text-emerald-600 mt-2">
                    {{ $supplier->where('status', 'active')->count() }}
                </h3>

            </div>

            <div
                class="bg-white/80 backdrop-blur-xl border border-white/30 rounded-3xl p-6 shadow-sm hover:shadow-lg transition">

                <p class="text-sm text-slate-500">
                    Supplier Nonaktif
                </p>

                <h3 class="text-3xl font-bold text-red-500 mt-2">
                    {{ $supplier->where('status', 'inactive')->count() }}
                </h3>

            </div>

        </div>

        {{-- TABLE --}}
        <div class="bg-white/80 backdrop-blur-xl border border-white/30 rounded-3xl shadow-sm overflow-hidden">

            {{-- HEADER BAR --}}
            <div
                class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 p-6 border-b border-slate-200">

                <div>
                    <h3 class="text-lg font-semibold text-slate-900">
                        Data Supplier
                    </h3>

                    <p class="text-sm text-slate-500">
                        Daftar supplier dan pemasok koperasi
                    </p>
                </div>

                <div class="relative">

                    <svg class="w-5 h-5 absolute left-3 top-3 text-slate-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z" />

                    </svg>

                    <input type="text" id="customSearch" placeholder="Cari supplier..."
                        class="w-full lg:w-80 pl-10 pr-4 py-3 rounded-2xl border border-slate-300 focus:border-orange-500 focus:ring-4 focus:ring-orange-100">

                </div>

            </div>

            {{-- TABLE WRAPPER --}}
            <div class="overflow-x-auto max-h-[650px] overflow-y-auto">

                <table id="supplierTable" class="w-full text-sm">

                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider sticky top-0 z-10">
                        <tr>
                            <th class="px-6 py-4 bg-gray-50 text-left">No</th>
                            <th class="px-6 py-4 bg-gray-50 text-left">Kode</th>
                            <th class="px-6 py-4 bg-gray-50 text-left">Nama</th>
                            <th class="px-6 py-4 bg-gray-50 text-left">Telepon</th>
                            <th class="px-6 py-4 bg-gray-50 text-left">Email</th>
                            <th class="px-6 py-4 bg-gray-50 text-left">Alamat</th>
                            <th class="px-6 py-4 bg-gray-50 text-center">Status</th>
                            <th class="px-6 py-4  bg-gray-50">
                                <div class="flex items-center justify-center ">
                                    Aksi
                                </div>
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($supplier as $item)
                            <tr class="hover:bg-gray-50 transition">

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4">

                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full bg-orange-50 text-orange-700 border border-orange-200 text-xs font-semibold">

                                        {{ $item->kode_supplier }}

                                    </span>

                                </td>

                                <td class="px-6 py-4 text-gray-900">
                                    {{ $item->nama_supplier }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $item->telepon ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $item->email ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ \Illuminate\Support\Str::limit($item->alamat, 40, '...') ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-center">

                                    @if ($item->status == 'active')
                                        <span
                                            class="px-3 py-1 text-xs rounded-full bg-green-50 text-green-700 border border-green-200">
                                            Active
                                        </span>
                                    @else
                                        <span
                                            class="px-3 py-1 text-xs rounded-full bg-red-50 text-red-700 border border-red-200">
                                            Inactive
                                        </span>
                                    @endif

                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-2">

                                        @can('supplier.edit')
                                            <a href="{{ route('supplier.edit', $item->id) }}"
                                                class="px-3 py-1.5 text-xs rounded-xl bg-orange-100 hover:bg-orange-200 text-orange-700 transition">
                                                Edit
                                            </a>
                                        @endcan

                                        @can('supplier.delete')
                                            <form action="{{ route('supplier.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button onclick="return confirm('Yakin ingin menghapus supplier ini?')"
                                                    class="px-3 py-1.5 text-xs rounded-xl bg-red-100 hover:bg-red-200 text-red-700 transition">
                                                    Delete
                                                </button>
                                            </form>
                                        @endcan

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-16 text-center">

                                    <div class="flex flex-col items-center gap-3">

                                        <div
                                            class="w-16 h-16 rounded-2xl bg-orange-100 flex items-center justify-center text-3xl">

                                            🚚

                                        </div>

                                        <div>

                                            <h4 class="font-semibold text-slate-700">
                                                Belum Ada Supplier
                                            </h4>

                                            <p class="text-sm text-slate-500">
                                                Tambahkan supplier pertama untuk mulai mengelola pemasok.
                                            </p>

                                        </div>

                                    </div>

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

            let table = $('#supplierTable').DataTable({
                pageLength: 10,
                lengthChange: false,
                responsive: true,
                dom: 'rt<"bottom"ip>',
                language: {
                    paginate: {
                        previous: "‹",
                        next: "›"
                    }
                }
            });

            $('#customSearch').on('keyup', function() {
                table.search(this.value).draw();
            });

        });
    </script>

</x-app-layout>
