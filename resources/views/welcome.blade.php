<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koperasi BUMDes</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-xl border-b border-white/20 shadow-sm">

        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <div class="flex items-center gap-3">

                <img src="{{ asset('images/logo2.png') }}" class="w-12 h-12 rounded-xl shadow-md">

                <div>
                    <h1 class="font-bold text-slate-800">
                        Koperasi BUMDes
                    </h1>

                    <p class="text-xs text-slate-500">
                        Watesumpak
                    </p>
                </div>

            </div>

            <div class="flex items-center gap-4">

                @auth
                    <a href="{{ url('/dashboard') }}"
                        class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold shadow-lg hover:scale-105 transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="font-medium text-slate-700 hover:text-blue-600">
                        Login
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold shadow-lg hover:scale-105 transition">
                            Daftar
                        </a>
                    @endif
                @endauth

            </div>

        </div>

    </nav>

    <section class="-mt-20 relative z-20">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid md:grid-cols-4 gap-6">

                <div class="bg-white/80 backdrop-blur-xl rounded-3xl p-8 shadow-xl">
                    <h3 class="text-4xl font-bold text-blue-700">500+</h3>
                    <p class="text-slate-500 mt-2">Anggota</p>
                </div>

                <div class="bg-white/80 backdrop-blur-xl rounded-3xl p-8 shadow-xl">
                    <h3 class="text-4xl font-bold text-blue-700">250+</h3>
                    <p class="text-slate-500 mt-2">Pinjaman Aktif</p>
                </div>

                <div class="bg-white/80 backdrop-blur-xl rounded-3xl p-8 shadow-xl">
                    <h3 class="text-4xl font-bold text-blue-700">1 M+</h3>
                    <p class="text-slate-500 mt-2">Dana Terkelola</p>
                </div>

                <div class="bg-white/80 backdrop-blur-xl rounded-3xl p-8 shadow-xl">
                    <h3 class="text-4xl font-bold text-blue-700">100%</h3>
                    <p class="text-slate-500 mt-2">Digital</p>
                </div>

            </div>

        </div>

    </section>

    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center justify-center">

        <img src="{{ asset('images/gambar1.jpeg') }}" class="absolute inset-0 w-full h-full object-cover">

        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/80 via-blue-950/70 to-indigo-950/70">
        </div>

        <div class="relative z-10 max-w-5xl mx-auto px-6 text-center text-white">

            <span class="inline-flex px-5 py-2 rounded-full bg-white/10 backdrop-blur-xl border border-white/20">
                Sistem Informasi Koperasi Modern
            </span>

            <h1 class="mt-8 text-5xl md:text-7xl font-extrabold leading-tight">

                Koperasi BUMDes
                <span class="bg-gradient-to-r from-blue-300 to-violet-300 bg-clip-text text-transparent">
                    Digital
                </span>

            </h1>

            <p class="mt-6 text-lg md:text-xl text-blue-100 max-w-3xl mx-auto">
                Solusi modern untuk mengelola anggota, simpanan,
                pinjaman dan laporan keuangan secara transparan,
                cepat dan terintegrasi.
            </p>

            @guest
                <div class="mt-10">

                    <a href="{{ route('login') }}"
                        class="inline-flex px-8 py-4 rounded-2xl bg-white text-blue-700 font-bold shadow-2xl hover:scale-105 transition">
                        Masuk Sekarang
                    </a>

                </div>
            @endguest

        </div>

    </section>

    <!-- Carousel -->
    <section class="py-24 bg-slate-50">

        <div class="max-w-7xl mx-auto px-6">

            <h2 class="text-4xl font-bold text-center mb-16">
                Galeri Kegiatan
            </h2>

            <div class="grid md:grid-cols-3 gap-5">

                <div class="md:col-span-2 md:row-span-2">
                    <img src="{{ asset('images/gambar1.jpeg') }}"
                        class="w-full h-full object-cover rounded-3xl hover:scale-105 transition duration-500">
                </div>

                <img src="{{ asset('images/gambar2.jpeg') }}" class="rounded-3xl h-full object-cover">

                <img src="{{ asset('images/gambar3.jpeg') }}" class="rounded-3xl h-full object-cover">

                <img src="{{ asset('images/gambar4.jpeg') }}" class="rounded-3xl h-full object-cover">

                <img src="{{ asset('images/gambar5.jpeg') }}" class="rounded-3xl h-full object-cover">

            </div>

        </div>

    </section>

    <!-- Fitur -->
    <section class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center mb-16">
                <span class="text-blue-600 font-semibold">
                    FITUR SISTEM
                </span>

                <h3 class="text-4xl font-bold text-slate-900 mt-3">
                    Fitur Unggulan Koperasi Digital
                </h3>

                <p class="text-slate-500 mt-4 max-w-2xl mx-auto">
                    Dirancang untuk membantu pengurus koperasi mengelola
                    seluruh aktivitas operasional secara cepat,
                    transparan dan terintegrasi.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">

                <!-- Card 1 -->
                <div
                    class="group bg-white/80 backdrop-blur-xl border border-slate-100 rounded-3xl p-8 shadow-lg hover:-translate-y-3 hover:shadow-2xl transition-all duration-300">

                    <div
                        class="w-16 h-16 rounded-2xl bg-blue-100 flex items-center justify-center text-3xl mb-6 group-hover:scale-110 transition">

                        👥

                    </div>

                    <h4 class="text-xl font-bold text-slate-900 mb-3">
                        Manajemen Anggota
                    </h4>

                    <p class="text-slate-600 leading-relaxed">
                        Kelola data anggota koperasi secara terstruktur,
                        lengkap dengan riwayat transaksi dan informasi keanggotaan.
                    </p>

                </div>

                <!-- Card 2 -->
                <div
                    class="group bg-white/80 backdrop-blur-xl border border-slate-100 rounded-3xl p-8 shadow-lg hover:-translate-y-3 hover:shadow-2xl transition-all duration-300">

                    <div
                        class="w-16 h-16 rounded-2xl bg-green-100 flex items-center justify-center text-3xl mb-6 group-hover:scale-110 transition">

                        💰

                    </div>

                    <h4 class="text-xl font-bold text-slate-900 mb-3">
                        Simpanan & Pinjaman
                    </h4>

                    <p class="text-slate-600 leading-relaxed">
                        Pencatatan simpanan dan pinjaman anggota secara otomatis
                        dengan perhitungan yang cepat dan akurat.
                    </p>

                </div>

                <!-- Card 3 -->
                <div
                    class="group bg-white/80 backdrop-blur-xl border border-slate-100 rounded-3xl p-8 shadow-lg hover:-translate-y-3 hover:shadow-2xl transition-all duration-300">

                    <div
                        class="w-16 h-16 rounded-2xl bg-purple-100 flex items-center justify-center text-3xl mb-6 group-hover:scale-110 transition">

                        📊

                    </div>

                    <h4 class="text-xl font-bold text-slate-900 mb-3">
                        Laporan Keuangan
                    </h4>

                    <p class="text-slate-600 leading-relaxed">
                        Laporan keuangan koperasi yang lengkap,
                        real-time dan siap dicetak kapan saja.
                    </p>

                </div>

            </div>
        </div>
    </section>

    <!-- Statistik -->
    <section class="bg-white py-16">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8 text-center">

                <div>
                    <h3 class="text-4xl font-bold text-blue-700">500+</h3>
                    <p class="text-gray-600">Anggota</p>
                </div>

                <div>
                    <h3 class="text-4xl font-bold text-blue-700">250+</h3>
                    <p class="text-gray-600">Pinjaman Aktif</p>
                </div>

                <div>
                    <h3 class="text-4xl font-bold text-blue-700">1 M+</h3>
                    <p class="text-gray-600">Dana Terkelola</p>
                </div>

                <div>
                    <h3 class="text-4xl font-bold text-blue-700">100%</h3>
                    <p class="text-gray-600">Digital</p>
                </div>

            </div>
        </div>
    </section>

    <section class="py-24">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid lg:grid-cols-2 gap-16 items-center">

                <img src="{{ asset('images/gambar2.jpeg') }}" class="rounded-3xl shadow-2xl">

                <div>

                    <span class="text-blue-600 font-semibold">
                        Tentang Kami
                    </span>

                    <h2 class="text-4xl font-bold text-slate-900 mt-3">
                        Koperasi BUMDes Watesumpak
                    </h2>

                    <p class="mt-6 text-slate-600 leading-relaxed">
                        Koperasi BUMDes Watesumpak hadir untuk mendukung
                        perekonomian masyarakat melalui layanan simpan pinjam,
                        pengelolaan usaha dan penguatan ekonomi desa berbasis digital.
                    </p>

                </div>

            </div>

        </div>

    </section>

    <section class="py-24 bg-gradient-to-r from-blue-700 via-indigo-700 to-violet-700">

        <div class="max-w-4xl mx-auto px-6 text-center text-white">

            <h2 class="text-5xl font-bold">
                Siap Mengelola Koperasi Secara Digital?
            </h2>

            <p class="mt-6 text-blue-100">
                Tingkatkan efisiensi pengelolaan koperasi dengan sistem yang modern,
                cepat dan terintegrasi.
            </p>

            <div class="mt-10">

                <a href="{{ route('login') }}"
                    class="inline-flex px-8 py-4 rounded-2xl bg-white text-blue-700 font-bold shadow-xl hover:scale-105 transition">
                    Masuk Sekarang
                </a>

            </div>

        </div>

    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-300 py-16">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid md:grid-cols-3 gap-10">

                <div>
                    <h3 class="font-bold text-white text-lg">
                        Koperasi BUMDes Watesumpak
                    </h3>

                    <p class="mt-4 text-slate-400">
                        Sistem informasi pengelolaan koperasi yang modern,
                        transparan dan terintegrasi.
                    </p>
                </div>

                <div>
                    <h4 class="font-semibold text-white mb-4">
                        Menu
                    </h4>

                    <div class="space-y-2">
                        <p>Beranda</p>
                        <p>Galeri</p>
                        <p>Login</p>
                    </div>
                </div>

                <div>
                    <h4 class="font-semibold text-white mb-4">
                        Kontak
                    </h4>

                    <div class="space-y-2">
                        <p>Watesumpak</p>
                        <p>0812-xxxx-xxxx</p>
                        <p>koperasi@bumdes.id</p>
                    </div>
                </div>

            </div>

            <div class="border-t border-slate-800 mt-10 pt-6 text-center">
                © {{ date('Y') }} Koperasi BUMDes Watesumpak
            </div>

        </div>

    </footer>

</body>


<script>
    const carousel = document.getElementById('carousel');
    const slides = carousel.children;
    let index = 0;

    function showSlide(i) {
        carousel.style.transform = `translateX(-${i * 100}%)`;
    }

    document.getElementById('next').addEventListener('click', () => {
        index = (index + 1) % slides.length;
        showSlide(index);
    });

    document.getElementById('prev').addEventListener('click', () => {
        index = (index - 1 + slides.length) % slides.length;
        showSlide(index);
    });

    // Auto slide setiap 5 detik
    setInterval(() => {
        index = (index + 1) % slides.length;
        showSlide(index);
    }, 5000);
</script>


</html>
