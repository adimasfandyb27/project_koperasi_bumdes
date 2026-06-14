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
                        Edit Data Lahan
                    </h2>

                    <p class="text-green-100 mt-2">
                        Perbarui informasi lahan koperasi secara terpusat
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

        <div
            class="bg-white/80 backdrop-blur-xl border border-white/30 rounded-3xl shadow-lg overflow-hidden">

            {{-- HEADER FORM --}}
            <div class="px-8 py-6 border-b border-slate-200 bg-slate-50">

                <h3 class="text-xl font-semibold text-slate-900">
                    Form Edit Lahan
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Lengkapi informasi lahan yang akan diperbarui
                </p>

            </div>

            <form action="{{ route('lahan.update', $lahan->id) }}"
                method="POST"
                enctype="multipart/form-data"
                class="p-8">

                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    {{-- UNIT USAHA --}}
                    <div>

                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Unit Usaha
                        </label>

                        <select name="unit_usaha_id"
                            class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-green-500 focus:ring-4 focus:ring-green-100">

                            <option value="">
                                -- Pilih Unit Usaha --
                            </option>

                            @foreach ($unitUsaha as $usaha)
                                <option value="{{ $usaha->id }}"
                                    {{ $lahan->unit_usaha_id == $usaha->id ? 'selected' : '' }}>

                                    {{ $usaha->kode }} -
                                    {{ $usaha->nama_usaha }}

                                </option>
                            @endforeach

                        </select>

                    </div>

                    {{-- NAMA LAHAN --}}
                    <div>

                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Nama Lahan
                        </label>

                        <input type="text"
                            name="nama_lahan"
                            value="{{ old('nama_lahan', $lahan->nama_lahan) }}"
                            class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-green-500 focus:ring-4 focus:ring-green-100">

                        @error('nama_lahan')
                            <small class="text-red-500">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    {{-- LUAS --}}
                    <div>

                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Luas Lahan
                        </label>

                        <input type="number"
                            step="0.01"
                            name="luas"
                            value="{{ old('luas', $lahan->luas) }}"
                            class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-green-500 focus:ring-4 focus:ring-green-100">

                    </div>

                    {{-- SATUAN --}}
                    <div>

                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Satuan Luas
                        </label>

                        <select name="satuan_luas"
                            class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-green-500 focus:ring-4 focus:ring-green-100">

                            <option value="Ha"
                                {{ $lahan->satuan_luas == 'Ha' ? 'selected' : '' }}>
                                Hektar (Ha)
                            </option>

                            <option value="m2"
                                {{ $lahan->satuan_luas == 'm2' ? 'selected' : '' }}>
                                Meter Persegi (m²)
                            </option>

                        </select>

                    </div>

                    {{-- LOKASI --}}
                    <div>

                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Lokasi
                        </label>

                        <input type="text"
                            name="lokasi"
                            value="{{ old('lokasi', $lahan->lokasi) }}"
                            class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-green-500 focus:ring-4 focus:ring-green-100">

                    </div>

                    {{-- STATUS --}}
                    <div>

                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Status Kepemilikan
                        </label>

                        <select name="status"
                            class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-green-500 focus:ring-4 focus:ring-green-100">

                            <option value="Milik Sendiri"
                                {{ $lahan->status == 'Milik Sendiri' ? 'selected' : '' }}>
                                Milik Sendiri
                            </option>

                            <option value="Sewa"
                                {{ $lahan->status == 'Sewa' ? 'selected' : '' }}>
                                Sewa
                            </option>

                            <option value="Kerjasama"
                                {{ $lahan->status == 'Kerjasama' ? 'selected' : '' }}>
                                Kerjasama
                            </option>

                        </select>

                    </div>

                    {{-- GAMBAR --}}
                    <div class="md:col-span-2">

                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Gambar Lahan
                        </label>

                        <input type="file"
                            name="gambar"
                            class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-green-500 focus:ring-4 focus:ring-green-100">

                        @error('gambar')
                            <small class="text-red-500">
                                {{ $message }}
                            </small>
                        @enderror

                        @if ($lahan->gambar)

                            <div
                                class="mt-5 p-4 bg-slate-50 border border-slate-200 rounded-2xl">

                                <p class="text-sm font-medium text-slate-600 mb-3">
                                    Gambar Saat Ini
                                </p>

                                <img src="{{ asset('storage/' . $lahan->gambar) }}"
                                    class="w-40 h-40 object-cover rounded-2xl border border-slate-200 shadow-sm">

                            </div>

                        @endif

                    </div>

                </div>

                {{-- BUTTON --}}
                <div class="flex justify-end gap-3 mt-10 pt-6 border-t border-slate-200">

                    <a href="{{ route('lahan.index') }}"
                        class="px-6 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium transition">

                        Batal

                    </a>

                    <button type="submit"
                        class="px-6 py-3 rounded-2xl bg-gradient-to-r from-lime-700 via-green-700 to-emerald-700 text-white font-medium shadow-lg hover:shadow-xl hover:scale-105 transition">

                        Update Lahan

                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>
