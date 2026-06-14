<x-app-layout>

    <x-slot name="header">

        <div class="mt-16 flex justify-between items-center">

            <div>

                <h2 class="text-2xl font-bold text-slate-800">
                    Tambah User
                </h2>

                <p class="text-sm text-slate-500">
                    Tambahkan pengguna baru ke dalam sistem
                </p>

            </div>

            <a href="{{ route('users.index') }}"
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
                    Form User
                </h3>

                <p class="text-sm text-slate-500">
                    Lengkapi data pengguna dan role akses
                </p>

            </div>

            <!-- Error -->
            @if ($errors->any())

                <div class="mx-6 mt-6 rounded-xl bg-red-50 border border-red-200 p-4">

                    <ul class="list-disc list-inside text-sm text-red-600">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif

            <!-- Form -->
            <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data" class="p-6">

                @csrf

                <div class="grid md:grid-cols-2 gap-6">

                    <!-- Nama -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Nama Lengkap
                        </label>

                        <input type="text" name="name" value="{{ old('name') }}"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3
                focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Masukkan nama user">

                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Email
                        </label>

                        <input type="email" name="email" value="{{ old('email') }}"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3
                focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Masukkan email">

                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nomor HP -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Nomor HP
                        </label>

                        <input type="text" name="phone" value="{{ old('phone') }}"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3
                focus:ring-2 focus:ring-blue-500"
                            placeholder="08xxxxxxxxxx">

                        @error('phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Role -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Role
                        </label>

                        <select name="role"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3
                focus:ring-2 focus:ring-blue-500">

                            <option value="">
                                Pilih Role
                            </option>

                            @foreach ($roles as $role)
                                <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('role')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Status
                        </label>

                        <select name="status" class="w-full border border-slate-300 rounded-xl px-4 py-3">

                            <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>
                                Non Aktif
                            </option>

                        </select>

                        @error('status')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Foto -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Foto Profil
                        </label>

                        <input type="file" name="photo" accept="image/*"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3">

                        <p class="text-xs text-slate-500 mt-2">
                            Format JPG, JPEG, PNG maksimal 2MB
                        </p>

                        @error('photo')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Password
                        </label>

                        <input type="password" name="password"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3
                focus:ring-2 focus:ring-blue-500"
                            placeholder="Minimal 8 karakter">

                        @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Konfirmasi Password
                        </label>

                        <input type="password" name="password_confirmation"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3
                focus:ring-2 focus:ring-blue-500"
                            placeholder="Ulangi password">

                    </div>

                </div>

                <!-- Footer -->
                <div class="border-t border-slate-200 mt-8 pt-6">

                    <div class="flex justify-end gap-3">

                        <a href="{{ route('users.index') }}"
                            class="px-6 py-3 rounded-xl
                bg-slate-100 text-slate-700
                hover:bg-slate-200 transition">

                            Batal

                        </a>

                        <button type="submit"
                            class="px-6 py-3 rounded-xl
                bg-blue-600 hover:bg-blue-700
                text-white shadow-sm transition">

                            Simpan User

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>
