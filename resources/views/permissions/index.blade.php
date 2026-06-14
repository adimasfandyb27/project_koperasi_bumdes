<x-app-layout>

    <x-slot name="header">
        <div class="pt-6 flex justify-between items-center">

            <div class="mt-16">
                <h2 class="text-2xl font-bold text-gray-800">
                    Permission Management
                </h2>

                <p class="text-sm text-gray-500">
                    Kelola hak akses sistem (permissions)
                </p>
            </div>

            <a href="{{ route('permissions.create') }}"
                class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl shadow transition">

                + Tambah Permission

            </a>

        </div>
    </x-slot>

    <div class="p-6 bg-gray-50 min-h-screen">

        {{-- STATISTIK --}}
        <div class="grid md:grid-cols-3 gap-6 mb-6">

            <div class="bg-white rounded-2xl shadow p-6">
                <p class="text-sm text-gray-500">Total Permission</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2">
                    {{ $totalPermissions }}
                </h3>
            </div>

            <div class="bg-white rounded-2xl shadow p-6">
                <p class="text-sm text-gray-500">Permission Terbaru</p>
                <h3 class="text-xl font-bold text-blue-600 mt-2">
                    {{ $permissions->sortByDesc('id')->first()?->name ?? '-' }}
                </h3>
            </div>

            <div class="bg-white rounded-2xl shadow p-6">
                <p class="text-sm text-gray-500">Total Role Terhubung</p>
                <h3 class="text-3xl font-bold text-emerald-600 mt-2">
                    {{ $permissions->sum(fn($p) => $p->roles_count ?? 0) }}
                </h3>
            </div>

        </div>

        {{-- INFO --}}
        <div class="bg-white rounded-2xl shadow p-4 mb-6">
            <div class="text-sm text-gray-500">
                Gunakan search & pagination di tabel untuk mempermudah pencarian data
            </div>
        </div>

        {{-- TABLE --}}
        <div class="bg-white rounded-2xl shadow overflow-hidden">

            <div class="px-6 py-4 border-b flex justify-between items-center">

                <h3 class="font-semibold text-gray-700">
                    Daftar Permission Sistem
                </h3>

                <span class="text-xs text-gray-500">
                    DataTables Active
                </span>

            </div>

            <div class="overflow-x-auto">

                <table id="permissionTable" class="w-full">

                    <thead class="bg-gray-100 text-gray-700">

                        <tr>

                            <th class="px-6 py-4 text-left">Permission</th>
                            <th class="px-6 py-4 text-left">Guard</th>
                            <th class="px-6 py-4 text-left">Digunakan Role</th>
                            <th class="px-6 py-4 text-left">Dibuat</th>
                            <th class="px-6 py-4 text-center">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($permissions as $permission)
                            <tr class="border-t hover:bg-gray-50/60 transition">

                                {{-- PERMISSION --}}
                                <td class="px-6 py-4">

                                    <div class="flex items-center gap-3">

                                        <div
                                            class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold">
                                            {{ strtoupper(substr($permission->name, 0, 1)) }}
                                        </div>

                                        <div>
                                            <p class="font-medium text-gray-800">
                                                {{ $permission->name }}
                                            </p>

                                            <p class="text-xs text-gray-400">
                                                #{{ $permission->id }}
                                            </p>
                                        </div>

                                    </div>

                                </td>

                                {{-- GUARD --}}
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $permission->guard_name }}
                                </td>

                                {{-- ROLE COUNT --}}
                                <td class="px-6 py-4">

                                    <span
                                        class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold">
                                        {{ $permission->roles_count ?? 0 }} Role
                                    </span>

                                </td>

                                {{-- CREATED --}}
                                <td class="px-6 py-4 text-gray-500 text-sm">
                                    {{ $permission->created_at->format('d M Y') }}
                                </td>

                                {{-- ACTION --}}
                                <td class="px-6 py-4">

                                    <div class="flex justify-center gap-2">

                                        <a href="{{ route('permissions.edit', $permission->id) }}"
                                            class="px-3 py-2 rounded-lg bg-amber-100 text-amber-700 hover:bg-amber-200 transition text-sm">

                                            Edit

                                        </a>

                                        <form action="{{ route('permissions.destroy', $permission->id) }}"
                                            method="POST">

                                            @csrf
                                            @method('DELETE')

                                            <button onclick="return confirm('Yakin menghapus permission ini?')"
                                                class="px-3 py-2 rounded-lg bg-red-100 text-red-700 hover:bg-red-200 transition text-sm">

                                                Hapus

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center py-10 text-gray-500">
                                    Belum ada data permission
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- jQuery + DataTables --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {

            $('#permissionTable').DataTable({
                pageLength: 10,
                paging: true,
                ordering: true,
                searching: true,
                lengthChange: true,
                responsive: true,

                dom: '<"flex flex-col md:flex-row md:justify-between md:items-center gap-3 mb-4"lf>rt<"flex items-center justify-between mt-4"ip>',

                columnDefs: [{
                    orderable: false,
                    targets: -1
                }],

                language: {
                    search: "",
                    searchPlaceholder: "Cari data...",
                    lengthMenu: "Tampilkan _MENU_ data",
                    paginate: {
                        previous: "‹",
                        next: "›"
                    }
                }
            });

        });
    </script>

</x-app-layout>
