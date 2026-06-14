<x-app-layout>

    <x-slot name="header">
        <div
            class="mt-16 relative overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-600 via-indigo-700 to-blue-700 p-8 text-white shadow-xl">

            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

                <div>
                    <p class="text-indigo-100 text-sm uppercase tracking-widest">
                        Inventory Management
                    </p>

                    <h1 class="text-3xl font-bold mt-2">
                        Data Product
                    </h1>

                    <p class="text-indigo-100 mt-2">
                        Kelola seluruh produk, stok, harga dan kategori dalam satu dashboard.
                    </p>
                </div>

                @can('product.create')
                    <a href="{{ route('product.create') }}"
                        class="inline-flex items-center gap-2 bg-white text-indigo-700 font-semibold px-5 py-3 rounded-2xl hover:scale-105 transition">
                        ➕ Tambah Product
                    </a>
                @endcan

            </div>

            <div class="absolute -right-10 -top-10 h-40 w-40 bg-white/10 rounded-full blur-3xl">
            </div>

        </div>
    </x-slot>

    <div class="p-6 space-y-6">

        {{-- STAT CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div
                class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:-translate-y-1 hover:shadow-lg transition">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-slate-500 text-sm">
                            Total Product
                        </p>

                        <h3 class="text-4xl font-bold text-slate-900 mt-2">
                            {{ $product->count() }}
                        </h3>
                    </div>

                    <div class="w-14 h-14 rounded-2xl bg-indigo-100 flex items-center justify-center text-2xl">
                        📦
                    </div>

                </div>

            </div>

            <div
                class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:-translate-y-1 hover:shadow-lg transition">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-slate-500 text-sm">
                            Product Aktif
                        </p>

                        <h3 class="text-4xl font-bold text-green-600 mt-2">
                            {{ $product->where('status', '1')->count() }}
                        </h3>
                    </div>

                    <div class="w-14 h-14 rounded-2xl bg-green-100 flex items-center justify-center text-2xl">
                        ✅
                    </div>

                </div>

            </div>

            <div
                class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:-translate-y-1 hover:shadow-lg transition">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-slate-500 text-sm">
                            Stok Menipis
                        </p>

                        <h3 class="text-4xl font-bold text-red-600 mt-2">
                            {{ $product->where('stok', '<=', 5)->count() }}
                        </h3>
                    </div>

                    <div class="w-14 h-14 rounded-2xl bg-red-100 flex items-center justify-center text-2xl">
                        ⚠️
                    </div>

                </div>

            </div>

        </div>

        {{-- TABLE WRAPPER --}}
        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

            {{-- HEADER BAR --}}
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 p-5 border-b">

                <div>
                    <h3 class="text-lg font-semibold text-gray-900">List Product</h3>
                    <p class="text-sm text-gray-500">Data produk koperasi</p>
                </div>

                <div class="relative">
                    <span class="absolute left-3 top-2.5 text-gray-400">🔎</span>
                    <input type="text" id="customSearch" placeholder="Search product..."
                        class="pl-9 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm w-full md:w-72">
                </div>

            </div>

            {{-- TABLE --}}
            <div class="overflow-x-auto max-h-[600px] overflow-y-auto">

                <table id="productTable" class="w-full text-sm">

                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider sticky top-0 z-10">
                        <tr>
                            <th class="px-6 py-4 bg-gray-50 text-left">No</th>
                            <th class="px-6 py-4 bg-gray-50 text-left">Gambar</th>
                            <th class="px-6 py-4 bg-gray-50 text-left">Kode</th>
                            <th class="px-6 py-4 bg-gray-50 text-left">Nama</th>
                            <th class="px-6 py-4 bg-gray-50 text-left">Kategori</th>
                            <th class="px-6 py-4 bg-gray-50 text-left">Satuan</th>
                            <th class="px-6 py-4  bg-gray-50">
                                <div class="flex items-center justify-center ">
                                    Harga Beli
                                </div>
                            </th>
                            <th class="px-6 py-4  bg-gray-50">
                                <div class="flex items-center justify-center ">
                                    Harga Jual
                                </div>
                            </th>
                            <th class="px-6 py-4 bg-gray-50 text-center">Stok</th>
                            <th class="px-6 py-4  bg-gray-50">
                                <div class="flex items-center justify-center ">
                                    Aksi
                                </div>
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($product as $item)
                            <tr class="hover:bg-gray-50 transition">

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4">
                                    @if ($item->gambar)
                                        <img src="{{ asset('storage/' . $item->gambar) }}"
                                            class="w-12 h-12 rounded-lg object-cover border">
                                    @else
                                        <div
                                            class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center text-xs text-gray-500">
                                            No Image
                                        </div>
                                    @endif
                                </td>

                                <td class="px-6 py-4 font-medium text-gray-900">
                                    {{ $item->kode_produk }}
                                </td>

                                <td class="px-6 py-4 text-gray-800">
                                    {{ $item->nama_produk }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $item->kategori ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $item->satuan }}
                                </td>

                                <td class="px-6 py-4 text-right text-gray-700">
                                    Rp {{ number_format($item->harga_beli, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4 text-right text-gray-700">
                                    Rp {{ number_format($item->harga_jual, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4 text-center">

                                    @if ($item->stok <= 0)
                                        <span
                                            class="px-3 py-1 text-xs rounded-full bg-red-50 text-red-700 border border-red-200">
                                            Habis
                                        </span>
                                    @elseif($item->stok <= 10)
                                        <span
                                            class="px-3 py-1 text-xs rounded-full bg-yellow-50 text-yellow-700 border border-yellow-200">
                                            Menipis
                                        </span>
                                    @else
                                        <span
                                            class="px-3 py-1 text-xs rounded-full bg-green-50 text-green-700 border border-green-200">
                                            {{ $item->stok }}
                                        </span>
                                    @endif

                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-2">

                                        @can('product.edit')
                                            <a href="{{ route('product.edit', $item->id) }}"
                                                class="px-3 py-1.5 text-xs rounded-lg bg-indigo-100 hover:bg-indigo-200 text-indigo-700 transition">
                                                Edit
                                            </a>
                                        @endcan

                                        @can('product.delete')
                                            <form action="{{ route('product.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button onclick="return confirm('Yakin ingin menghapus produk ini?')"
                                                    class="px-3 py-1.5 text-xs rounded-lg bg-red-100 hover:bg-red-200 text-red-700 transition">
                                                    Delete
                                                </button>
                                            </form>
                                        @endcan

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-12 text-gray-500">
                                    <div class="flex flex-col items-center gap-2">
                                        <span class="text-3xl">📦</span>
                                        Belum ada data produk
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

            let table = $('#productTable').DataTable({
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
