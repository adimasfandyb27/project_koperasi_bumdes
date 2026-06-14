<x-app-layout>

    <x-slot name="header">

        <div
            class="mt-16 relative overflow-hidden rounded-3xl bg-gradient-to-r from-emerald-600 via-teal-600 to-cyan-700 p-8 shadow-xl">

            <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -mr-20 -mt-20"></div>

            <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                <div>

                    <div
                        class="inline-flex items-center px-3 py-1 rounded-full bg-white/20 text-white text-xs font-medium mb-3">

                        DETAIL DATA ANGGOTA

                    </div>

                    <h2 class="text-3xl font-bold text-white">
                        {{ $anggota->nama }}
                    </h2>

                    <p class="text-emerald-100 mt-2">
                        Informasi lengkap anggota koperasi
                    </p>

                </div>

                <div class="flex gap-3">

                    @can('anggota.edit')
                        <a href="{{ route('data_anggota.edit', $anggota->id) }}"
                            class="bg-amber-400 hover:bg-amber-500 text-white px-5 py-3 rounded-2xl shadow-lg transition">

                            Edit Data

                        </a>
                    @endcan

                    <a href="{{ route('data_anggota.index') }}"
                        class="bg-white text-emerald-700 px-5 py-3 rounded-2xl shadow-lg transition">

                        Kembali

                    </a>

                </div>

            </div>

        </div>

    </x-slot>

    <div class="p-6 space-y-6">

        {{-- PROFILE CARD --}}
        <div class="bg-white/90 backdrop-blur-xl border border-slate-200 rounded-3xl shadow-xl p-8">

            <div class="flex flex-col md:flex-row items-center gap-8">

                <img src="{{ $anggota->foto ? asset('uploads/anggota/' . $anggota->foto) : asset('default.png') }}"
                    class="w-36 h-36 rounded-3xl object-cover shadow-lg">

                <div class="flex-1">

                    <h1 class="text-3xl font-bold text-slate-900">
                        {{ $anggota->nama }}
                    </h1>

                    <p class="text-slate-500 mt-2">
                        NIK : {{ $anggota->nik }}
                    </p>

                    <div class="mt-4">

                        @if ($anggota->status)
                            <span class="px-4 py-2 rounded-full bg-green-100 text-green-700 text-sm font-medium">

                                ✓ Anggota Aktif

                            </span>
                        @else
                            <span class="px-4 py-2 rounded-full bg-red-100 text-red-700 text-sm font-medium">

                                ✕ Anggota Nonaktif

                            </span>
                        @endif

                    </div>

                </div>

            </div>

        </div>

        {{-- INFORMASI PRIBADI --}}
        <div class="bg-white border border-slate-200 rounded-3xl shadow-sm p-8">

            <h3 class="text-xl font-semibold text-slate-900 mb-6">
                Informasi Pribadi
            </h3>

            <div class="grid md:grid-cols-3 gap-6">

                <div>
                    <p class="text-sm text-slate-500">
                        Tempat Lahir
                    </p>

                    <p class="font-semibold text-slate-900 mt-1">
                        {{ $anggota->tempat_lahir ?: '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">
                        Tanggal Lahir
                    </p>

                    <p class="font-semibold text-slate-900 mt-1">
                        {{ $anggota->tanggal_lahir ?: '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">
                        Jenis Kelamin
                    </p>

                    <p class="font-semibold text-slate-900 mt-1">
                        {{ $anggota->jenis_kelamin ?: '-' }}
                    </p>
                </div>

            </div>

        </div>

        {{-- INFORMASI KONTAK --}}
        <div class="bg-white border border-slate-200 rounded-3xl shadow-sm p-8">

            <h3 class="text-xl font-semibold text-slate-900 mb-6">
                Informasi Kontak
            </h3>

            <div class="grid md:grid-cols-2 gap-6">

                <div>

                    <p class="text-sm text-slate-500">
                        Nomor HP
                    </p>

                    <p class="font-semibold text-slate-900 mt-1">
                        {{ $anggota->no_hp ?: '-' }}
                    </p>

                </div>

                <div>

                    <p class="text-sm text-slate-500">
                        Alamat
                    </p>

                    <p class="font-semibold text-slate-900 mt-1">
                        {{ $anggota->alamat ?: '-' }}
                    </p>

                </div>

            </div>

        </div>

        {{-- INFORMASI SISTEM --}}
        <div class="bg-white border border-slate-200 rounded-3xl shadow-sm p-8">

            <h3 class="text-xl font-semibold text-slate-900 mb-6">
                Informasi Sistem
            </h3>

            <div class="grid md:grid-cols-2 gap-6">

                <div>

                    <p class="text-sm text-slate-500">
                        Dibuat Pada
                    </p>

                    <p class="font-semibold text-slate-900 mt-1">
                        {{ $anggota->created_at?->format('d M Y H:i') }}
                    </p>

                </div>

                <div>

                    <p class="text-sm text-slate-500">
                        Terakhir Diupdate
                    </p>

                    <p class="font-semibold text-slate-900 mt-1">
                        {{ $anggota->updated_at?->format('d M Y H:i') }}
                    </p>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
