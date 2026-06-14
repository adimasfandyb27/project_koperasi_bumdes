<x-app-layout>

    <x-slot name="header">
        <div class="mt-16 flex justify-between items-center">

            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Data Production
                </h2>

                <p class="text-sm text-gray-500">
                    Kelola data produksi Koperasi BUMDes
                </p>
            </div>
            
            <a href="{{ route('production.create') }}"
                class="bg-blue-700 hover:bg-blue-800 text-white px-5 py-3 rounded-xl shadow-md">
                + Tambah Production
            </a>

        </div>
    </x-slot>

    <div class="p-6">

        <!-- Statistik -->
        <div class="grid md:grid-cols-3 gap-6 mb-6">

            <div class="bg-white rounded-2xl shadow p-6">
                <p class="text-gray-500 text-sm">Total Production</p>

                <h3 class="text-3xl font-bold text-blue-700 mt-2">
                    {{ $produk->count() }}
                </h3>
            </div>

            <div class="bg-white rounded-2xl shadow p-6">
                <p class="text-gray-500 text-sm">Total Quantity</p>

                <h3 class="text-3xl font-bold text-green-600 mt-2">
                    {{ $produk->sum('jumlah') }}
                </h3>
            </div>

            <div class="bg-white rounded-2xl shadow p-6">
                <p class="text-gray-500 text-sm">Unit Usaha Terlibat</p>

                <h3 class="text-3xl font-bold text-purple-600 mt-2">
                    {{ $produk->pluck('unit_usaha_id')->unique()->count() }}
                </h3>
            </div>

        </div>

        <!-- Search -->
        <div class="bg-white rounded-2xl shadow p-4 mb-6">

            <form method="GET">
                <div class="flex gap-3">

                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari produk / unit usaha..."
                        class="flex-1 border border-gray-300 rounded-xl px-4 py-3">

                    <button type="submit" class="bg-blue-700 text-white px-6 rounded-xl">
                        Cari
                    </button>

                </div>
            </form>

        </div>

        <!-- Table -->
        <div class="bg-white rounded-2xl shadow overflow-hidden">

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-gray-100">

                        <tr>
                            <th class="px-6 py-4 text-left">No</th>
                            <th class="px-6 py-4 text-left">Tanggal</th>
                            <th class="px-6 py-4 text-left">Unit Usaha</th>
                            <th class="px-6 py-4 text-left">Produk</th>
                            <th class="px-6 py-4 text-center">Jumlah</th>
                            <th class="px-6 py-4 text-center">Satuan</th>
                            <th class="px-6 py-4 text-left">Keterangan</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($produk as $item)
                            <tr class="border-t hover:bg-gray-50">

                                <td class="px-6 py-4">
                                    {{ $loop->iteration }}
                                </td>

                                <!-- Tanggal -->
                                <td class="px-6 py-4">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                                </td>

                                <!-- Unit Usaha -->
                                <td class="px-6 py-4">
                                    {{ $item->unitUsaha->nama_usaha ?? '-' }}
                                </td>

                                <!-- Produk -->
                                <td class="px-6 py-4">
                                    {{ $item->product->nama_produk ?? '-' }}
                                </td>

                                <!-- Jumlah -->
                                <td class="px-6 py-4 text-center font-semibold">
                                    {{ $item->jumlah }}
                                </td>

                                <!-- Satuan -->
                                <td class="px-6 py-4 text-center">
                                    {{ $item->satuan }}
                                </td>

                                <!-- Keterangan -->
                                <td class="px-6 py-4">
                                    {{ $item->keterangan ?? '-' }}
                                </td>

                                <!-- Aksi -->
                                <td class="px-6 py-4">

                                    <div class="flex justify-center gap-2">

                                        <a href="{{ route('production.edit', $item->id) }}"
                                            class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg">
                                            Edit
                                        </a>

                                        <form action="{{ route('production.destroy', $item->id) }}" method="POST">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                onclick="return confirm('Yakin ingin menghapus data produksi ini?')"
                                                class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-10 text-gray-500">
                                    Belum ada data produksi
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>
