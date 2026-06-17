<x-app-layout>

    <x-slot name="header">

        <div
            class="mt-16 relative overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-600 via-indigo-700 to-blue-700 p-8  shadow-xl p-8 shadow-xl">

            <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -mr-20 -mt-20"></div>

            <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                <div>

                    <div
                        class="inline-flex items-center px-3 py-1 rounded-full bg-white/20 text-white text-xs font-medium mb-3">

                        PRODUCT MANAGEMENT

                    </div>

                    <h2 class="text-3xl font-bold text-white">
                        Tambah Produk
                    </h2>

                    <p class="text-emerald-100 mt-2">
                        Tambahkan produk baru ke dalam sistem koperasi
                    </p>

                </div>

                <a href="{{ route('product.index') }}"
                    class="inline-flex items-center gap-2 bg-white text-indigo-700 px-6 py-3 rounded-2xl font-medium shadow-lg hover:scale-105 transition">

                    ← Kembali

                </a>

            </div>

        </div>

    </x-slot>

    <div class="p-6">

        <div
            class="max-w-6xl mx-auto bg-white/90 backdrop-blur-xl border border-slate-200 rounded-3xl shadow-xl overflow-hidden">

            {{-- Error Validation --}}
            @if ($errors->any())
                <div class="mx-6 mt-6 rounded-2xl border border-red-200 bg-red-50 p-5">

                    <div class="flex gap-3">

                        <div class="text-red-600 text-xl">
                            ⚠️
                        </div>

                        <div>

                            <h4 class="font-semibold text-red-700">
                                Validasi Gagal
                            </h4>

                            <ul class="mt-2 text-sm text-red-600 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>

                        </div>

                    </div>

                </div>
            @endif

            <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data" class="p-8">

                @csrf

                {{-- Header Form --}}
                <div class="mb-8">

                    <h3 class="text-xl font-bold text-slate-900">
                        Informasi Produk
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Lengkapi data produk dengan benar
                    </p>

                </div>

                <div class="border border-slate-200 rounded-3xl p-6 bg-slate-50/50">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        {{-- Unit Usaha --}}
                        <div>

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Unit Usaha
                            </label>

                            <select name="unit_usaha_id" id="unit_usaha_id" required
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3
                                    focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition">

                                <option value="">
                                    -- Pilih Unit Usaha --
                                </option>

                                @foreach ($unitUsaha as $usaha)
                                    <option value="{{ $usaha->id }}" data-kode="{{ $usaha->kode }}"
                                        {{ old('unit_usaha_id') == $usaha->id ? 'selected' : '' }}>

                                        {{ $usaha->kode }} - {{ $usaha->nama_usaha }}

                                    </option>
                                @endforeach

                            </select>

                            @error('unit_usaha_id')
                                <p class="text-red-500 text-sm mt-1">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        {{-- Preview Kode --}}
                        <div>

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Kode Produk
                            </label>

                            <input type="text" id="preview_kode_produk" readonly value="-"
                                class="w-full rounded-2xl border border-slate-300 bg-slate-100 px-4 py-3 font-medium text-slate-700">

                            <p class="text-xs text-slate-500 mt-2">
                                Kode akan dibuat otomatis berdasarkan unit usaha.
                            </p>

                        </div>

                        {{-- Nama Produk --}}
                        <div>

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Nama Produk
                            </label>

                            <input type="text" name="nama_produk" value="{{ old('nama_produk') }}"
                                placeholder="Masukkan nama produk"
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3
                                    focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition">

                            @error('nama_produk')
                                <p class="text-red-500 text-sm mt-1">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        {{-- Kategori --}}
                        <div>

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Kategori
                            </label>

                            <input type="text" name="kategori" value="{{ old('kategori') }}"
                                placeholder="Contoh: Pangan"
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3
                                    focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition">

                        </div>

                        {{-- Satuan --}}
                        <div>

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Satuan
                            </label>

                            <select name="satuan"
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3
                                    focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition">

                                <option value="Kg">Kg</option>
                                <option value="Pcs">Pcs</option>
                                <option value="Liter">Liter</option>
                                <option value="Karung">Karung</option>
                                <option value="Ekor">Ekor</option>

                            </select>

                        </div>

                        {{-- Harga Beli --}}
                        <div>

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Harga Beli
                            </label>

                            <input type="text" id="harga_beli" placeholder="0"
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3">

                            <input type="hidden" name="harga_beli" id="harga_beli_raw"
                                value="{{ old('harga_beli') }}">

                        </div>

                        {{-- Harga Jual --}}
                        <div>

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Harga Jual
                            </label>

                            <input type="text" id="harga_jual" placeholder="0"
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3">

                            <input type="hidden" name="harga_jual" id="harga_jual_raw"
                                value="{{ old('harga_jual') }}">

                        </div>

                        {{-- Stok --}}
                        <div>

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Stok Awal
                            </label>

                            <input type="number" name="stok" value="{{ old('stok') }}" placeholder="0"
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3
                                    focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition">

                        </div>

                        {{-- Upload Gambar --}}
                        <div>

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Gambar Produk
                            </label>

                            <input type="file" name="gambar"
                                class="w-full rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-3">

                            <p class="text-xs text-slate-500 mt-2">
                                Format JPG, PNG, WEBP
                            </p>

                        </div>

                    </div>

                </div>

                {{-- Sticky Footer --}}
                <div class="sticky bottom-0 bg-white border-t border-slate-200 p-6 mt-10 flex justify-end gap-3">

                    <a href="{{ route('product.index') }}"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl
               border border-slate-300
               text-slate-700 font-medium
               hover:bg-slate-100
               transition-all duration-300">

                        Batal

                    </a>

                    <button type="submit"
                        class="inline-flex items-center gap-2 px-8 py-3 rounded-2xl
               bg-gradient-to-r from-indigo-600  to-blue-700
               hover:from-indigo-700 hover:to-blue-700
               text-white font-semibold
               shadow-lg shadow-indigo-500/20
               hover:shadow-xl hover:shadow-indigo-500/30
               transition-all duration-300">

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 13l4 4L19 7" />
                        </svg>

                        Simpan Produk

                    </button>

                </div>

            </form>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const unitUsaha = document.getElementById('unit_usaha_id');
            const previewKode = document.getElementById('preview_kode_produk');

            function updatePreview() {

                const selected =
                    unitUsaha.options[unitUsaha.selectedIndex];

                if (selected && selected.dataset.kode) {
                    previewKode.value =
                        selected.dataset.kode + '-XXX';
                } else {
                    previewKode.value = '-';
                }

            }

            updatePreview();

            unitUsaha.addEventListener(
                'change',
                updatePreview
            );

        });
    </script>
    <script type="module">
        document.addEventListener('DOMContentLoaded', function() {

            const hargaBeli = new Cleave('#harga_beli', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand',
                delimiter: '.',
                numeralDecimalMark: ','
            });

            const hargaJual = new Cleave('#harga_jual', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand',
                delimiter: '.',
                numeralDecimalMark: ','
            });

            document.getElementById('harga_beli')
                .addEventListener('input', function() {
                    document.getElementById('harga_beli_raw').value =
                        hargaBeli.getRawValue();
                });

            document.getElementById('harga_jual')
                .addEventListener('input', function() {
                    document.getElementById('harga_jual_raw').value =
                        hargaJual.getRawValue();
                });

        });
    </script>

</x-app-layout>
