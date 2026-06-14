<x-app-layout>

    <x-slot name="header">
        <div
            class="mt-16 relative overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-600 via-indigo-700 to-blue-700 p-8 shadow-xl">

            <div class="absolute top-0 right-0 opacity-10">
                <svg width="300" height="300" fill="none">
                    <circle cx="150" cy="150" r="150" fill="white" />
                </svg>
            </div>

            <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

                <div>
                    <h2 class="text-3xl font-bold text-white">
                        Data Anggota
                    </h2>

                    <p class="text-indigo-100 mt-2">
                        Kelola seluruh data anggota koperasi secara terpusat
                    </p>
                </div>

                @can('anggota.create')
                    <a href="{{ route('data_anggota.create') }}"
                        class="inline-flex items-center gap-2 bg-white text-indigo-700 font-medium px-5 py-3 rounded-2xl shadow-lg hover:scale-105 transition">

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>

                        Tambah Anggota
                    </a>
                @endcan

            </div>

        </div>
    </x-slot>

    <div class="p-6 space-y-6">

        <!-- STAT CARDS (enterprise clean) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="group bg-white rounded-3xl p-6 border border-slate-200 shadow-sm hover:shadow-xl transition">

                <div class="flex justify-between items-start">

                    <div>
                        <p class="text-sm text-gray-500">
                            Total Anggota
                        </p>

                        <h3 class="text-4xl font-bold text-slate-900 mt-2">
                            {{ $anggota->count() }}
                        </h3>
                    </div>

                    <div class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center">

                        👥
                    </div>

                </div>

            </div>

            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm hover:shadow-xl transition">

                <div class="flex justify-between">

                    <div>
                        <p class="text-sm text-gray-500">
                            Anggota Aktif
                        </p>

                        <h3 class="text-4xl font-bold text-green-600 mt-2">
                            {{ $anggota->where('status', '1')->count() }}
                        </h3>
                    </div>

                    <div class="w-14 h-14 rounded-2xl bg-green-50 flex items-center justify-center">

                        ✅
                    </div>

                </div>

            </div>

            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm hover:shadow-xl transition">

                <div class="flex justify-between">

                    <div>
                        <p class="text-sm text-gray-500">
                            Non Aktif
                        </p>

                        <h3 class="text-4xl font-bold text-red-500 mt-2">
                            {{ $anggota->where('status', '0')->count() }}
                        </h3>
                    </div>

                    <div class="w-14 h-14 rounded-2xl bg-red-50 flex items-center justify-center">

                        ❌
                    </div>

                </div>

            </div>

        </div>

        <!-- TABLE CARD -->
        <div class="bg-white/90 backdrop-blur-xl border border-slate-200 rounded-3xl shadow-xl overflow-hidden">

            <!-- TABLE HEADER BAR -->
            <div
                class="px-6 py-5 border-b border-slate-200 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                <div>
                    <h3 class="font-bold text-xl text-slate-900">
                        Daftar Anggota
                    </h3>

                    <p class="text-sm text-slate-500">
                        Monitoring seluruh anggota koperasi
                    </p>
                </div>

                <div class="relative">
                    <svg class="absolute left-4 top-3.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0a7 7 0 0114 0z" />
                    </svg>

                    <input type="text" id="customSearch" placeholder="Cari anggota..."
                        class="pl-11 pr-4 py-3 rounded-2xl border border-slate-200 w-80 focus:ring-2 focus:ring-indigo-500">
                </div>

            </div>

            <!-- TABLE -->
            <div class="overflow-x-auto">

                <table id="anggotaTable" class="w-full text-sm">

                    <thead class="sticky top-0 z-10 bg-slate-50 text-slate-600 text-xs uppercase">
                        <tr>
                            <th class="px-6 py-4 text-left">No</th>
                            <th class="px-6 py-4 text-left">Foto</th>
                            <th class="px-6 py-4 text-left">Nama</th>
                            <th class="px-6 py-4 text-left">NIK</th>
                            <th class="px-6 py-4 text-left">No HP</th>
                            <th class="px-6 py-4 text-left">Alamat</th>
                            <th class="px-6 py-4 text-left">Status</th>
                            <th class="px-6 py-4">
                                <div class="flex items-center justify-center">
                                    Aksi
                                </div>
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($anggota as $item)
                            <tr class="hover:bg-gray-50 transition">

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="px-6 py-5">

                                    <div class="flex items-center gap-4">

                                        <img src="{{ $item->foto ? asset('uploads/anggota/' . $item->foto) : asset('default.png') }}"
                                            class="w-12 h-12 rounded-2xl object-cover shadow">

                                        <div>

                                            <div class="font-semibold text-slate-900">
                                                {{ $item->nama }}
                                            </div>

                                            <div class="text-xs text-slate-500">
                                                {{ $item->nik }}
                                            </div>

                                        </div>

                                    </div>

                                </td>
                                {{-- <td class="px-6 py-4">
                                    <img src="{{ $item->foto ? asset('uploads/anggota/' . $item->foto) : asset('default.png') }}"
                                        class="w-10 h-10 rounded-full object-cover ring-2 ring-gray-100">
                                </td> --}}

                                <td class="px-6 py-4 font-medium text-gray-900">
                                    {{ $item->nama }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $item->nik }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $item->no_hp }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $item->alamat }}
                                </td>

                                <td class="px-6 py-4">
                                    @if ($item->status == '1')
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

                                        @can('anggota.view')
                                            <a href="{{ route('data_anggota.show', $item->id) }}"
                                                class="px-3 py-1.5 text-xs rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 transition">
                                                Detail
                                            </a>
                                        @endcan

                                        @can('anggota.edit')
                                            <a href="{{ route('data_anggota.edit', $item->id) }}"
                                                class="px-3 py-1.5 text-xs rounded-lg bg-indigo-100 hover:bg-indigo-200 text-indigo-700 transition">
                                                Edit
                                            </a>
                                        @endcan

                                        @can('anggota.delete')
                                            <form action="{{ route('data_anggota.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button onclick="return confirm('Yakin hapus data?')"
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
                                <td colspan="7" class="text-center py-12 text-gray-500">
                                    <div class="flex flex-col items-center gap-2">
                                        <span class="text-3xl">📭</span>
                                        Belum ada data anggota
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- SCRIPTS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {

            let table = $('#anggotaTable').DataTable({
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

            // custom enterprise search
            $('#customSearch').on('keyup', function() {
                table.search(this.value).draw();
            });

        });
    </script>

</x-app-layout>
