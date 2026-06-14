<x-app-layout>

    <x-slot name="header">
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-800">
                Tambah Produksi
            </h2>

            <p class="text-sm text-gray-500">
                Input data produksi unit usaha
            </p>
        </div>
    </x-slot>

    <div class="p-6">

        <div class="bg-white rounded-2xl shadow p-6">

            <form action="{{ route('production.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Unit Usaha -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Unit Usaha
                        </label>

                        <select name="unit_usaha_id" class="w-full border rounded-xl px-4 py-3" required>
                            <option value="">-- Pilih Unit Usaha --</option>

                            @foreach ($unitUsaha as $usaha)
                                <option value="{{ $usaha->id }}">
                                    {{ $usaha->kode }} - {{ $usaha->nama_usaha }}
                                </option>
                            @endforeach

                        </select>

                        @error('unit_usaha_id')
                            <small class="text-red-500">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Produk -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Produk
                        </label>

                        <select name="product_id" class="w-full border rounded-xl px-4 py-3" required>
                            <option value="">-- Pilih Produk --</option>

                            @foreach ($products as $product)
                                <option value="{{ $product->id }}">
                                    {{ $product->kode_produk ?? '-' }} - {{ $product->nama_produk }}
                                </option>
                            @endforeach

                        </select>

                        @error('product_id')
                            <small class="text-red-500">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Tanggal -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Tanggal Produksi
                        </label>

                        <input type="date" name="tanggal"
                            class="w-full border rounded-xl px-4 py-3"
                            value="{{ old('tanggal') }}"
                            required>

                        @error('tanggal')
                            <small class="text-red-500">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Jumlah -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Jumlah Produksi
                        </label>

                        <input type="number" step="0.01" name="jumlah"
                            class="w-full border rounded-xl px-4 py-3"
                            value="{{ old('jumlah') }}"
                            placeholder="0"
                            required>

                        @error('jumlah')
                            <small class="text-red-500">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Satuan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Satuan
                        </label>

                        <select name="satuan" class="w-full border rounded-xl px-4 py-3" required>
                            <option value="Kg">Kg</option>
                            <option value="Pcs">Pcs</option>
                            <option value="Liter">Liter</option>
                            <option value="Ekor">Ekor</option>
                            <option value="Karung">Karung</option>
                        </select>

                        @error('satuan')
                            <small class="text-red-500">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Keterangan -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Keterangan
                        </label>

                        <textarea name="keterangan"
                            class="w-full border rounded-xl px-4 py-3"
                            rows="3"
                            placeholder="Opsional...">{{ old('keterangan') }}</textarea>

                        @error('keterangan')
                            <small class="text-red-500">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <div class="flex justify-end mt-8 gap-3">

                    <a href="{{ route('production.index') }}"
                        class="px-5 py-3 bg-gray-200 rounded-xl">
                        Batal
                    </a>

                    <button type="submit"
                        class="px-6 py-3 bg-blue-700 hover:bg-blue-800 text-white rounded-xl">
                        Simpan Produksi
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>
