<x-app-layout>

    <x-slot name="header">
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-800">
                Edit Penjualan
            </h2>

            <p class="text-sm text-gray-500">
                Update data transaksi penjualan
            </p>
        </div>
    </x-slot>

    <div class="p-6">

        <div class="bg-white rounded-2xl shadow p-6">

            <form action="{{ route('sales.update', $sale->id) }}" method="POST" x-data="editSalesForm()"
                x-init="init()">

                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <label>Kode Penjualan</label>
                        <input type="text" name="kode_penjualan"
                            value="{{ old('kode_penjualan', $sale->kode_penjualan) }}"
                            class="w-full border rounded-xl px-4 py-3">
                    </div>

                    <div>
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" value="{{ old('tanggal', $sale->tanggal) }}"
                            class="w-full border rounded-xl px-4 py-3">
                    </div>

                    <div>
                        <label>Unit Usaha</label>
                        {{-- <div class="text-xs text-gray-500 mt-2">
                            Unit Usaha: <span x-text="unit_usaha_id"></span>
                        </div>

                        <div class="text-xs text-blue-500 mt-2">
                            Jumlah Product: <span x-text="filteredProducts.length"></span>
                        </div> --}}
                        <select name="unit_usaha_id" x-model="unit_usaha_id" class="w-full border rounded-xl px-4 py-3">

                            @foreach ($unitUsaha as $usaha)
                                <option value="{{ $usaha->id }}"
                                    {{ $sale->unit_usaha_id == $usaha->id ? 'selected' : '' }}>
                                    {{ $usaha->kode }} - {{ $usaha->nama_usaha }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                    <div>
                        <label>User</label>
                        <select name="user_id" class="w-full border rounded-xl px-4 py-3">

                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ $sale->user_id == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div>
                        <label>Total</label>
                        <input type="text" :value="'Rp ' + formatRupiah(total)" readonly
                            class="w-full border rounded-xl px-4 py-3 bg-gray-100">

                        <input type="hidden" name="total" :value="total">
                    </div>

                    <div>
                        <label>Status</label>
                        <select name="status" class="w-full border rounded-xl px-4 py-3">

                            <option value="draft" {{ $sale->status == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="paid" {{ $sale->status == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="cancel" {{ $sale->status == 'cancel' ? 'selected' : '' }}>Cancel</option>

                        </select>
                    </div>

                    <div>
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="w-full border rounded-xl px-4 py-3" rows="3">{{ old('keterangan', $sale->keterangan) }}</textarea>
                    </div>

                </div>

                {{-- DETAIL --}}
                <div class="mt-8 bg-white p-4 rounded-xl border">

                    <div class="flex justify-between items-center mb-4">

                        <h3 class="text-lg font-semibold text-gray-700">
                            Detail Produk
                        </h3>

                        <button type="button" @click="addRow"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl">
                            + Tambah Produk
                        </button>

                    </div>

                    <table class="w-full border">

                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border p-2">Produk</th>
                                <th class="border p-2">Qty</th>
                                <th class="border p-2">Harga</th>
                                <th class="border p-2">Subtotal</th>
                                <th class="border p-2">Aksi</th>
                                {{-- <div class="text-red-500 text-sm">
                                    Debug Items:
                                    <pre x-text="JSON.stringify(items, null, 2)"></pre>
                                </div>
                                <div class="text-blue-500 text-sm">
                                    Debug Products:
                                    <pre x-text="JSON.stringify(filteredProducts, null, 2)"></pre>
                                </div>

                                <div class="text-green-500">
                                    unit_usaha_id: <span x-text="unit_usaha_id"></span>
                                </div>

                                <div class="text-purple-500">
                                    filteredProducts count: <span x-text="filteredProducts.length"></span>
                                </div> --}}
                            </tr>
                        </thead>

                        <tbody>

                            <template x-for="(item, index) in items" :key="item.product_id + '-' + index">

                                <tr>

                                    {{-- PRODUK --}}
                                    <td class="border p-2">
                                        <select :value="item.product_id"
                                            @change="syncProduct(index, $event.target.value)"
                                            :name="'items[' + index + '][product_id]'"
                                            class="w-full border rounded px-2 py-1">

                                            <option value="">-- pilih --</option>

                                            <template x-for="product in filteredProducts" :key="product.id">
                                                <option :value="String(product.id)" x-text="product.nama_produk"
                                                    :selected="String(product.id) === String(item.product_id)">
                                                </option>
                                            </template>

                                        </select>
                                    </td>

                                    {{-- QTY --}}
                                    <td class="border p-2">
                                        <input type="number" min="1" x-model="item.qty" @input="calc(index)"
                                            :name="'items[' + index + '][qty]'" class="w-full border rounded px-2 py-1">
                                    </td>

                                    {{-- HARGA --}}
                                    <td class="border p-2">
                                        <input type="text" :value="'Rp ' + formatRupiah(item.harga)" readonly
                                            class="w-full border rounded px-2 py-1 bg-gray-100">

                                        <input type="hidden" :name="'items[' + index + '][harga]'"
                                            :value="item.harga">
                                    </td>

                                    {{-- SUBTOTAL --}}
                                    <td class="border p-2">
                                        <input type="text" :value="'Rp ' + formatRupiah(item.subtotal)" readonly
                                            class="w-full border rounded px-2 py-1 bg-gray-100">
                                    </td>

                                    {{-- DELETE --}}
                                    <td class="border p-2 text-center">
                                        <button type="button" @click="removeRow(index)"
                                            class="bg-red-500 text-white px-3 py-1 rounded">
                                            Hapus
                                        </button>
                                    </td>

                                </tr>

                            </template>

                        </tbody>

                    </table>

                </div>

                <div class="flex justify-end gap-3 mt-8">

                    <a href="{{ route('sales.index') }}" class="px-5 py-3 bg-gray-200 rounded-xl">
                        Batal
                    </a>

                    <button type="submit" class="px-5 py-3 bg-blue-700 text-white rounded-xl hover:bg-blue-800">
                        Update Penjualan
                    </button>

                </div>

            </form>

        </div>

    </div>

    <script>
        window.PRODUCTS = @json($products);

        function editSalesForm() {
            return {
                unit_usaha_id: String(@json($sale->unit_usaha_id)),
                items: @json($items),

                formatRupiah(value) {
                    return new Intl.NumberFormat('id-ID')
                        .format(value || 0);
                },
                init() {
                    // console.log('items', this.items);
                    // console.log('products', window.PRODUCTS);

                    this.items.forEach(item => {
                        item.product_id = String(item.product_id);
                        item.qty = parseFloat(item.qty) || 0;
                        item.harga = parseFloat(item.harga) || 0;
                        item.subtotal = item.qty * item.harga;
                    });
                },

                get filteredProducts() {
                    return window.PRODUCTS.filter(p =>
                        String(p.unit_usaha_id) === String(this.unit_usaha_id)
                    );
                },

                get total() {
                    return this.items.reduce((s, i) => s + (i.subtotal || 0), 0);
                },

                syncProduct(index, productId) {
                    console.log('SYNC JALAN', index, productId);

                    let item = this.items[index];

                    // 🔥 langsung pakai value dari event (bukan x-model)
                    item.product_id = productId;

                    let product = window.PRODUCTS.find(
                        p => String(p.id) === String(productId)
                    );

                    console.log('PRODUCT DITEMUKAN', product);

                    if (product) {
                        const hargaBaru = parseFloat(product.harga_jual || 0);

                        item.harga = hargaBaru;
                        item.subtotal = (item.qty || 0) * hargaBaru;
                    }

                    this.calc(index);
                },


                calc(index) {
                    let item = this.items[index];
                    item.qty = parseFloat(item.qty) || 0;
                    item.harga = parseFloat(item.harga) || 0;
                    item.subtotal = item.qty * item.harga;
                }

            }
        }
    </script>

</x-app-layout>
