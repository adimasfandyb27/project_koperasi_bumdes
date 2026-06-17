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

            <form x-data="purchaseForm()" x-init="init()" action="{{ route('purchase.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Kode Pembelian
                        </label>

                        <input type="text" value="{{ $kodePembelian }}" readonly
                            class="w-full border rounded-xl px-4 py-3 bg-gray-100">
                    </div>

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

                        <select name="unit_usaha_id" x-model="unit_usaha_id" class="w-full border rounded-xl px-4 py-3">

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

                        <input class="w-full border rounded-xl px-4 py-3 bg-gray-100" type="text"
                            :value="'Rp ' + formatRupiah(subtotal)" readonly>

                        <input type="hidden" name="subtotal" :value="subtotal">
                    </div>

                    <!-- Diskon -->
                    {{-- <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Diskon
                        </label>

                        <input type="number" step="0.01" name="diskon" x-model="diskon" @input="calculateTotal()"
                            value="{{ old('diskon', 0) }}" class="w-full border rounded-xl px-4 py-3">

                        @error('diskon')
                            <small class="text-red-500">{{ $message }}</small>
                        @enderror
                    </div> --}}

                    <!-- Detail Barang -->
                    <div class="md:col-span-2">

                        <div class="flex justify-between items-center mb-4">

                            <h3 class="text-lg font-semibold text-gray-800">
                                Detail Barang Pembelian
                            </h3>

                            <button type="button" @click="addRow" :disabled="!unit_usaha_id"
                                class="bg-green-600 hover:bg-green-700
           disabled:bg-gray-300
           text-white px-4 py-2 rounded-lg">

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

                                    <template x-for="(item,index) in items" :key="index">

                                        <tr>

                                            <td class="p-2">

                                                <select x-model="item.product_id" @change="setProduct(index)"
                                                    :name="'details[' + index + '][product_id]'"
                                                    class="w-full border rounded-lg px-3 py-2"
                                                    :disabled="!unit_usaha_id">

                                                    <option value="">
                                                        Pilih Produk
                                                    </option>

                                                    <template x-for="product in filteredProducts"
                                                        :key="product.id">

                                                        <option :value="product.id" x-text="product.nama_produk">
                                                        </option>

                                                    </template>

                                                </select>

                                            </td>

                                            <td class="p-2">

                                                <input type="number" step="0.01" x-model="item.qty"
                                                    @input="calc(index)" :name="'details[' + index + '][qty]'"
                                                    class="w-full border rounded-lg px-3 py-2">

                                            </td>

                                            <td class="p-2">

                                                <input type="text" x-rupiah :value="formatRupiah(item.harga)"
                                                    @input="
                                                            item.harga = parseInt(
                                                                $event.target.value.replace(/\D/g,'')
                                                            ) || 0;

                                                            calc(index);
                                                        "
                                                    class="w-full border rounded-lg px-3 py-2">

                                                <input type="hidden" :name="'details[' + index + '][harga]'"
                                                    :value="item.harga">

                                            </td>

                                            <td class="p-2">

                                                <input type="text" :value="'Rp ' + formatRupiah(item.subtotal)"
                                                    readonly class="w-full border rounded-lg px-3 py-2 bg-gray-100">

                                            </td>

                                            <td class="p-2 text-center">

                                                <button type="button" @click="removeRow(index)" class="text-red-600">

                                                    Hapus

                                                </button>

                                            </td>

                                        </tr>

                                    </template>

                                </tbody>

                            </table>

                        </div>

                    </div>

                    <!-- Grand Total -->
                    <div class="md:col-span-2">

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Grand Total
                        </label>

                        <input type="text" :value="'Rp ' + formatRupiah(grandTotal)" readonly
                            class="w-full border rounded-xl px-4 py-3 bg-gray-100">

                        <input type="hidden" name="grand_total" :value="grandTotal">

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
        const PRODUCTS = @json($products);

        function purchaseForm() {
            return {

                unit_usaha_id: '',

                subtotal: 0,

                diskon: 0,

                grandTotal: 0,

                items: [{
                    product_id: '',
                    qty: 1,
                    harga: 0,
                    subtotal: 0
                }],

                formatRupiah(value) {

                    return new Intl.NumberFormat(
                        'id-ID'
                    ).format(value || 0);

                },

                init() {

                    this.$watch('unit_usaha_id', () => {

                        this.items = [{
                            product_id: '',
                            qty: 1,
                            harga: 0,
                            subtotal: 0
                        }];

                        this.calculateTotal();

                    });

                },

                get filteredProducts() {

                    if (!this.unit_usaha_id) {
                        return [];
                    }

                    return PRODUCTS.filter(
                        p => p.unit_usaha_id == this.unit_usaha_id
                    );

                },

                addRow() {

                    this.items.push({
                        product_id: '',
                        qty: 1,
                        harga: 0,
                        subtotal: 0
                    });

                },

                removeRow(index) {

                    this.items.splice(index, 1);

                    if (this.items.length === 0) {
                        this.addRow();
                    }

                    this.calculateTotal();

                },

                setProduct(index) {

                    let item = this.items[index];

                    let product = PRODUCTS.find(
                        p => p.id == item.product_id
                    );

                    if (product) {
                        item.harga = product.harga_beli ?? 0;
                    }

                    this.calc(index);

                },

                calc(index) {

                    let item = this.items[index];

                    item.subtotal =
                        (item.qty || 0) *
                        (item.harga || 0);

                    this.calculateTotal();

                },

                calculateTotal() {

                    this.subtotal =
                        this.items.reduce((sum, item) => {
                            return sum + (item.subtotal || 0);
                        }, 0);

                    this.grandTotal =
                        this.subtotal - (this.diskon || 0);

                }

            }

        }
    </script>

</x-app-layout>
