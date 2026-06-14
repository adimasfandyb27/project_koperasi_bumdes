<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Sistem Informasi Koperasi BUMDes') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-slate-950 overflow-hidden">

    <!-- BACKGROUND LAYER -->
    <div class="fixed inset-0">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-slate-900 to-slate-800"></div>

        <!-- Glow Effects -->
        <div class="absolute top-[-120px] left-[-120px] w-[400px] h-[400px] bg-blue-500/20 blur-3xl rounded-full"></div>
        <div class="absolute bottom-[-120px] right-[-120px] w-[500px] h-[500px] bg-cyan-400/10 blur-3xl rounded-full">
        </div>
    </div>

    <!-- MAIN CONTAINER -->
    <div class="relative min-h-screen flex items-center justify-center px-6">

        <div class="w-full max-w-6xl grid lg:grid-cols-2 gap-10 items-center">

            <!-- LEFT INFO -->
            <div class="hidden lg:block text-white space-y-8">

                <div>
                    <h1 class="text-5xl font-bold leading-tight tracking-tight">
                        Sistem Informasi
                        <span class="text-cyan-400">Koperasi BUMDes Watesumpak</span>
                    </h1>

                    <p class="mt-4 text-slate-300 text-lg leading-relaxed">
                        Kelola anggota, simpan pinjam, transaksi, dan laporan koperasi desa
                        secara digital dengan lebih cepat, aman, dan terintegrasi.
                    </p>
                </div>

                <!-- STATS -->
                <div class="grid grid-cols-3 gap-4">

                    <div class="bg-white/5 border border-white/10 backdrop-blur-xl rounded-2xl p-4">
                        <p class="text-2xl font-bold text-white">100%</p>
                        <p class="text-xs text-slate-400 mt-1">Digital System</p>
                    </div>

                    <div class="bg-white/5 border border-white/10 backdrop-blur-xl rounded-2xl p-4">
                        <p class="text-2xl font-bold text-white">24/7</p>
                        <p class="text-xs text-slate-400 mt-1">Available</p>
                    </div>

                    <div class="bg-white/5 border border-white/10 backdrop-blur-xl rounded-2xl p-4">
                        <p class="text-2xl font-bold text-white">Secure</p>
                        <p class="text-xs text-slate-400 mt-1">Data Protection</p>
                    </div>

                </div>
            </div>

            <!-- LOGIN CARD -->
            <div class="w-full">

                <div class="bg-white/90 backdrop-blur-xl border border-white/20 shadow-2xl rounded-3xl overflow-hidden">

                    <!-- HEADER -->
                    <div class="text-center py-10 bg-gradient-to-r from-blue-700 to-cyan-600 text-white">

                        <a href="/" class="inline-block">
                            <img src="{{ asset('images/logo2.png') }}" alt="Logo"
                                class="w-16 h-16 mx-auto mb-3 object-contain drop-shadow-lg">
                        </a>

                        <h2 class="text-2xl font-semibold tracking-wide">
                            Selamat Datang
                        </h2>

                        <p class="text-sm text-white/80 mt-1">
                            Login untuk mengakses dashboard sistem
                        </p>

                    </div>

                    <!-- FORM -->
                    <div class="p-8 max-h-[70vh] overflow-y-auto scrollbar-thin scrollbar-thumb-slate-300">

                        {{ $slot }}

                    </div>

                </div>
            </div>

        </div>
    </div>

</body>

</html>
