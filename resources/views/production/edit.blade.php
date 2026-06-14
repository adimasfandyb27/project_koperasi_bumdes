<x-app-layout>

    <x-slot name="header">
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-800">
                Edit Production
            </h2>

            <p class="text-sm text-gray-500">
                Update data produksi
            </p>
        </div>
    </x-slot>

    <div class="p-6">

        <div class="bg-white rounded-2xl shadow p-6">

            <form action="{{ route('production.update', $production->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Unit Usaha -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Unit Usaha
                        </label>

                        <select name="unit_usaha_id" class="w-full border rounded-xl px-4 py-3" required>
                            @foreach ($unitUsaha as $usaha)
                                <option value="{{ $usaha->id }}"
                                    {{ $production->unit_usaha_id == $usaha->id ? 'selected' : '' }}>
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
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}"
                                    {{ $production->product_id == $product->id ? 'selected' : '' }}>
                                    {{ $product->nama_produk }}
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

                        <input type="date" name="tanggal" value="{{ old('tanggal', $production->tanggal) }}"
                            class="w-full border rounded-xl px-4 py-3" required>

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
                            value="{{ old('jumlah', $production->jumlah) }}" class="w-full border rounded-xl px-4 py-3"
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

                            @php
                                $satuanList = ['Kg', 'Pcs', 'Liter', 'Ekor', 'Karung'];
                            @endphp

                            @foreach ($satuanList as $satuan)
                                <option value="{{ $satuan }}"
                                    {{ $production->satuan == $satuan ? 'selected' : '' }}>
                                    {{ $satuan }}
                                </option>
                            @endforeach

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

                        <textarea name="keterangan" class="w-full border rounded-xl px-4 py-3" rows="3">{{ old('keterangan', $production->keterangan) }}</textarea>

                        @error('keterangan')
                            <small class="text-red-500">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <div class="flex justify-end gap-3 mt-8">

                    <a href="{{ route('production.index') }}" class="px-5 py-3 bg-gray-200 rounded-xl">
                        Batal
                    </a>

                    <button type="submit" class="px-5 py-3 bg-blue-700 text-white rounded-xl hover:bg-blue-800">
                        Update Production
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>
