<x-app-layout>

    <x-slot name="header">

        <div
            class="mt-16 relative overflow-hidden rounded-3xl bg-gradient-to-r from-lime-700 via-green-700 to-emerald-700 p-8 shadow-xl">

            <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -mr-20 -mt-20"></div>
            <div class="absolute bottom-0 left-0 w-56 h-56 bg-black/5 rounded-full -ml-20 -mb-20"></div>

            <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                <div>

                    <div
                        class="inline-flex items-center px-3 py-1 rounded-full bg-white/20 text-white text-xs font-medium mb-3">

                        LAND MANAGEMENT

                    </div>

                    <h2 class="text-3xl font-bold text-white">
                        Detail Lahan
                    </h2>

                    <p class="text-green-100 mt-2">
                        Informasi lengkap aset lahan koperasi
                    </p>

                </div>

                <a href="{{ route('lahan.index') }}"
                    class="inline-flex items-center gap-2 bg-white text-green-700 px-6 py-3 rounded-2xl font-medium shadow-lg hover:scale-105 transition">

                    ← Kembali

                </a>

            </div>

        </div>

    </x-slot>

    <div class="p-6">

        <div class="bg-white/80 backdrop-blur-xl border border-white/30 rounded-3xl shadow-lg overflow-hidden">

            <div class="grid lg:grid-cols-3 gap-0">

                {{-- FOTO --}}
                <div class="p-8 border-b lg:border-b-0 lg:border-r border-slate-200">

                    @if ($lahan->gambar)
                        <img src="{{ asset('storage/' . $lahan->gambar) }}"
                            class="w-full h-[350px] object-cover rounded-3xl shadow-md border border-slate-200">
                    @else
                        <div
                            class="w-full h-[350px] rounded-3xl bg-slate-100 border border-slate-200 flex items-center justify-center">

                            <div class="text-center">

                                <div class="text-6xl mb-3">
                                    🌾
                                </div>

                                <p class="text-slate-500">
                                    Tidak Ada Gambar
                                </p>

                            </div>

                        </div>
                    @endif

                </div>

                {{-- DETAIL --}}
                <div class="lg:col-span-2 p-8">

                    <div class="mb-8">

                        <p class="text-sm text-slate-500 mb-2">
                            Nama Lahan
                        </p>

                        <h3 class="text-3xl font-bold text-green-700">
                            {{ $lahan->nama_lahan }}
                        </h3>

                    </div>

                    {{-- INFO CARDS --}}
                    <div class="grid md:grid-cols-2 gap-5 mb-8">

                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5">

                            <p class="text-xs uppercase tracking-wider text-slate-500 mb-2">
                                Unit Usaha
                            </p>

                            <p class="font-semibold text-slate-800">
                                {{ $lahan->unitUsaha->nama_usaha ?? '-' }}
                            </p>

                        </div>

                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5">

                            <p class="text-xs uppercase tracking-wider text-slate-500 mb-2">
                                Luas Lahan
                            </p>

                            <p class="font-bold text-green-700 text-lg">
                                {{ number_format($lahan->luas, 2) }}
                                {{ $lahan->satuan_luas }}
                            </p>

                        </div>

                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5">

                            <p class="text-xs uppercase tracking-wider text-slate-500 mb-2">
                                Lokasi
                            </p>

                            <p class="font-medium text-slate-800">
                                {{ $lahan->lokasi ?? '-' }}
                            </p>

                        </div>

                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5">

                            <p class="text-xs uppercase tracking-wider text-slate-500 mb-2">
                                Status
                            </p>

                            @if ($lahan->status == 'Milik Sendiri')
                                <span
                                    class="inline-flex px-4 py-2 rounded-full bg-green-100 text-green-700 text-sm font-medium">
                                    ✓ Milik Sendiri
                                </span>
                            @elseif ($lahan->status == 'Sewa')
                                <span
                                    class="inline-flex px-4 py-2 rounded-full bg-amber-100 text-amber-700 text-sm font-medium">
                                    ⏳ Sewa
                                </span>
                            @else
                                <span
                                    class="inline-flex px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-medium">
                                    🤝 Kerjasama
                                </span>
                            @endif

                        </div>

                    </div>

                    {{-- INFORMASI TAMBAHAN --}}
                    <div class="border border-slate-200 rounded-2xl p-6 bg-gradient-to-r from-green-50 to-emerald-50">

                        <h4 class="font-semibold text-slate-900 mb-4">
                            Informasi Tambahan
                        </h4>

                        <div class="grid md:grid-cols-2 gap-4">

                            <div>

                                <p class="text-sm text-slate-500">
                                    ID Unit Usaha
                                </p>

                                <p class="font-semibold text-slate-800">
                                    {{ $lahan->unit_usaha_id }}
                                </p>

                            </div>

                            <div>

                                <p class="text-sm text-slate-500">
                                    Dibuat Pada
                                </p>

                                <p class="font-semibold text-slate-800">
                                    {{ $lahan->created_at->format('d M Y H:i') }}
                                </p>

                            </div>

                            <div>

                                <p class="text-sm text-slate-500">
                                    Terakhir Diupdate
                                </p>

                                <p class="font-semibold text-slate-800">
                                    {{ $lahan->updated_at->format('d M Y H:i') }}
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
