<x-app-layout>

    <x-slot name="header">

        <div class="mt-16 flex justify-between items-center">

            <div>

                <h2 class="text-2xl font-bold text-slate-800">
                    Edit Role
                </h2>

                <p class="text-sm text-slate-500">
                    Perbarui role dan hak akses sistem
                </p>

            </div>

            <a href="{{ route('roles.index') }}"
                class="inline-flex items-center gap-2
                bg-slate-500 hover:bg-slate-600
                text-white px-5 py-3 rounded-xl">

                Kembali

            </a>

        </div>

    </x-slot>

    <div class="p-6">

        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

            <div class="px-6 py-4 border-b border-slate-200 bg-slate-50">

                <h3 class="text-lg font-semibold text-slate-800">
                    Form Edit Role
                </h3>

                <p class="text-sm text-slate-500">
                    Kelola permission yang dimiliki role
                </p>

            </div>

            <form action="{{ route('roles.update', $role->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="p-6 space-y-6">

                    <div>

                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Nama Role
                        </label>

                        <input type="text" name="name" value="{{ old('name', $role->name) }}"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3">

                    </div>

                    <div>

                        <label class="block text-sm font-medium text-slate-700 mb-4">
                            Permission
                        </label>

                        <div class="grid md:grid-cols-3 gap-4">

                            @foreach ($permissions as $permission)
                                <label
                                    class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50">

                                    <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                        {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}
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

                        <a href="{{ route('roles.index') }}" class="px-6 py-3 rounded-xl bg-slate-100 text-slate-700">

                            Batal

                        </a>

                        <button type="submit" class="px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white">

                            Update Role

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>
