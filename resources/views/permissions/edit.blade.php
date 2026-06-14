<x-app-layout>

    <x-slot name="header">

        <div class="mt-16 flex justify-between items-center">

            <div>

                <h2 class="text-2xl font-bold text-slate-800">
                    Edit Permission
                </h2>

                <p class="text-sm text-slate-500">
                    Perbarui hak akses sistem
                </p>

            </div>

            <a href="{{ route('permissions.index') }}"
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
                    Form Edit Permission
                </h3>

                <p class="text-sm text-slate-500">
                    Update nama permission yang sudah ada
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


            <form action="{{ route('permissions.update', $permission->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="p-6 space-y-6">

                    <!-- Permission Name -->
                    <div>

                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Nama Permission
                        </label>

                        <input type="text" name="name" value="{{ old('name', $permission->name) }}"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3
                            focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                        <p class="text-xs text-slate-500 mt-2">
                            Pastikan tidak merusak struktur permission yang sudah dipakai role
                        </p>

                    </div>

                </div>


                <div class="border-t border-slate-200 px-6 py-4">

                    <div class="flex justify-end gap-3">

                        <a href="{{ route('permissions.index') }}"
                            class="px-6 py-3 rounded-xl
                            bg-slate-100 text-slate-700
                            hover:bg-slate-200 transition">

                            Batal

                        </a>

                        <button type="submit"
                            class="px-6 py-3 rounded-xl
                            bg-amber-500 hover:bg-amber-600
                            text-white shadow-sm transition">

                            Update Permission

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>
