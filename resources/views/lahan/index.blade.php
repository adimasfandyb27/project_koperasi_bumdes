<x-app-layout>

    <x-slot name="header">

        <div
            class="mt-16 relative overflow-hidden rounded-3xl bg-gradient-to-r from-lime-700 via-green-700 to-emerald-700 p-8 shadow-xl">

            <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -mr-20 -mt-20">
            </div>

            <div class="absolute bottom-0 left-0 w-56 h-56 bg-black/5 rounded-full -ml-20 -mb-20">
            </div>

            <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                <div>

                    <div
                        class="inline-flex items-center px-3 py-1 rounded-full bg-white/20 text-white text-xs font-medium mb-3">

                        LAND MANAGEMENT

                    </div>

                    <h2 class="text-3xl font-bold text-white">
                        Data Lahan Koperasi
                    </h2>

                    <p class="text-green-100 mt-2">
                        Kelola aset lahan dan area usaha koperasi secara terpusat
                    </p>

                </div>

                @can('lahan.create')
                    <a href="{{ route('lahan.create') }}"
                        class="inline-flex items-center gap-2 bg-white text-green-700 px-6 py-3 rounded-2xl font-medium shadow-lg hover:scale-105 transition">

                        + Tambah Lahan

                    </a>
                @endcan

            </div>

        </div>

    </x-slot>

    <div class="p-6 space-y-6">

        {{-- STAT CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

            <div
                class="bg-white/70 backdrop-blur-xl border border-white/30 rounded-3xl p-6 shadow-sm hover:shadow-xl transition-all duration-300">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm text-slate-500">
                            Total Lahan
                        </p>

                        <h3 class="text-3xl font-bold text-slate-900 mt-2">
                            {{ $land->count() }}
                        </h3>
                    </div>

                    <div
                        class="w-14 h-14 rounded-2xl bg-gradient-to-r from-green-500 to-emerald-600 flex items-center justify-center text-white text-xl">

                        🌾

                    </div>

                </div>

            </div>

            <div
                class="bg-white/80 backdrop-blur-xl border border-white/30 rounded-3xl p-6 shadow-sm hover:shadow-lg transition">

                <p class="text-sm text-slate-500">
                    Milik Sendiri
                </p>

                <h3 class="text-3xl font-bold text-emerald-600 mt-2">
                    {{ $land->where('status', 'Milik Sendiri')->count() }}
                </h3>

            </div>

            <div
                class="bg-white/80 backdrop-blur-xl border border-white/30 rounded-3xl p-6 shadow-sm hover:shadow-lg transition">

                <p class="text-sm text-slate-500">
                    Sewa
                </p>

                <h3 class="text-3xl font-bold text-amber-500 mt-2">
                    {{ $land->where('status', 'Sewa')->count() }}
                </h3>

            </div>

            <div
                class="bg-white/80 backdrop-blur-xl border border-white/30 rounded-3xl p-6 shadow-sm hover:shadow-lg transition">

                <p class="text-sm text-slate-500">
                    Nilai Lahan
                </p>

                <h3 class="text-lg font-bold text-green-700 mt-2">
                    Rp {{ number_format($land->sum('nilai_perolehan'), 0, ',', '.') }}
                </h3>

            </div>

        </div>

        {{-- TABLE --}}
        <div class="bg-white/70 backdrop-blur-xl border border-white/30 rounded-3xl shadow-xl overflow-hidden">

            {{-- HEADER BAR --}}
            <div
                class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 p-6 border-b border-slate-200">

                <div>
                    <h3 class="text-xl font-bold text-slate-900">
                        Master Data Lahan
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Monitoring seluruh aset lahan koperasi
                    </p>
                </div>

                <div class="relative">
                    <svg class="w-5 h-5 absolute left-3 top-3 text-slate-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z" />
                    </svg>

                    <input type="text" id="customSearch" placeholder="Cari lahan..."
                        class="w-full lg:w-80 pl-10 pr-4 py-3 rounded-2xl border border-slate-300 focus:border-green-500 focus:ring-4 focus:ring-green-100">
                </div>

            </div>

            {{-- TABLE WRAPPER --}}
            <div class="overflow-x-auto max-h-[650px] overflow-y-auto">

                <table id="landTable" class="w-full text-sm">

                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider sticky top-0 z-10">
                        <tr>
                            <th class="px-6 py-4 bg-gray-50 text-left">No</th>
                            <th class="px-6 py-4 bg-gray-50 text-left">Nama</th>
                            <th class="px-6 py-4 bg-gray-50 text-left">Unit Usaha</th>
                            <th class="px-6 py-4 bg-gray-50 text-center">Luas</th>
                            <th class="px-6 py-4 bg-gray-50 text-left">Lokasi</th>
                            <th class="px-6 py-4 bg-gray-50 text-center">Status</th>
                            <th class="px-6 py-4  bg-gray-50">
                                <div class="flex items-center justify-center ">
                                    Aksi
                                </div>
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($land as $item)
                            <tr class="hover:bg-gray-50 transition">

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4">

                                    <div>
                                        <p class="font-semibold text-slate-900">
                                            {{ $item->nama_lahan }}
                                        </p>

                                        <p class="text-xs text-slate-500">
                                            {{ $item->kode_lahan ?? 'LAND-' . $item->id }}
                                        </p>
                                    </div>

                                </td>

                                <td class="px-6 py-4 text-gray-700">
                                    {{ $item->unitUsaha->nama_usaha ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-center text-gray-600">
                                    {{ number_format($item->luas, 2) }} {{ $item->satuan_luas }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $item->lokasi }}
                                </td>

                                <td class="px-6 py-4 text-center">

                                    @if ($item->status == 'Milik Sendiri')
                                        <span
                                            class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-medium">

                                            ● Milik Sendiri

                                        </span>
                                    @elseif($item->status == 'Sewa')
                                        <span
                                            class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-xs font-medium">

                                            ● Sewa

                                        </span>
                                    @endif

                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-center items-center gap-2">

                                        @can('lahan.show')
                                            <a href="{{ route('lahan.show', $item->id) }}"
                                                class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium transition">
                                                Detail
                                            </a>
                                        @endcan

                                        @can('lahan.edit')
                                            <a href="{{ route('lahan.edit', $item->id) }}"
                                                class="px-3 py-2 rounded-xl bg-green-100 hover:bg-green-200 text-green-700 text-xs font-medium transition">
                                                Edit
                                            </a>
                                        @endcan

                                        @can('lahan.delete')
                                            <form action="{{ route('lahan.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button onclick="return confirm('Yakin ingin menghapus lahan ini?')"
                                                    class="px-3 py-2 rounded-xl bg-red-100 hover:bg-red-200 text-red-700 text-xs font-medium transition">

                                                    Hapus

                                                </button>
                                            </form>
                                        @endcan

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-16">

                                    <div class="flex flex-col items-center justify-center">

                                        <div
                                            class="w-20 h-20 rounded-full bg-green-100 flex items-center justify-center text-4xl mb-4">

                                            🌾

                                        </div>

                                        <h3 class="text-lg font-semibold text-slate-800">
                                            Belum Ada Data Lahan
                                        </h3>

                                        <p class="text-slate-500 mt-1">
                                            Tambahkan data lahan pertama untuk mulai pengelolaan aset.
                                        </p>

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

            let table = $('#landTable').DataTable({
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
