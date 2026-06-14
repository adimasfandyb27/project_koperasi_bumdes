<x-app-layout>

    <x-slot name="header">

        <div
            class="mt-16 relative overflow-hidden rounded-3xl bg-gradient-to-r from-emerald-600 via-green-600 to-teal-600 p-8 shadow-xl">

            <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -mr-20 -mt-20"></div>

            <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                <div>

                    <div
                        class="inline-flex items-center px-3 py-1 rounded-full bg-white/20 text-white text-xs font-medium mb-3">

                        UNIT USAHA MANAGEMENT

                    </div>

                    <h2 class="text-3xl font-bold text-white">
                        Data Unit Usaha
                    </h2>

                    <p class="text-emerald-100 mt-2">
                        Kelola seluruh unit usaha koperasi secara terpusat
                    </p>

                </div>

                @can('unit-usaha.create')
                    <a href="{{ route('unit_usaha.create') }}"
                        class="inline-flex items-center gap-2 bg-white text-emerald-700 px-6 py-3 rounded-2xl font-medium shadow-lg hover:scale-105 transition">

                        + Tambah Usaha

                    </a>
                @endcan

            </div>

        </div>

    </x-slot>

    <div class="p-6 space-y-6">

        {{-- ALERT --}}
        @if (session('success'))
            <div class="p-4 rounded-xl bg-green-50 border border-green-200 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- STAT CARDS --}}
        <div class="grid lg:grid-cols-3 gap-6">

            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm hover:shadow-xl transition">

                <div class="flex justify-between">

                    <div>

                        <p class="text-sm text-slate-500">
                            Total Unit Usaha
                        </p>

                        <h3 class="text-4xl font-bold text-slate-900 mt-2">
                            {{ $usaha->count() }}
                        </h3>

                    </div>

                    <div class="w-14 h-14 rounded-2xl bg-emerald-100 flex items-center justify-center text-2xl">

                        🏢

                    </div>

                </div>

            </div>

            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm hover:shadow-xl transition">

                <div class="flex justify-between">

                    <div>

                        <p class="text-sm text-slate-500">
                            Usaha Aktif
                        </p>

                        <h3 class="text-4xl font-bold text-green-600 mt-2">
                            {{ $usaha->where('status', '1')->count() }}
                        </h3>

                    </div>

                    <div class="w-14 h-14 rounded-2xl bg-green-100 flex items-center justify-center text-2xl">

                        ✅

                    </div>

                </div>

            </div>

            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm hover:shadow-xl transition">

                <div class="flex justify-between">

                    <div>

                        <p class="text-sm text-slate-500">
                            Usaha Tidak Aktif
                        </p>

                        <h3 class="text-4xl font-bold text-red-500 mt-2">
                            {{ $usaha->where('status', '0')->count() }}
                        </h3>

                    </div>

                    <div class="w-14 h-14 rounded-2xl bg-red-100 flex items-center justify-center text-2xl">

                        ⛔

                    </div>

                </div>

            </div>

        </div>

        {{-- TABLE WRAPPER --}}
        <div class="bg-white/90 backdrop-blur-xl border border-slate-200 rounded-3xl shadow-xl overflow-hidden">

            {{-- HEADER BAR --}}
            <div
                class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 p-6 border-b border-slate-200">

                <div>

                    <h3 class="text-xl font-semibold text-slate-900">
                        Daftar Unit Usaha
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Monitoring seluruh unit usaha koperasi
                    </p>

                </div>

                <div class="relative">

                    <svg class="absolute left-4 top-3.5 w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0a7 7 0 0114 0z" />

                    </svg>

                    <input type="text" id="customSearch" placeholder="Cari usaha..."
                        class="pl-11 pr-4 py-3 rounded-2xl border border-slate-300 focus:ring-4 focus:ring-emerald-100 focus:border-emerald-500 w-full md:w-80">

                </div>

            </div>

            {{-- TABLE --}}
            <div class="overflow-x-auto">

                <table id="usahaTable" class="w-full text-sm">

                    <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4 text-left bg-gray-50">No</th>
                            <th class="px-6 py-4 text-left bg-gray-50">Kode Usaha</th>
                            <th class="px-6 py-4 text-left bg-gray-50">Nama Usaha</th>
                            <th class="px-6 py-4 text-left bg-gray-50">Jenis Usaha</th>
                            <th class="px-6 py-4 text-left bg-gray-50">Deskripsi</th>
                            <th class="px-6 py-4 text-left bg-gray-50">Status</th>
                            <th class="px-6 py-4  bg-gray-50">
                                <div class="flex items-center justify-center ">
                                    Aksi
                                </div>
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($usaha as $item)
                            <tr class="hover:bg-emerald-50/40 transition-all duration-200">

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4 font-medium text-gray-900">
                                    {{ $item->kode }}
                                </td>

                                <td class="px-6 py-4 text-gray-800">
                                    {{ $item->nama_usaha }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $item->jenis_usaha }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $item->deskripsi ?? '-' }}
                                </td>

                                <td class="px-6 py-4">

                                    @if ($item->status)
                                        <span
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-green-100 text-green-700 text-xs font-medium">

                                            ● Aktif

                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-red-100 text-red-700 text-xs font-medium">

                                            ● Nonaktif

                                        </span>
                                    @endif

                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-2">

                                        @can('unit-usaha.edit')
                                            <a href="{{ route('unit_usaha.edit', $item->id) }}"
                                                class="px-4 py-2 rounded-xl bg-amber-100 text-amber-700 hover:bg-amber-200 text-xs font-medium transition">
                                                Edit
                                            </a>
                                        @endcan

                                        @can('unit-usaha.delete')
                                            <form action="{{ route('unit_usaha.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button onclick="return confirm('Yakin hapus data?')"
                                                    class="px-4 py-2 rounded-xl bg-red-100 text-red-700 hover:bg-red-200 text-xs font-medium transition">
                                                    Delete
                                                </button>
                                            </form>
                                        @endcan

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-20">

                                    <div class="flex flex-col items-center">

                                        <div
                                            class="w-24 h-24 rounded-full bg-slate-100 flex items-center justify-center text-4xl">

                                            🏢

                                        </div>

                                        <h3 class="mt-4 text-lg font-semibold text-slate-800">
                                            Belum Ada Data Usaha
                                        </h3>

                                        <p class="text-slate-500 mt-1">
                                            Silahkan tambahkan unit usaha pertama.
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

            let table = $('#usahaTable').DataTable({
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

    <style>
        .dataTables_info {
            padding: 15px !important;
            color: #64748b !important;
        }

        .dataTables_paginate {
            padding: 15px !important;
        }

        .paginate_button {
            border-radius: 12px !important;
        }

        .current {
            background: #059669 !important;
            border: none !important;
            color: white !important;
        }
    </style>

</x-app-layout>
