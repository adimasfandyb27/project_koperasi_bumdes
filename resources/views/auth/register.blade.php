<x-guest-layout>

    <div class="mb-6 text-center">
        <h3 class="text-2xl font-bold text-gray-800">
            Buat Akun Baru
        </h3>

        <p class="mt-2 text-sm text-gray-500">
            Daftarkan akun untuk mengakses Sistem Informasi Koperasi BUMDes
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Nama -->
        <div class="mb-5">
            <x-input-label
                for="name"
                :value="__('Nama Lengkap')"
                class="font-medium text-gray-700"
            />

            <x-text-input
                id="name"
                class="block w-full mt-2 rounded-xl border-gray-300 py-3 px-4 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
                placeholder="Masukkan nama lengkap"
            />

            <x-input-error
                :messages="$errors->get('name')"
                class="mt-2"
            />
        </div>

        <!-- Email -->
        <div class="mb-5">
            <x-input-label
                for="email"
                :value="__('Email')"
                class="font-medium text-gray-700"
            />

            <x-text-input
                id="email"
                class="block w-full mt-2 rounded-xl border-gray-300 py-3 px-4 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username"
                placeholder="Masukkan email"
            />

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2"
            />
        </div>

        <!-- Password -->
        <div class="mb-5">
            <x-input-label
                for="password"
                :value="__('Password')"
                class="font-medium text-gray-700"
            />

            <x-text-input
                id="password"
                class="block w-full mt-2 rounded-xl border-gray-300 py-3 px-4 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Masukkan password"
            />

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2"
            />
        </div>

        <!-- Konfirmasi Password -->
        <div class="mb-6">
            <x-input-label
                for="password_confirmation"
                :value="__('Konfirmasi Password')"
                class="font-medium text-gray-700"
            />

            <x-text-input
                id="password_confirmation"
                class="block w-full mt-2 rounded-xl border-gray-300 py-3 px-4 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Ulangi password"
            />

            <x-input-error
                :messages="$errors->get('password_confirmation')"
                class="mt-2"
            />
        </div>

        <!-- Tombol Register -->
        <button
            type="submit"
            class="w-full rounded-xl bg-blue-700 py-3 text-white font-semibold shadow-lg transition duration-300 hover:bg-blue-800 hover:shadow-xl"
        >
            Daftar Sekarang
        </button>

        <!-- Link Login -->
        <div class="mt-6 text-center">
            <a
                href="{{ route('login') }}"
                class="text-sm font-medium text-blue-600 hover:text-blue-800"
            >
                Sudah memiliki akun? Login di sini
            </a>
        </div>

    </form>

    <div class="mt-6 text-center text-sm text-gray-500">
        © {{ date('Y') }} Sistem Informasi Koperasi BUMDes
    </div>

</x-guest-layout>
