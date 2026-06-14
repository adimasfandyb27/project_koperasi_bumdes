<x-app-layout>

    <x-slot name="header">

        <div class="mt-16 flex justify-between items-center">

            <div>

                <h2 class="text-2xl font-bold text-slate-800">
                    User Management
                </h2>

                <p class="text-sm text-slate-500">
                    Kelola pengguna dan hak akses sistem
                </p>

            </div>

            <a href="{{ route('users.create') }}"
                class="inline-flex items-center gap-2
                bg-blue-600 hover:bg-blue-700
                text-white px-5 py-3 rounded-xl
                shadow-sm transition">

                + Tambah User

            </a>

        </div>

    </x-slot>

    <div class="p-6">

        {{-- Statistik --}}
        <div class="grid md:grid-cols-4 gap-6 mb-6">

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">

                <p class="text-sm text-slate-500">
                    Total User
                </p>

                <h3 class="text-3xl font-bold text-slate-800 mt-2">
                    {{ $users->count() }}
                </h3>

            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">

                <p class="text-sm text-slate-500">
                    Super Admin
                </p>

                <h3 class="text-3xl font-bold text-red-600 mt-2">
                    {{ $superAdminCount }}
                </h3>

            </div>

            {{-- <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">

                <p class="text-sm text-slate-500">
                    Manager
                </p>

                <h3 class="text-3xl font-bold text-blue-600 mt-2">
                    {{ $managerCount }}
                </h3>

            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">

                <p class="text-sm text-slate-500">
                    Kasir
                </p>

                <h3 class="text-3xl font-bold text-green-600 mt-2">
                    {{ $kasirCount }}
                </h3>

            </div> --}}

        </div>

        {{-- Search --}}
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-4 mb-6">

            <form method="GET">

                <div class="flex gap-3">

                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama atau email user..."
                        class="flex-1 border border-slate-300 rounded-xl px-4 py-3 focus:ring-blue-500 focus:border-blue-500">

                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 rounded-xl">

                        Cari

                    </button>

                </div>

            </form>

        </div>

        {{-- Table --}}
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

            <table id="userTable" class="w-full">

                <thead class="bg-slate-50">

                    <tr>

                        <th class="px-6 py-4 text-left text-xs uppercase tracking-wider text-slate-500">
                            User
                        </th>

                        <th class="px-6 py-4 text-left text-xs uppercase tracking-wider text-slate-500">
                            Email
                        </th>

                        <th class="px-6 py-4 text-left text-xs uppercase tracking-wider text-slate-500">
                            Role
                        </th>

                        <th class="px-6 py-4 text-left text-xs uppercase tracking-wider text-slate-500">
                            Dibuat
                        </th>

                        <th class="px-6 py-4 text-center text-xs uppercase tracking-wider text-slate-500">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($users as $user)

                        <tr class="border-t border-slate-100 hover:bg-slate-50 transition">

                            {{-- User --}}
                            <td class="px-6 py-4">

                                <div class="flex items-center gap-3">

                                    <div
                                        class="w-10 h-10 rounded-full
                                        bg-blue-100 text-blue-700
                                        flex items-center justify-center
                                        font-bold">

                                        {{ strtoupper(substr($user->name, 0, 1)) }}

                                    </div>

                                    <div>

                                        <p class="font-medium text-slate-800">
                                            {{ $user->name }}
                                        </p>

                                        <p class="text-xs text-slate-500">
                                            #{{ $user->id }}
                                        </p>

                                    </div>

                                </div>

                            </td>

                            {{-- Email --}}
                            <td class="px-6 py-4 text-slate-600">
                                {{ $user->email }}
                            </td>

                            {{-- Role --}}
                            <td class="px-6 py-4">

                                @foreach ($user->roles as $role)
                                    @php

                                        $badge = match ($role->name) {
                                            'Super Admin' => 'bg-red-100 text-red-700',

                                            'Manager' => 'bg-blue-100 text-blue-700',

                                            'Kasir' => 'bg-green-100 text-green-700',

                                            'Gudang' => 'bg-amber-100 text-amber-700',

                                            default => 'bg-slate-100 text-slate-700',
                                        };

                                    @endphp

                                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $badge }}">
                                        {{ $role->name }}
                                    </span>
                                @endforeach

                            </td>

                            {{-- Created --}}
                            <td class="px-6 py-4 text-slate-500 text-sm">

                                {{ $user->created_at->format('d M Y') }}

                            </td>

                            {{-- Action --}}
                            <td class="px-6 py-4">

                                <div class="flex justify-center gap-2">

                                    <a href="{{ route('users.edit', $user->id) }}"
                                        class="px-3 py-2 rounded-lg
                                        bg-amber-100 text-amber-700
                                        hover:bg-amber-200">

                                        Edit

                                    </a>

                                    @if (auth()->id() != $user->id)
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST">

                                            @csrf
                                            @method('DELETE')

                                            <button onclick="return confirm('Yakin menghapus user ini?')"
                                                class="px-3 py-2 rounded-lg
                                            bg-red-100 text-red-700
                                            hover:bg-red-200">

                                                Hapus

                                            </button>

                                        </form>
                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="text-center py-12 text-slate-500">

                                Belum ada data user

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script>
$(document).ready(function () {

    $('#userTable').DataTable({
        pageLength: 10,
        ordering: true,
        searching: true,
        lengthChange: true,
        responsive: true,

        dom: '<"flex flex-col md:flex-row md:justify-between md:items-center gap-3 mb-4"lf>rt<"flex flex-col md:flex-row md:justify-between md:items-center gap-3 mt-4"ip>',

        language: {
            search: "",
            searchPlaceholder: "Cari user...",
            lengthMenu: "Tampilkan _MENU_ data",
            paginate: {
                previous: "‹",
                next: "›"
            }
        },

        columnDefs: [
            { orderable: false, targets: -1 } // disable sorting kolom Aksi
        ]
    });

});
</script>

</x-app-layout>
