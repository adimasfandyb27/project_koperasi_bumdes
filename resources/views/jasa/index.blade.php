<x-app-layout>

    <x-slot name="header">

        <div
            class="mt-16 relative overflow-hidden rounded-3xl bg-gradient-to-r from-teal-600 via-cyan-600 to-sky-600 p-8 shadow-xl">

            {{-- Background Decoration --}}
            <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -mr-20 -mt-20">
            </div>

            <div class="absolute bottom-0 left-0 w-52 h-52 bg-white/5 rounded-full -ml-16 -mb-16">
            </div>

            <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                <div>

                    <div
                        class="inline-flex items-center px-3 py-1 rounded-full bg-white/20 text-white text-xs font-medium mb-3">

                        SERVICE MANAGEMENT

                    </div>

                    <h2 class="text-3xl font-bold text-white">
                        Data Jasa
                    </h2>

                    <p class="text-cyan-100 mt-2">
                        Kelola seluruh layanan jasa koperasi secara terpusat
                    </p>

                </div>

                @can('jasa.create')
                    <a href="{{ route('jasa.create') }}"
                        class="inline-flex items-center gap-2
                           bg-white text-teal-700
                           px-6 py-3 rounded-2xl
                           font-medium shadow-lg
                           hover:scale-105 transition-all duration-200">

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />

                        </svg>

                        Tambah Jasa

                    </a>
                @endcan

            </div>

        </div>

    </x-slot>

    <div class="p-6 space-y-6">

        {{-- ALERT --}}
        @if (session('success'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- KPI --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm hover:shadow-xl transition">

                <div class="flex justify-between items-start">

                    <div>
                        <p class="text-sm text-slate-500">
                            Total Jasa
                        </p>

                        <h3 class="text-4xl font-bold text-slate-900 mt-2">
                            {{ $jasa->count() }}
                        </h3>
                    </div>

                    <div class="w-14 h-14 rounded-2xl bg-teal-100 flex items-center justify-center text-2xl">
                        🛠️
                    </div>

                </div>

            </div>

            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm hover:shadow-xl transition">

                <div class="flex justify-between items-start">

                    <div>
                        <p class="text-sm text-slate-500">
                            Unit Usaha Aktif
                        </p>

                        <h3 class="text-4xl font-bold text-teal-600 mt-2">
                            {{ $jasa->pluck('unit_usaha_id')->unique()->count() }}
                        </h3>
                    </div>

                    <div class="w-14 h-14 rounded-2xl bg-cyan-100 flex items-center justify-center text-2xl">
                        🏢
                    </div>

                </div>

            </div>

        </div>

        {{-- TABLE --}}
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">

            {{-- HEADER --}}
            <div
                class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 p-6 border-b border-slate-200">

                <div>
                    <h3 class="font-semibold text-slate-900 text-lg">
                        Daftar Jasa
                    </h3>

                    <p class="text-sm text-slate-500">
                        Seluruh layanan jasa yang tersedia
                    </p>
                </div>

                <div class="relative">

                    <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-4 top-3.5 w-4 h-4 text-slate-400"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" />
                    </svg>

                    <input type="text" id="customSearch" placeholder="Cari jasa..."
                        class="pl-11 pr-4 py-3 w-full lg:w-80
                               rounded-2xl border border-slate-300
                               focus:ring-4 focus:ring-teal-100
                               focus:border-teal-500">

                </div>

            </div>

            {{-- TABLE WRAPPER --}}
            <div class="overflow-x-auto">

                <table id="jasaTable" class="w-full text-sm">

                    <thead class="bg-slate-50 sticky top-0 z-10 text-slate-600 uppercase text-xs tracking-wider">

                        <tr>

                            <th class="px-6 py-4 text-left">
                                No
                            </th>

                            <th class="px-6 py-4 text-left">
                                Unit Usaha
                            </th>

                            <th class="px-6 py-4 text-left">
                                Nama Jasa
                            </th>

                            <th class="px-6 py-4 text-right">
                                Harga
                            </th>

                            <th class="px-6 py-4 text-left">
                                Deskripsi
                            </th>

                            <th class="px-6 py-4 text-center">
                                Dibuat
                            </th>

                            <th class="px-6 py-4 text-center">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($jasa as $item)
                            <tr class="hover:bg-slate-50 transition">

                                <td class="px-6 py-4 text-slate-500">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-xl bg-cyan-50 text-cyan-700 text-xs font-medium">
                                        {{ $item->unitUsaha->nama_usaha ?? '-' }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 font-semibold text-slate-900">
                                    {{ $item->nama_jasa }}
                                </td>

                                <td class="px-6 py-4 text-right font-bold text-teal-600">
                                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ Str::limit($item->deskripsi, 60) }}
                                </td>

                                <td class="px-6 py-4 text-center text-slate-500">
                                    {{ $item->created_at->format('d M Y') }}
                                </td>

                                <td class="px-6 py-4">

                                    <div class="flex justify-center gap-2">

                                        @can('jasa.edit')
                                            <a href="{{ route('jasa.edit', $item->id) }}"
                                                class="px-4 py-2 rounded-xl bg-teal-100 hover:bg-teal-200 text-teal-700 font-medium transition">
                                                Edit
                                            </a>
                                        @endcan

                                        @can('jasa.delete')
                                            <form action="{{ route('jasa.destroy', $item->id) }}" method="POST">

                                                @csrf
                                                @method('DELETE')

                                                <button onclick="return confirm('Yakin ingin menghapus jasa ini?')"
                                                    class="px-4 py-2 rounded-xl bg-red-100 hover:bg-red-200 text-red-700 font-medium transition">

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

                                    <div class="flex flex-col items-center justify-center text-slate-400">

                                        <div class="text-6xl mb-4">
                                            🛠️
                                        </div>

                                        <h3 class="font-semibold text-lg">
                                            Belum Ada Data Jasa
                                        </h3>

                                        <p class="text-sm mt-1">
                                            Tambahkan layanan jasa pertama Anda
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

    {{-- DATATABLE --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {

            let table = $('#jasaTable').DataTable({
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
