<x-app-layout>

    <x-slot name="header">

        <div
            class="mt-16 relative overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-600 via-indigo-700 to-blue-700 p-8 shadow-xl">

            <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -mr-20 -mt-20"></div>

            <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                <div>
                    <h2 class="text-3xl font-bold text-white">
                        Edit Produk
                    </h2>

                    <p class="text-emerald-100 mt-2">
                        Perbarui informasi produk yang tersimpan di sistem
                    </p>
                </div>

                <a href="{{ route('product.index') }}"
                    class="inline-flex items-center gap-2 bg-white text-indigo-700 px-5 py-3 rounded-2xl font-medium shadow-lg hover:scale-105 transition">

                    ← Kembali

                </a>

            </div>

        </div>

    </x-slot>

    <div class="p-6">

        <div class="bg-white/90 backdrop-blur-xl border border-slate-200 rounded-3xl shadow-xl overflow-hidden">

            {{-- HEADER FORM --}}
            <div class="px-8 py-6 border-b border-slate-200">

                <h3 class="text-xl font-bold text-slate-900">
                    Form Edit Produk
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Lengkapi informasi produk dengan benar
                </p>

            </div>

            {{-- ERROR --}}
            @if ($errors->any())
                <div class="mx-8 mt-6 rounded-2xl border border-red-200 bg-red-50 p-5">

                    <div class="flex gap-3">

                        <div class="text-red-500 text-xl">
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

            <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data"
                class="p-8">

                @csrf
                @method('PUT')

                {{-- INFORMASI PRODUK --}}
                <div class="mb-8">

                    <h4 class="font-semibold text-slate-900 text-lg">
                        Informasi Produk
                    </h4>

                    <p class="text-sm text-slate-500">
                        Data utama produk
                    </p>

                </div>

                <div class="grid md:grid-cols-2 gap-6">

                    {{-- UNIT USAHA --}}
                    <div>

                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Unit Usaha
                        </label>

                        <select name="unit_usaha_id"
                            class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3
                            focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100">

                            @foreach ($unitUsahas as $usaha)
                                <option value="{{ $usaha->id }}"
                                    {{ $product->unit_usaha_id == $usaha->id ? 'selected' : '' }}>
                                    {{ $usaha->kode }} - {{ $usaha->nama_usaha }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                    {{-- KODE PRODUK --}}
                    <div>

                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Kode Produk
                        </label>

                        <input type="text" value="{{ $product->kode_produk }}" readonly
                            class="w-full rounded-2xl border border-slate-300 bg-slate-100 px-4 py-3 text-slate-600">

                    </div>

                    {{-- NAMA PRODUK --}}
                    <div>

                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Nama Produk
                        </label>

                        <input type="text" name="nama_produk" value="{{ old('nama_produk', $product->nama_produk) }}"
                            class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3
                            focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100">

                        @error('nama_produk')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror

                    </div>

                    {{-- KATEGORI --}}
                    <div>

                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Kategori
                        </label>

                        <input type="text" name="kategori" value="{{ old('kategori', $product->kategori) }}"
                            class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3
                            focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100">

                        @error('kategori')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror

                    </div>

                    {{-- SATUAN --}}
                    <div>

                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Satuan
                        </label>

                        <select name="satuan"
                            class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3
                            focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100">

                            <option value="Kg" {{ $product->satuan == 'Kg' ? 'selected' : '' }}>Kg</option>
                            <option value="Pcs" {{ $product->satuan == 'Pcs' ? 'selected' : '' }}>Pcs</option>
                            <option value="Liter" {{ $product->satuan == 'Liter' ? 'selected' : '' }}>Liter</option>
                            <option value="Karung" {{ $product->satuan == 'Karung' ? 'selected' : '' }}>Karung</option>
                            <option value="Ekor" {{ $product->satuan == 'Ekor' ? 'selected' : '' }}>Ekor</option>

                        </select>

                    </div>

                    {{-- STOK --}}
                    <div>

                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Stok
                        </label>

                        <input type="number" name="stok" value="{{ old('stok', $product->stok) }}"
                            class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3
                            focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100">

                    </div>

                </div>

                {{-- HARGA --}}
                <div class="mt-10 border-t border-slate-200 pt-8">

                    <h4 class="font-semibold text-slate-900 text-lg">
                        Harga Produk
                    </h4>

                    <p class="text-sm text-slate-500">
                        Informasi harga beli dan jual
                    </p>

                </div>

                <div class="grid md:grid-cols-2 gap-6 mt-6">

                    <div>

                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Harga Beli
                        </label>

                        <input type="text" id="harga_beli_display"
                            value="{{ old('harga_beli', number_format($product->harga_beli, 0, ',', '.')) }}"
                            class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3
    focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100">

                        <input type="hidden" name="harga_beli" id="harga_beli"
                            value="{{ old('harga_beli', $product->harga_beli) }}">

                    </div>

                    <div>

                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Harga Jual
                        </label>

                        <input type="text" id="harga_jual_display"
                            value="{{ old('harga_jual', number_format($product->harga_jual, 0, ',', '.')) }}"
                            class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3
    focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100">

                        <input type="hidden" name="harga_jual" id="harga_jual"
                            value="{{ old('harga_jual', $product->harga_jual) }}">

                    </div>

                </div>

                {{-- GAMBAR --}}
                <div class="mt-10 border-t border-slate-200 pt-8">

                    <h4 class="font-semibold text-slate-900 text-lg">
                        Gambar Produk
                    </h4>

                    <p class="text-sm text-slate-500">
                        Upload gambar baru jika diperlukan
                    </p>

                </div>

                <div class="grid md:grid-cols-2 gap-6 mt-6">

                    <div>

                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Upload Gambar
                        </label>

                        <input type="file" name="gambar"
                            class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3
                            focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100">

                    </div>

                    <div>

                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Gambar Saat Ini
                        </label>

                        @if ($product->gambar)
                            <div class="w-40 h-40 rounded-2xl overflow-hidden border border-slate-200 shadow-sm">

                                <img src="{{ asset('storage/' . $product->gambar) }}"
                                    class="w-full h-full object-cover">

                            </div>
                        @else
                            <div
                                class="w-40 h-40 rounded-2xl border border-dashed border-slate-300 flex items-center justify-center text-slate-400">

                                Tidak Ada Gambar

                            </div>
                        @endif

                    </div>

                </div>

                {{-- FOOTER --}}
                <div class="sticky bottom-0 bg-white border-t border-slate-200 p-6 mt-10 flex justify-end gap-3">

                    <a href="{{ route('product.index') }}"
                        class="px-6 py-3 rounded-2xl border border-slate-300 text-slate-700 hover:bg-slate-100 transition">

                        Batal

                    </a>

                    <button type="submit"
                        class="px-8 py-3 rounded-2xl bg-gradient-to-r from-indigo-600  to-blue-700
                        hover:from-indigo-700 hover:to-blue-700
                        text-white font-medium shadow-lg transition">

                        Update Produk

                    </button>

                </div>

            </form>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const hargaBeli = new Cleave('#harga_beli_display', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand',
                delimiter: '.',
                numeralDecimalMark: ','
            });

            const hargaJual = new Cleave('#harga_jual_display', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand',
                delimiter: '.',
                numeralDecimalMark: ','
            });

            // Set nilai awal hidden input
            document.getElementById('harga_beli').value =
                hargaBeli.getRawValue();

            document.getElementById('harga_jual').value =
                hargaJual.getRawValue();

            // Update saat user mengetik
            document.getElementById('harga_beli_display')
                .addEventListener('input', function() {
                    document.getElementById('harga_beli').value =
                        hargaBeli.getRawValue();
                });

            document.getElementById('harga_jual_display')
                .addEventListener('input', function() {
                    document.getElementById('harga_jual').value =
                        hargaJual.getRawValue();
                });

        });
    </script>

</x-app-layout>
