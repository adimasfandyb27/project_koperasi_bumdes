<x-app-layout>

    <x-slot name="header">

        <div
            class="mt-16 relative overflow-hidden rounded-3xl bg-gradient-to-r from-lime-700 via-green-700 to-emerald-700 p-8 shadow-xl">

            <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -mr-20 -mt-20"></div>

            <div class="absolute bottom-0 left-0 w-56 h-56 bg-black/5 rounded-full -ml-20 -mb-20"></div>

            <div class="relative">

                <div
                    class="inline-flex items-center px-3 py-1 rounded-full bg-white/20 text-white text-xs font-medium mb-3">

                    LAND MANAGEMENT

                </div>

                <h2 class="text-3xl font-bold text-white">
                    Tambah Lahan Koperasi
                </h2>

                <p class="text-green-100 mt-2">
                    Tambahkan data lahan baru ke dalam sistem koperasi
                </p>

            </div>

        </div>

    </x-slot>

    <div class="p-6">

        <div class="bg-white/80 backdrop-blur-xl border border-white/30 rounded-3xl shadow-sm overflow-hidden">

            {{-- HEADER FORM --}}
            <div class="px-8 py-6 border-b border-slate-200 bg-gradient-to-r from-green-50 to-lime-50">

                <h3 class="text-lg font-semibold text-slate-900">
                    Informasi Lahan
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Lengkapi seluruh informasi lahan koperasi
                </p>

            </div>

            <form action="{{ route('lahan.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="p-8">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        {{-- UNIT USAHA --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Unit Usaha
                            </label>

                            <select name="unit_usaha_id"
                                class="w-full rounded-2xl border-slate-300 focus:border-green-500 focus:ring-green-100">

                                <option value="">
                                    -- Pilih Unit Usaha --
                                </option>

                                @foreach ($unitUsaha as $usaha)
                                    <option value="{{ $usaha->id }}"
                                        {{ old('unit_usaha_id') == $usaha->id ? 'selected' : '' }}>

                                        {{ $usaha->kode }}
                                        -
                                        {{ $usaha->nama_usaha }}

                                    </option>
                                @endforeach

                            </select>

                            @error('unit_usaha_id')
                                <small class="text-red-500">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        {{-- NAMA LAHAN --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Nama Lahan
                            </label>

                            <input type="text" name="nama_lahan" value="{{ old('nama_lahan') }}"
                                placeholder="Contoh: Lahan Sawah Utara"
                                class="w-full rounded-2xl border-slate-300 focus:border-green-500 focus:ring-green-100">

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

                            <input type="number" step="0.01" name="luas" value="{{ old('luas') }}"
                                placeholder="Contoh: 2.5"
                                class="w-full rounded-2xl border-slate-300 focus:border-green-500 focus:ring-green-100">

                            @error('luas')
                                <small class="text-red-500">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        {{-- SATUAN --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Satuan Luas
                            </label>

                            <select name="satuan_luas"
                                class="w-full rounded-2xl border-slate-300 focus:border-green-500 focus:ring-green-100">

                                <option value="Ha" {{ old('satuan_luas') == 'Ha' ? 'selected' : '' }}>
                                    Hektar (Ha)
                                </option>

                                <option value="m2" {{ old('satuan_luas') == 'm2' ? 'selected' : '' }}>
                                    Meter Persegi (m²)
                                </option>

                            </select>

                            @error('satuan_luas')
                                <small class="text-red-500">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        {{-- LOKASI --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Lokasi
                            </label>

                            <input type="text" name="lokasi" value="{{ old('lokasi') }}"
                                placeholder="Contoh: Desa Sukamaju"
                                class="w-full rounded-2xl border-slate-300 focus:border-green-500 focus:ring-green-100">

                            @error('lokasi')
                                <small class="text-red-500">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        {{-- STATUS --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Status Kepemilikan
                            </label>

                            <select name="status"
                                class="w-full rounded-2xl border-slate-300 focus:border-green-500 focus:ring-green-100">

                                <option value="">
                                    -- Pilih Status --
                                </option>

                                <option value="Milik Sendiri">
                                    Milik Sendiri
                                </option>

                                <option value="Sewa">
                                    Sewa
                                </option>

                                <option value="Kerjasama">
                                    Kerjasama
                                </option>

                            </select>

                            @error('status')
                                <small class="text-red-500">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        {{-- GAMBAR --}}
                        <div class="md:col-span-2">

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Gambar Lahan
                            </label>

                            <input type="file" name="gambar" accept="image/*"
                                class="w-full rounded-2xl border-slate-300 file:mr-4 file:rounded-xl file:border-0 file:bg-green-50 file:px-4 file:py-2 file:text-green-700 hover:file:bg-green-100">

                            @error('gambar')
                                <small class="text-red-500">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                    </div>

                </div>

                {{-- FOOTER --}}
                <div class="px-8 py-6 border-t border-slate-200 bg-slate-50 flex justify-end gap-3">

                    <a href="{{ route('lahan.index') }}"
                        class="px-6 py-3 rounded-2xl border border-slate-300 text-slate-700 hover:bg-slate-100 transition">

                        Batal

                    </a>

                    <button type="submit"
                        class="px-6 py-3 rounded-2xl bg-gradient-to-r from-lime-700 via-green-700 to-emerald-700 text-white font-medium shadow-lg hover:scale-105 transition">

                        Simpan Lahan

                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>
