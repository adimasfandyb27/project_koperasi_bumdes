<x-app-layout>

    <x-slot name="header">

        <div
            class="mt-16 relative overflow-hidden rounded-3xl bg-gradient-to-r from-amber-600 via-orange-600 to-yellow-600 p-8 shadow-xl">

            <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -mr-20 -mt-20">
            </div>

            <div class="absolute bottom-0 left-0 w-56 h-56 bg-black/5 rounded-full -ml-20 -mb-20">
            </div>

            <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

                <div>

                    <div
                        class="inline-flex items-center px-3 py-1 rounded-full bg-white/20 text-white text-xs font-semibold mb-3">

                        DETAIL ASET

                    </div>

                    <h2 class="text-3xl font-bold text-white">
                        {{ $aset->nama_aset }}
                    </h2>

                    <p class="text-amber-100 mt-2">
                        Informasi lengkap aset koperasi dan unit usaha terkait
                    </p>

                </div>

                <a href="{{ route('aset.index') }}"
                    class="inline-flex items-center gap-2 bg-white text-amber-700 px-6 py-3 rounded-2xl font-semibold shadow-lg hover:scale-105 transition">

                    ← Kembali ke Data Aset

                </a>

            </div>

        </div>

    </x-slot>

    <div class="p-6 space-y-6">

        {{-- SUMMARY --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="bg-white/80 backdrop-blur-xl border border-white/30 rounded-3xl p-6 shadow-sm">

                <p class="text-sm text-slate-500">
                    Kode Aset
                </p>

                <h3 class="text-xl font-bold text-amber-700 mt-2">
                    {{ $aset->kode_aset }}
                </h3>

            </div>

            <div class="bg-white/80 backdrop-blur-xl border border-white/30 rounded-3xl p-6 shadow-sm">

                <p class="text-sm text-slate-500">
                    Nilai Perolehan
                </p>

                <h3 class="text-xl font-bold text-emerald-600 mt-2">
                    Rp {{ number_format($aset->nilai_perolehan, 0, ',', '.') }}
                </h3>

            </div>

            <div class="bg-white/80 backdrop-blur-xl border border-white/30 rounded-3xl p-6 shadow-sm">

                <p class="text-sm text-slate-500">
                    Kondisi Aset
                </p>

                <div class="mt-3">

                    @if ($aset->kondisi == 'Baik')
                        <span class="px-4 py-2 rounded-full bg-emerald-100 text-emerald-700 text-sm font-medium">
                            Baik
                        </span>
                    @elseif($aset->kondisi == 'Rusak Ringan')
                        <span class="px-4 py-2 rounded-full bg-yellow-100 text-yellow-700 text-sm font-medium">
                            Rusak Ringan
                        </span>
                    @elseif($aset->kondisi == 'Rusak Sedang')
                        <span class="px-4 py-2 rounded-full bg-orange-100 text-orange-700 text-sm font-medium">
                            Rusak Sedang
                        </span>
                    @else
                        <span class="px-4 py-2 rounded-full bg-red-100 text-red-700 text-sm font-medium">
                            Rusak Berat
                        </span>
                    @endif

                </div>

            </div>

        </div>

        {{-- DETAIL CARD --}}
        <div class="bg-white/80 backdrop-blur-xl border border-white/30 rounded-3xl shadow-sm overflow-hidden">

            <div class="border-b border-slate-200 px-8 py-6">

                <h3 class="text-xl font-semibold text-slate-900">
                    Informasi Detail Aset
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Data lengkap aset koperasi
                </p>

            </div>

            <div class="p-8">

                <div class="grid lg:grid-cols-3 gap-8">

                    {{-- FOTO --}}
                    <div>

                        @if ($aset->gambar)
                            <img src="{{ asset('storage/' . $aset->gambar) }}"
                                class="w-full h-[350px] object-cover rounded-3xl border border-slate-200 shadow-md">
                        @else
                            <div
                                class="w-full h-[350px] rounded-3xl border-2 border-dashed border-slate-300 bg-slate-50 flex items-center justify-center">

                                <div class="text-center">

                                    <div class="text-5xl mb-3">
                                        🏢
                                    </div>

                                    <p class="text-slate-500">
                                        Tidak ada gambar
                                    </p>

                                </div>

                            </div>
                        @endif

                    </div>

                    {{-- DETAIL --}}
                    <div class="lg:col-span-2">

                        <div class="grid md:grid-cols-2 gap-6">

                            <div class="bg-slate-50 rounded-2xl p-5 border border-slate-200">

                                <p class="text-xs uppercase text-slate-500 mb-2">
                                    Nama Aset
                                </p>

                                <p class="font-semibold text-slate-900">
                                    {{ $aset->nama_aset }}
                                </p>

                            </div>

                            <div class="bg-slate-50 rounded-2xl p-5 border border-slate-200">

                                <p class="text-xs uppercase text-slate-500 mb-2">
                                    Unit Usaha
                                </p>

                                <p class="font-semibold text-slate-900">
                                    {{ $aset->unitUsaha->nama_usaha ?? '-' }}
                                </p>

                            </div>

                            <div class="bg-slate-50 rounded-2xl p-5 border border-slate-200">

                                <p class="text-xs uppercase text-slate-500 mb-2">
                                    Kategori
                                </p>

                                <p class="font-semibold text-slate-900">
                                    {{ $aset->kategori }}
                                </p>

                            </div>

                            <div class="bg-slate-50 rounded-2xl p-5 border border-slate-200">

                                <p class="text-xs uppercase text-slate-500 mb-2">
                                    Lokasi
                                </p>

                                <p class="font-semibold text-slate-900">
                                    {{ $aset->lokasi ?? '-' }}
                                </p>

                            </div>

                            <div class="bg-slate-50 rounded-2xl p-5 border border-slate-200">

                                <p class="text-xs uppercase text-slate-500 mb-2">
                                    Tanggal Perolehan
                                </p>

                                <p class="font-semibold text-slate-900">
                                    {{ \Carbon\Carbon::parse($aset->tanggal_perolehan)->format('d F Y') }}
                                </p>

                            </div>

                            <div class="bg-slate-50 rounded-2xl p-5 border border-slate-200">

                                <p class="text-xs uppercase text-slate-500 mb-2">
                                    Nilai Perolehan
                                </p>

                                <p class="font-bold text-emerald-600">
                                    Rp {{ number_format($aset->nilai_perolehan, 0, ',', '.') }}
                                </p>

                            </div>

                        </div>

                        {{-- ACTIONS --}}
                        <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-slate-200">

                            <a href="{{ route('aset.edit', $aset->id) }}"
                                class="px-6 py-3 rounded-2xl bg-amber-600 hover:bg-amber-700 text-white font-medium transition shadow-lg">

                                Edit Aset

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
