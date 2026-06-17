<x-app-layout>

    <x-slot name="header">
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-900 tracking-tight">
                Tambah Penjualan
            </h2>
            <p class="text-sm text-gray-500">
                Input transaksi penjualan baru
            </p>
        </div>
    </x-slot>

    <div class="p-6">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">

            @if (session('success'))
                <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <form x-data="salesForm()" x-init="init()" action="{{ route('sales.store') }}" method="POST">
                @csrf

                @php
                    $inputClass = "w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 text-sm
                    focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition";
                @endphp

                {{-- FORM HEADER --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <label>Kode Penjualan</label>
                        <input type="text" value="{{ $kodePenjualan }}" readonly
                            class="{{ $inputClass }} bg-gray-100">
                    </div>

                    <div>
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label>Unit Usaha</label>
                        <select name="unit_usaha_id" x-model="unit_usaha_id" class="{{ $inputClass }}">
                            <option value="">-- Pilih Unit Usaha --</option>
                            @foreach ($unitUsaha as $usaha)
                                <option value="{{ $usaha->id }}">
                                    {{ $usaha->kode }} - {{ $usaha->nama_usaha }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label>User</label>
                        <select name="user_id" class="{{ $inputClass }}">
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label>Total Penjualan</label>
                        <input type="text" :value="'Rp ' + formatRupiah(total)" readonly
                            class="{{ $inputClass }} bg-gray-100">

                        <input type="hidden" name="total" :value="total">
                    </div>

                    <div>
                        <label>Status</label>
                        <select name="status" class="{{ $inputClass }}">
                            <option value="draft">Draft</option>
                            <option value="paid">Paid</option>
                            <option value="cancel">Cancel</option>
                        </select>
                    </div>

                </div>

                {{-- DETAIL --}}
                <div class="mt-10">

                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">Detail Produk</h3>

                        <button type="button" @click="addRow" class="px-4 py-2 bg-blue-600 text-white rounded-xl">
                            + Tambah
                        </button>
                    </div>

                    <table class="w-full text-sm border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-2">Produk</th>
                                <th class="p-2">Qty</th>
                                <th class="p-2">Harga</th>
                                <th class="p-2">Subtotal</th>
                                <th class="p-2">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <template x-for="(item, index) in items" :key="index">
                                <tr>

                                    {{-- PRODUK --}}
                                    <td class="p-2">
                                        <select x-model="item.product_id" @change="setProduct(index)"
                                            :name="'items[' + index + '][product_id]'" class="{{ $inputClass }}">

                                            <option value="">-- pilih --</option>

                                            <template x-for="product in filteredProducts" :key="product.id">
                                                <option :value="product.id" x-text="product.nama_produk"></option>
                                            </template>

                                        </select>
                                    </td>

                                    {{-- QTY --}}
                                    <td class="p-2">
                                        <input type="number" min="1" x-model="item.qty" @input="calc(index)"
                                            :name="'items[' + index + '][qty]'" class="{{ $inputClass }}">
                                    </td>

                                    {{-- HARGA --}}
                                    <td class="p-2">
                                        <input type="text" :value="'Rp ' + formatRupiah(item.harga)" readonly
                                            class="{{ $inputClass }} bg-gray-100">

                                        <input type="hidden" :name="'items[' + index + '][harga]'"
                                            :value="item.harga">
                                    </td>

                                    {{-- SUBTOTAL --}}
                                    <td class="p-2">
                                        <input type="text" :value="'Rp ' + formatRupiah(item.subtotal)" readonly
                                            class="{{ $inputClass }} bg-gray-100">
                                    </td>

                                    {{-- HAPUS --}}
                                    <td class="p-2 text-center">
                                        <button type="button" @click="removeRow(index)"
                                            class="px-3 py-1 bg-red-500 text-white rounded">
                                            Hapus
                                        </button>
                                    </td>

                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                {{-- BUTTON --}}
                <div class="mt-6 flex justify-end">
                    <button class="px-6 py-3 bg-blue-600 text-white rounded-xl">
                        Simpan
                    </button>
                </div>

            </form>
        </div>
    </div>

    {{-- JS --}}
    <script>
        const PRODUCTS = @json($products);

        function salesForm() {
            return {
                unit_usaha_id: '',
                total: 0,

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
                        }]
                    })
                },

                // 🔥 INI YANG BARU
                get filteredProducts() {
                    return PRODUCTS.filter(p => p.unit_usaha_id == this.unit_usaha_id)
                },

                addRow() {
                    this.items.push({
                        product_id: '',
                        qty: 1,
                        harga: 0,
                        subtotal: 0
                    })
                },

                removeRow(index) {
                    this.items.splice(index, 1)
                    this.calculateTotal()
                },

                setProduct(index) {
                    let item = this.items[index]

                    let product = PRODUCTS.find(p => p.id == item.product_id)

                    if (product) {
                        item.harga = product.harga_jual
                    }

                    this.calc(index)
                },

                calc(index) {
                    let item = this.items[index]

                    item.subtotal = (item.qty || 0) * (item.harga || 0)

                    this.calculateTotal()
                },

                calculateTotal() {
                    this.total = this.items.reduce((sum, item) => {
                        return sum + (item.subtotal || 0)
                    }, 0)
                }
            }
        }
    </script>

</x-app-layout>
