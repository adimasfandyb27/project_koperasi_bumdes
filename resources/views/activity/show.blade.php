<x-app-layout>

    <x-slot name="header">

        <div class="mt-16 flex justify-between items-center">

            <div>

                <h2 class="text-2xl font-bold text-slate-800">
                    Detail Role
                </h2>

                <p class="text-sm text-slate-500">
                    Informasi lengkap role dan hak akses sistem
                </p>

            </div>

            <a href="{{ route('roles.index') }}"
                class="inline-flex items-center gap-2
                bg-slate-500 hover:bg-slate-600
                text-white px-5 py-3 rounded-xl
                shadow-sm transition">

                Kembali

            </a>

        </div>

    </x-slot>

    <div class="p-6 space-y-6">

        {{-- Header Card --}}
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">

            <div class="p-6">

                <div class="flex items-center gap-4">

                    <div
                        class="w-16 h-16 rounded-2xl
                        bg-blue-100 text-blue-700
                        flex items-center justify-center
                        font-bold text-2xl">

                        {{ strtoupper(substr($role->name, 0, 1)) }}

                    </div>

                    <div>

                        <h3 class="text-xl font-bold text-slate-800">
                            {{ $role->name }}
                        </h3>

                        <p class="text-slate-500">
                            Role Sistem
                        </p>

                    </div>

                </div>

            </div>

        </div>

        {{-- Statistik --}}
        <div class="grid md:grid-cols-3 gap-6">

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">

                <p class="text-sm text-slate-500">
                    Total Permission
                </p>

                <h3 class="text-3xl font-bold text-blue-600 mt-2">
                    {{ $role->permissions->count() }}
                </h3>

            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">

                <p class="text-sm text-slate-500">
                    Total User
                </p>

                <h3 class="text-3xl font-bold text-green-600 mt-2">
                    {{ $role->users->count() }}
                </h3>

            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">

                <p class="text-sm text-slate-500">
                    Guard Name
                </p>

                <h3 class="text-lg font-bold text-slate-800 mt-2">
                    {{ $role->guard_name }}
                </h3>

            </div>

        </div>

        {{-- Permissions --}}
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">

            <div class="px-6 py-4 border-b border-slate-200">

                <h3 class="font-semibold text-slate-800">
                    Permissions
                </h3>

            </div>

            <div class="p-6">

                @if ($role->permissions->count())

                    <div class="flex flex-wrap gap-3">

                        @foreach ($role->permissions as $permission)
                            <span
                                class="px-3 py-2 rounded-xl
                                bg-blue-50 text-blue-700
                                border border-blue-100
                                text-sm">

                                {{ $permission->name }}

                            </span>
                        @endforeach

                    </div>
                @else
                    <p class="text-slate-500">
                        Belum ada permission.
                    </p>

                @endif

            </div>

        </div>

        {{-- Users --}}
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">

            <div class="px-6 py-4 border-b border-slate-200">

                <h3 class="font-semibold text-slate-800">
                    User Menggunakan Role Ini
                </h3>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-slate-50">

                        <tr>

                            <th class="px-6 py-4 text-left text-xs uppercase text-slate-500">
                                User
                            </th>

                            <th class="px-6 py-4 text-left text-xs uppercase text-slate-500">
                                Email
                            </th>

                            <th class="px-6 py-4 text-left text-xs uppercase text-slate-500">
                                Status
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($role->users as $user)
                            <tr class="border-t border-slate-100">

                                <td class="px-6 py-4">

                                    <div class="flex items-center gap-3">

                                        @if ($user->photo)
                                            <img src="{{ asset('storage/' . $user->photo) }}"
                                                class="w-10 h-10 rounded-full object-cover">
                                        @else
                                            <div
                                                class="w-10 h-10 rounded-full
                                                bg-blue-100 text-blue-700
                                                flex items-center justify-center
                                                font-bold">

                                                {{ strtoupper(substr($user->name, 0, 1)) }}

                                            </div>
                                        @endif

                                        <span class="font-medium">
                                            {{ $user->name }}
                                        </span>

                                    </div>

                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $user->email }}
                                </td>

                                <td class="px-6 py-4">

                                    @if ($user->status)
                                        <span
                                            class="px-3 py-1 rounded-full
                                            bg-green-100 text-green-700 text-xs">

                                            Aktif

                                        </span>
                                    @else
                                        <span
                                            class="px-3 py-1 rounded-full
                                            bg-red-100 text-red-700 text-xs">

                                            Non Aktif

                                        </span>
                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3" class="text-center py-8 text-slate-500">

                                    Belum ada user yang menggunakan role ini

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>
