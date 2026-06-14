<x-app-layout>

    <x-slot name="header">
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-800">
                Tambah Pembelian
            </h2>

            <p class="text-sm text-gray-500">
                Input transaksi pembelian baru
            </p>
        </div>
    </x-slot>

    <div class="p-6">

        <div class="bg-white rounded-2xl shadow p-6">

            <form action="{{ route('purchase.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Tanggal -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Tanggal Pembelian
                        </label>

                        <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}"
                            class="w-full border rounded-xl px-4 py-3" required>

                        @error('tanggal')
                            <small class="text-red-500">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Supplier -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Supplier
                        </label>

                        <select name="supplier_id" class="w-full border rounded-xl px-4 py-3" required>

                            <option value="">
                                -- Pilih Supplier --
                            </option>

                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>
                                    {{ $supplier->nama_supplier }}
                                </option>
                            @endforeach

                        </select>

                        @error('supplier_id')
                            <small class="text-red-500">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Unit Usaha -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Unit Usaha
                        </label>

                        <select name="unit_usaha_id" class="w-full border rounded-xl px-4 py-3">

                            <option value="">
                                -- Pilih Unit Usaha --
                            </option>

                            @foreach ($unitUsahas as $usaha)
                                <option value="{{ $usaha->id }}" @selected(old('unit_usaha_id') == $usaha->id)>
                                    {{ $usaha->kode }} - {{ $usaha->nama_usaha }}
                                </option>
                            @endforeach

                        </select>

                        @error('unit_usaha_id')
                            <small class="text-red-500">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Status
                        </label>

                        <select name="status" class="w-full border rounded-xl px-4 py-3" required>

                            <option value="draft">Draft</option>
                            <option value="received">Received</option>
                            <option value="cancel">Cancel</option>

                        </select>

                        @error('status')
                            <small class="text-red-500">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Subtotal -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Subtotal
                        </label>

                        <input type="number" step="0.01" name="subtotal" id="subtotal"
                            class="w-full border rounded-xl px-4 py-3 bg-gray-100" readonly>
                    </div>

                    <!-- Diskon -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Diskon
                        </label>

                        <input type="number" step="0.01" name="diskon" id="diskon"
                            value="{{ old('diskon', 0) }}" class="w-full border rounded-xl px-4 py-3">

                        @error('diskon')
                            <small class="text-red-500">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Detail Barang -->
                    <div class="md:col-span-2">

                        <div class="flex justify-between items-center mb-4">

                            <h3 class="text-lg font-semibold text-gray-800">
                                Detail Barang Pembelian
                            </h3>

                            <button type="button" id="btnTambahBarang"
                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">

                                + Tambah Barang

                            </button>

                        </div>

                        <div class="overflow-x-auto">

                            <table class="w-full border rounded-xl" id="tableBarang">

                                <thead class="bg-gray-100">

                                    <tr>
                                        <th class="p-3 text-left">Produk</th>
                                        <th class="p-3 text-center">Qty</th>
                                        <th class="p-3 text-center">Harga</th>
                                        <th class="p-3 text-center">Subtotal</th>
                                        <th class="p-3 text-center">Aksi</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    <tr>

                                        <td class="p-2">

                                            <select name="details[0][product_id]"
                                                class="w-full border rounded-lg px-3 py-2" required>

                                                <option value="">
                                                    Pilih Produk
                                                </option>

                                                @foreach ($products as $product)
                                                    <option value="{{ $product->id }}">
                                                        {{ $product->nama_produk }}
                                                    </option>
                                                @endforeach

                                            </select>

                                        </td>

                                        <td class="p-2">

                                            <input type="number" step="0.01" name="details[0][qty]"
                                                class="qty w-full border rounded-lg px-3 py-2" value="1">

                                        </td>

                                        <td class="p-2">

                                            <input type="number" step="0.01" name="details[0][harga]"
                                                class="harga w-full border rounded-lg px-3 py-2" value="0">

                                        </td>

                                        <td class="p-2">

                                            <input type="number"
                                                class="subtotal-item w-full border rounded-lg px-3 py-2 bg-gray-100"
                                                readonly>

                                        </td>

                                        <td class="p-2 text-center">

                                            <button type="button" class="hapus-barang text-red-600">

                                                Hapus

                                            </button>

                                        </td>

                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </div>

                    <!-- Grand Total -->
                    <div class="md:col-span-2">

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Grand Total
                        </label>

                        <input type="number" step="0.01" name="grand_total" id="grand_total"
                            class="w-full border rounded-xl px-4 py-3 bg-gray-100" readonly>

                    </div>

                    <!-- Keterangan -->
                    <div class="md:col-span-2">

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Keterangan
                        </label>

                        <textarea name="keterangan" rows="4" class="w-full border rounded-xl px-4 py-3" placeholder="Catatan tambahan...">{{ old('keterangan') }}</textarea>

                    </div>

                </div>

                <div class="flex justify-end mt-8 gap-3">

                    <a href="{{ route('purchase.index') }}" class="px-5 py-3 bg-gray-200 rounded-xl">

                        Batal

                    </a>

                    <button type="submit" class="px-6 py-3 bg-blue-700 hover:bg-blue-800 text-white rounded-xl">

                        Simpan Pembelian

                    </button>

                </div>

            </form>

        </div>

    </div>

    <script>
        let rowIndex = 1;

        const tbody = document.querySelector('#tableBarang tbody');

        document.getElementById('btnTambahBarang')
            .addEventListener('click', function() {

                let row = `
                <tr>

                    <td class="p-2">

                        <select name="details[${rowIndex}][product_id]"
                            class="w-full border rounded-lg px-3 py-2"
                            required>

                            <option value="">Pilih Produk</option>

                            @foreach ($products as $product)
                                <option value="{{ $product->id }}">
                                    {{ $product->nama_produk }}
                                </option>
                            @endforeach

                        </select>

                    </td>

                    <td class="p-2">

                        <input type="number"
                            step="0.01"
                            name="details[${rowIndex}][qty]"
                            class="qty w-full border rounded-lg px-3 py-2"
                            value="1">

                    </td>

                    <td class="p-2">

                        <input type="number"
                            step="0.01"
                            name="details[${rowIndex}][harga]"
                            class="harga w-full border rounded-lg px-3 py-2"
                            value="0">

                    </td>

                    <td class="p-2">

                        <input type="number"
                            class="subtotal-item w-full border rounded-lg px-3 py-2 bg-gray-100"
                            readonly>

                    </td>

                    <td class="p-2 text-center">

                        <button type="button"
                            class="hapus-barang text-red-600">

                            Hapus

                        </button>

                    </td>

                </tr>
            `;

                tbody.insertAdjacentHTML('beforeend', row);

                rowIndex++;

                hitungSemua();

            });

        document.addEventListener('input', function(e) {

            if (
                e.target.classList.contains('qty') ||
                e.target.classList.contains('harga') ||
                e.target.id === 'diskon'
            ) {
                hitungSemua();
            }

        });

        document.addEventListener('click', function(e) {

            if (e.target.classList.contains('hapus-barang')) {

                let rows = document.querySelectorAll('#tableBarang tbody tr');

                if (rows.length > 1) {

                    e.target.closest('tr').remove();

                    hitungSemua();

                }

            }

        });

        function hitungSemua() {

            let subtotal = 0;

            document.querySelectorAll('#tableBarang tbody tr')
                .forEach(row => {

                    let qty = parseFloat(
                        row.querySelector('.qty').value
                    ) || 0;

                    let harga = parseFloat(
                        row.querySelector('.harga').value
                    ) || 0;

                    let total = qty * harga;

                    row.querySelector('.subtotal-item').value = total;

                    subtotal += total;

                });

            document.getElementById('subtotal').value = subtotal;

            let diskon =
                parseFloat(document.getElementById('diskon').value) || 0;

            document.getElementById('grand_total').value =
                subtotal - diskon;

        }

        hitungSemua();
    </script>

</x-app-layout>
