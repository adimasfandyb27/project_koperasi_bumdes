<x-app-layout>

    <x-slot name="header">

        <div class="mt-16 flex justify-between items-center">

            <div>

                <h2 class="text-2xl font-bold text-slate-800">
                    Tambah Role
                </h2>

                <p class="text-sm text-slate-500">
                    Buat role baru dan tentukan hak akses sistem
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

    <div class="p-6">

        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

            <!-- Header -->
            <div class="px-6 py-4 border-b border-slate-200 bg-slate-50">

                <h3 class="text-lg font-semibold text-slate-800">
                    Form Role
                </h3>

                <p class="text-sm text-slate-500">
                    Tentukan nama role dan permission yang dimiliki
                </p>

            </div>

            @if ($errors->any())

                <div class="mx-6 mt-6 rounded-xl bg-red-50 border border-red-200 p-4">

                    <ul class="list-disc list-inside text-sm text-red-600">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif

            <form action="{{ route('roles.store') }}" method="POST">

                @csrf

                <div class="p-6 space-y-6">

                    <!-- Role Name -->
                    <div>

                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Nama Role
                        </label>

                        <input type="text" name="name" value="{{ old('name') }}"
                            placeholder="Contoh : Supervisor"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3
                            focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    </div>

                    <!-- Permissions -->
                    <div>

                        <label class="block text-sm font-medium text-slate-700 mb-4">
                            Hak Akses (Permission)
                        </label>

                        <div class="grid md:grid-cols-3 gap-4">

                            @foreach ($permissions as $permission)
                                <label
                                    class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">

                                    <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                        class="rounded border-slate-300 text-blue-600">

                                    <span class="text-sm text-slate-700">
                                        {{ $permission->name }}
                                    </span>

                                </label>
                            @endforeach

                        </div>

                    </div>

                </div>

                <div class="border-t border-slate-200 px-6 py-4">

                    <div class="flex justify-end gap-3">

                        <a href="{{ route('roles.index') }}"
                            class="px-6 py-3 rounded-xl
                            bg-slate-100 text-slate-700
                            hover:bg-slate-200 transition">

                            Batal

                        </a>

                        <button type="submit"
                            class="px-6 py-3 rounded-xl
                            bg-blue-600 hover:bg-blue-700
                            text-white shadow-sm transition">

                            Simpan Role

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>
