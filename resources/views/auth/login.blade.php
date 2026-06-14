<x-guest-layout>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="font-medium text-gray-700" />

            <x-text-input id="email"
                class="block mt-2 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-3 px-4"
                type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                placeholder="Masukkan email Anda" />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" class="font-medium text-gray-700" />

            <x-text-input id="password"
                class="block mt-2 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-3 px-4"
                type="password" name="password" required autocomplete="current-password"
                placeholder="Masukkan password Anda" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" name="remember"
                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">

                <span class="ml-2 text-sm text-gray-600">
                    Ingat Saya
                </span>
            </label>

            <div class="text-right">
                <p class="text-sm text-gray-500">
                    Lupa password?
                    Hubungi Administrator untuk reset akun.
                </p>
            </div>
        </div>

        <!-- Login Button -->
        <div>
            <button type="submit"
                class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3 rounded-xl transition duration-300 shadow-lg hover:shadow-xl">
                Login
            </button>
        </div>

    </form>

</x-guest-layout>
