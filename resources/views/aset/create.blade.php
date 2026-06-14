<x-app-layout>

    <x-slot name="header">
        <div
            class="mt-16 relative overflow-hidden rounded-3xl bg-gradient-to-r from-amber-600 via-orange-600 to-yellow-500 p-8 shadow-xl">

            ```
            <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -mr-20 -mt-20"></div>
            <div class="absolute bottom-0 left-0 w-56 h-56 bg-white/5 rounded-full -ml-16 -mb-16"></div>

            <div class="relative">

                <div
                    class="inline-flex items-center px-3 py-1 rounded-full bg-white/20 text-white text-xs font-medium mb-3">

                    ASSET MANAGEMENT

                </div>

                <h2 class="text-3xl font-bold text-white">
                    Tambah Aset Koperasi
                </h2>

                <p class="text-amber-100 mt-2">
                    Tambahkan aset baru untuk mendukung pengelolaan kekayaan koperasi
                </p>

            </div>

        </div>
        ```

    </x-slot>

    <div class="p-6">

        ```
        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-red-700">

                <div class="font-semibold mb-2">
                    Terjadi kesalahan:
                </div>

                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        <form action="{{ route('aset.store') }}" method="POST" enctype="multipart/form-data">

            @csrf

            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">

                {{-- FORM HEADER --}}
                <div class="px-8 py-6 border-b border-slate-200 bg-gradient-to-r from-amber-50 to-orange-50">

                    <h3 class="text-lg font-semibold text-slate-900">
                        Informasi Aset
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Lengkapi seluruh informasi aset koperasi
                    </p>

                </div>

                {{-- FORM BODY --}}
                <div class="p-8">

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                        {{-- UNIT USAHA --}}
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Unit Usaha
                            </label>

                            <select name="unit_usaha_id" id="unit_usaha_id"
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 focus:border-amber-500 focus:ring-4 focus:ring-amber-100">

                                <option value="">
                                    -- Pilih Unit Usaha --
                                </option>

                                @foreach ($unitUsaha as $usaha)
                                    <option value="{{ $usaha->id }}" data-kode="{{ $usaha->kode }}"
                                        {{ old('unit_usaha_id') == $usaha->id ? 'selected' : '' }}>

                                        {{ $usaha->kode }}
                                        -
                                        {{ $usaha->nama_usaha }}

                                    </option>
                                @endforeach

                            </select>

                            @error('unit_usaha_id')
                                <p class="text-red-500 text-sm mt-2">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- KODE ASET --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Preview Kode Aset
                            </label>

                            <input type="text" id="preview_kode_aset" readonly
                                class="w-full rounded-2xl border border-amber-200 bg-amber-50 text-amber-700 font-semibold px-4 py-3">

                            <p class="text-xs text-slate-500 mt-2">
                                Kode aset dibuat otomatis saat data disimpan.
                            </p>

                        </div>

                        {{-- NAMA ASET --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Nama Aset
                            </label>

                            <input type="text" name="nama_aset" value="{{ old('nama_aset') }}"
                                placeholder="Masukkan nama aset"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-amber-500 focus:ring-4 focus:ring-amber-100">

                            @error('nama_aset')
                                <p class="text-red-500 text-sm mt-2">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        {{-- KATEGORI --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Kategori Aset
                            </label>

                            <select name="kategori"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-amber-500 focus:ring-4 focus:ring-amber-100">

                                <option value="">-- Pilih Kategori --</option>
                                <option value="Tanah">Tanah</option>
                                <option value="Bangunan">Bangunan</option>
                                <option value="Kendaraan">Kendaraan</option>
                                <option value="Mesin">Mesin</option>
                                <option value="Peralatan">Peralatan</option>
                                <option value="Inventaris">Inventaris</option>

                            </select>

                        </div>

                        {{-- NILAI --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Nilai Perolehan
                            </label>

                            <input type="number" step="0.01" name="nilai_perolehan"
                                value="{{ old('nilai_perolehan') }}" placeholder="0"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-amber-500 focus:ring-4 focus:ring-amber-100">

                        </div>

                        {{-- TANGGAL --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Tanggal Perolehan
                            </label>

                            <input type="date" name="tanggal_perolehan" value="{{ old('tanggal_perolehan') }}"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-amber-500 focus:ring-4 focus:ring-amber-100">

                        </div>

                        {{-- KONDISI --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Kondisi Aset
                            </label>

                            <select name="kondisi"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-amber-500 focus:ring-4 focus:ring-amber-100">

                                <option value="">-- Pilih Kondisi --</option>
                                <option value="Baik">Baik</option>
                                <option value="Rusak Ringan">Rusak Ringan</option>
                                <option value="Rusak Sedang">Rusak Sedang</option>
                                <option value="Rusak Berat">Rusak Berat</option>

                            </select>

                        </div>

                        {{-- LOKASI --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Lokasi Aset
                            </label>

                            <input type="text" name="lokasi" value="{{ old('lokasi') }}"
                                placeholder="Contoh: Gudang Utama"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-amber-500 focus:ring-4 focus:ring-amber-100">

                        </div>

                        {{-- GAMBAR --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Gambar Aset
                            </label>

                            <input type="file" name="gambar" accept="image/*"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3 bg-white">

                        </div>

                    </div>

                </div>

                {{-- ACTION BAR --}}
                <div class="sticky bottom-0 bg-white border-t border-slate-200 px-8 py-5 flex justify-end gap-3">

                    <a href="{{ route('aset.index') }}"
                        class="px-6 py-3 rounded-2xl border border-slate-300 text-slate-700 hover:bg-slate-100 transition">

                        Batal

                    </a>

                    <button type="submit"
                        class="px-8 py-3 rounded-2xl bg-amber-600 hover:bg-amber-700 text-white font-medium shadow-lg transition">

                        Simpan Aset

                    </button>

                </div>

            </div>

        </form>
        ```

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const unitUsaha = document.getElementById('unit_usaha_id');
            const previewKode = document.getElementById('preview_kode_aset');

            function updatePreview() {

                const selected = unitUsaha.options[unitUsaha.selectedIndex];

                if (selected && selected.dataset.kode) {
                    previewKode.value = 'AST-' + selected.dataset.kode + '-XXXX';
                } else {
                    previewKode.value = '-';
                }

            }

            updatePreview();
            unitUsaha.addEventListener('change', updatePreview);

        });
    </script>

</x-app-layout>
