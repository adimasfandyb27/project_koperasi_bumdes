<x-app-layout>

    <x-slot name="header">

        <div class="mt-16 flex justify-between items-center">

            <div>

                <h2 class="text-2xl font-bold text-slate-800">
                    Edit User
                </h2>

                <p class="text-sm text-slate-500">
                    Perbarui data pengguna dan hak akses sistem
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

                <div class="flex items-center justify-between">

                    <div>

                        <h3 class="text-lg font-semibold text-slate-800">
                            Form Edit User
                        </h3>

                        <p class="text-sm text-slate-500">
                            Ubah informasi user dan role akses
                        </p>

                    </div>

                    @if ($user->photo)
                        <img src="{{ asset('storage/' . $user->photo) }}"
                            class="w-12 h-12 rounded-full object-cover border border-slate-200">
                    @else
                        <div
                            class="w-12 h-12 rounded-full
        bg-blue-100 text-blue-700
        flex items-center justify-center
        font-bold text-lg">

                            {{ strtoupper(substr($user->name, 0, 1)) }}

                        </div>
                    @endif

                </div>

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

            <form action="{{ route('users.update', $user->id) }}" method="POST" class="p-6"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="grid md:grid-cols-2 gap-6">

                    <!-- Nama -->
                    <div>

                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Nama Lengkap
                        </label>

                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3
                            focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    </div>

                    <!-- Email -->
                    <div>

                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Email
                        </label>

                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3
                            focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    </div>

                    <div>

                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Nomor HP
                        </label>

                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3
        focus:ring-2 focus:ring-blue-500">

                        @error('phone')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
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

                            @foreach ($roles as $role)
                                <option value="{{ $role->name }}"
                                    {{ $user->hasRole($role->name) ? 'selected' : '' }}>

                                    {{ $role->name }}

                                </option>
                            @endforeach

                        </select>

                    </div>

                    <div>

                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Status
                        </label>

                        <select name="status" class="w-full border border-slate-300 rounded-xl px-4 py-3">

                            <option value="1" {{ old('status', $user->status) == 1 ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="0" {{ old('status', $user->status) == 0 ? 'selected' : '' }}>
                                Non Aktif
                            </option>

                        </select>

                    </div>

                    <div>

                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Foto Profil
                        </label>

                        @if ($user->photo)
                            <img src="{{ asset('storage/' . $user->photo) }}"
                                class="w-24 h-24 rounded-xl object-cover border border-slate-200 mb-3">
                        @endif

                        <input type="file" name="photo" accept="image/*"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3">

                        <p class="text-xs text-slate-500 mt-2">
                            Kosongkan jika tidak ingin mengganti foto.
                        </p>

                        @error('photo')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    <!-- Info User -->
                    <d<div>

                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Informasi User
                        </label>

                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">

                            <div class="space-y-3 text-sm">

                                <div class="flex justify-between">
                                    <span class="text-slate-500">ID User</span>
                                    <span class="font-medium">#{{ $user->id }}</span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-slate-500">Role</span>
                                    <span class="font-medium">
                                        {{ $user->roles->first()?->name }}
                                    </span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-slate-500">Dibuat</span>
                                    <span class="font-medium">
                                        {{ $user->created_at->format('d M Y H:i') }}
                                    </span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-slate-500">Update Terakhir</span>
                                    <span class="font-medium">
                                        {{ $user->updated_at->format('d M Y H:i') }}
                                    </span>
                                </div>

                            </div>

                        </div>

                </div>

                <!-- Password Baru -->
                <div>

                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Password Baru
                    </label>

                    <input type="password" name="password"
                        class="w-full border border-slate-300 rounded-xl px-4 py-3
                            focus:ring-2 focus:ring-blue-500"
                        placeholder="Kosongkan jika tidak ingin mengganti password">

                </div>

                <!-- Konfirmasi Password -->
                <div>

                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Konfirmasi Password Baru
                    </label>

                    <input type="password" name="password_confirmation"
                        class="w-full border border-slate-300 rounded-xl px-4 py-3
                            focus:ring-2 focus:ring-blue-500"
                        placeholder="Ulangi password baru">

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

                    Update User

                </button>

            </div>

        </div>

        </form>

    </div>

    </div>

</x-app-layout>
