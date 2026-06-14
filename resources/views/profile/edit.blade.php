<x-app-layout>

    {{-- HEADER --}}
    <x-slot name="header">
        <div class="flex items-center justify-between mt-16">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 tracking-tight">
                    Profile Settings
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Kelola informasi akun, password, dan penghapusan akun
                </p>
            </div>
        </div>
    </x-slot>

    {{-- BACKGROUND --}}
    <div
        class="py-12 bg-gradient-to-b from-gray-50 via-white to-gray-100 dark:from-gray-900 dark:via-gray-900 dark:to-gray-950 min-h-screen">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- PROFILE INFO --}}
            <div
                class="group relative overflow-hidden rounded-2xl border border-gray-200/60 dark:border-gray-700/40 bg-white/80 dark:bg-gray-800/60 backdrop-blur-xl shadow-sm hover:shadow-lg transition-all duration-300">

                <div
                    class="absolute inset-0 opacity-0 group-hover:opacity-100 transition bg-gradient-to-r from-blue-500/5 to-indigo-500/5">
                </div>

                <div class="p-6 sm:p-8 relative">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/10 flex items-center justify-center text-blue-600">
                            👤
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                            Informasi Profil
                        </h3>
                    </div>

                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
            </div>

            {{-- PASSWORD --}}
            <div
                class="group relative overflow-hidden rounded-2xl border border-gray-200/60 dark:border-gray-700/40 bg-white/80 dark:bg-gray-800/60 backdrop-blur-xl shadow-sm hover:shadow-lg transition-all duration-300">

                <div
                    class="absolute inset-0 opacity-0 group-hover:opacity-100 transition bg-gradient-to-r from-emerald-500/5 to-teal-500/5">
                </div>

                <div class="p-6 sm:p-8 relative">
                    <div class="flex items-center gap-3 mb-6">
                        <div
                            class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-600">
                            🔒
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                            Ubah Password
                        </h3>
                    </div>

                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>

            {{-- DELETE ACCOUNT --}}
            <div
                class="group relative overflow-hidden rounded-2xl border border-red-200/50 dark:border-red-900/40 bg-white/80 dark:bg-gray-800/60 backdrop-blur-xl shadow-sm hover:shadow-lg transition-all duration-300">

                <div
                    class="absolute inset-0 opacity-0 group-hover:opacity-100 transition bg-gradient-to-r from-red-500/5 to-pink-500/5">
                </div>

                <div class="p-6 sm:p-8 relative">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-xl bg-red-500/10 flex items-center justify-center text-red-600">
                            ⚠️
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                            Hapus Akun
                        </h3>
                    </div>

                    <div class="max-w-xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>

        </div>
    </div>

</x-app-layout>
