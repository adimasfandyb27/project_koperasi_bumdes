<x-app-layout>

    <x-slot name="header">

        <div
            class="mt-16 relative overflow-hidden rounded-3xl bg-gradient-to-r from-amber-600 via-orange-500 to-yellow-500 p-8 shadow-xl">

            <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -mr-20 -mt-20">
            </div>

            <div class="absolute bottom-0 left-0 w-56 h-56 bg-white/5 rounded-full -ml-16 -mb-16">
            </div>

            <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                <div>

                    <div
                        class="inline-flex items-center px-3 py-1 rounded-full bg-white/20 text-white text-xs font-medium mb-3">

                        ASSET MANAGEMENT

                    </div>

                    <h2 class="text-3xl font-bold text-white">
                        Data Aset Koperasi
                    </h2>

                    <p class="text-amber-100 mt-2">
                        Kelola seluruh inventaris dan aset koperasi secara terpusat
                    </p>

                </div>

                <a href="{{ route('aset.create') }}"
                    class="inline-flex items-center gap-2 bg-white text-amber-700 px-6 py-3 rounded-2xl font-medium shadow-lg hover:scale-105 transition">

                    + Tambah Aset

                </a>

            </div>

        </div>

    </x-slot>

    <div class="p-6 space-y-6">

        {{-- STAT CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

            <div
                class="bg-gradient-to-br from-white to-amber-50 border border-amber-100 rounded-3xl p-6 shadow-sm hover:shadow-xl transition">

                <p class="text-sm text-slate-500">
                    Total Aset
                </p>

                <h3 class="text-3xl font-bold text-slate-900 mt-2">
                    {{ $aset->count() }}
                </h3>

            </div>

            <div
                class="bg-gradient-to-br from-white to-green-50 border border-green-100 rounded-3xl p-6 shadow-sm hover:shadow-xl transition">

                <p class="text-sm text-slate-500">
                    Kondisi Baik
                </p>

                <h3 class="text-3xl font-bold text-green-600 mt-2">
                    {{ $aset->where('kondisi', 'Baik')->count() }}
                </h3>

            </div>

            <div
                class="bg-gradient-to-br from-white to-red-50 border border-red-100 rounded-3xl p-6 shadow-sm hover:shadow-xl transition">

                <p class="text-sm text-slate-500">
                    Rusak Berat
                </p>

                <h3 class="text-3xl font-bold text-red-600 mt-2">
                    {{ $aset->where('kondisi', 'Rusak Berat')->count() }}
                </h3>

            </div>

            <div
                class="bg-gradient-to-br from-white to-orange-50 border border-orange-100 rounded-3xl p-6 shadow-sm hover:shadow-xl transition">

                <p class="text-sm text-slate-500">
                    Nilai Aset
                </p>

                <h3 class="text-xl font-bold text-orange-600 mt-2">
                    Rp {{ number_format($aset->sum('nilai_perolehan'), 0, ',', '.') }}
                </h3>

            </div>

        </div>

        {{-- TABLE --}}
        <div class="bg-white border border-slate-200 rounded-3xl shadow-xl overflow-hidden">

            {{-- HEADER BAR --}}
            <div
                class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 p-6 border-b border-slate-200 bg-slate-50/70">

                <div>
                    <h3 class="text-lg font-semibold text-gray-900">List Aset</h3>
                    <p class="text-sm text-gray-500">Data aset koperasi</p>
                </div>

                <div class="relative">

                    <span class="absolute left-4 top-3.5 text-slate-400">
                        🔍
                    </span>

                    <input type="text" id="customSearch" placeholder="Cari aset..."
                        class="pl-11 pr-4 py-3 border border-slate-300 rounded-2xl focus:ring-4 focus:ring-amber-100 focus:border-amber-500 text-sm w-full md:w-80">

                </div>

            </div>

            {{-- TABLE WRAPPER --}}
            <div class="overflow-x-auto max-h-[650px] overflow-y-auto">

                <table id="asetTable" class="w-full text-sm">

                    <thead class="bg-slate-100 text-slate-600 text-xs uppercase tracking-wider sticky top-0 z-10">
                        <tr>
                            <th class="px-6 py-4 bg-gray-50 text-left">No</th>
                            <th class="px-6 py-4 bg-gray-50 text-left">Gambar</th>
                            <th class="px-6 py-4 bg-gray-50 text-left">Kode</th>
                            <th class="px-6 py-4 bg-gray-50 text-left">Nama</th>
                            <th class="px-6 py-4 bg-gray-50 text-left">Kategori</th>
                            <th class="px-6 py-4 bg-gray-50 text-right">Nilai</th>
                            <th class="px-6 py-4 bg-gray-50 text-center">Kondisi</th>
                            <th class="px-6 py-4 bg-gray-50 text-left">Lokasi</th>
                            <th class="px-6 py-4  bg-gray-50">
                                <div class="flex items-center justify-center ">
                                    Aksi
                                </div>
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($aset as $item)
                            <tr class="hover:bg-amber-50/40 transition-all duration-200">

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $loop->iteration }}
                                </td>

                                {{-- IMAGE --}}
                                <td class="px-6 py-4">
                                    @if ($item->gambar)
                                        <img src="{{ asset('storage/' . $item->gambar) }}"
                                            class="w-12 h-12 rounded-lg object-cover border">
                                    @else
                                        <div
                                            class="w-12 h-12 bg-gray-100 rounded-lg border flex items-center justify-center text-xs text-gray-500">
                                            No Image
                                        </div>
                                    @endif
                                </td>

                                {{-- KODE --}}
                                <td class="px-6 py-4 font-semibold text-amber-600">
                                    {{ $item->kode_aset }}
                                </td>

                                {{-- NAMA --}}
                                <td class="px-6 py-4 text-gray-900">
                                    {{ $item->nama_aset }}
                                </td>

                                {{-- KATEGORI --}}
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $item->kategori }}
                                </td>

                                {{-- NILAI --}}
                                <td class="px-6 py-4 text-right text-gray-700">
                                    Rp {{ number_format($item->nilai_perolehan, 0, ',', '.') }}
                                </td>

                                {{-- KONDISI --}}
                                <td class="px-6 py-4 text-center">

                                    @if ($item->kondisi == 'Baik')
                                        <span
                                            class="px-3 py-1 text-xs rounded-full bg-green-50 text-green-700 border border-green-200">
                                            Baik
                                        </span>
                                    @elseif($item->kondisi == 'Rusak Ringan')
                                        <span
                                            class="px-3 py-1 text-xs rounded-full bg-yellow-50 text-yellow-700 border border-yellow-200">
                                            Ringan
                                        </span>
                                    @elseif($item->kondisi == 'Rusak Sedang')
                                        <span
                                            class="px-3 py-1 text-xs rounded-full bg-orange-50 text-orange-700 border border-orange-200">
                                            Sedang
                                        </span>
                                    @else
                                        <span
                                            class="px-3 py-1 text-xs rounded-full bg-red-50 text-red-700 border border-red-200">
                                            Berat
                                        </span>
                                    @endif

                                </td>

                                {{-- LOKASI --}}
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $item->lokasi ?? '-' }}
                                </td>

                                {{-- AKSI --}}
                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-2">

                                        <a href="{{ route('aset.show', $item->id) }}"
                                            class="px-3 py-1.5 text-xs rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                            Detail
                                        </a>

                                        <a href="{{ route('aset.edit', $item->id) }}"
                                            class="px-3 py-1.5 text-xs rounded-lg bg-indigo-100 hover:bg-amber-200 text-amber-700 transition">
                                            Edit
                                        </a>

                                        <form action="{{ route('aset.destroy', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button onclick="return confirm('Yakin ingin menghapus aset ini?')"
                                                class="px-3 py-1.5 text-xs rounded-lg bg-red-100 hover:bg-red-200 text-red-700 transition">
                                                Delete
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-12 text-gray-500">
                                    <div class="flex flex-col items-center gap-2">
                                        <span class="text-3xl">🏢</span>
                                        Belum ada data aset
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

            let table = $('#asetTable').DataTable({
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
