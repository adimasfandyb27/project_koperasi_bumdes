<x-app-layout>

    <x-slot name="header">

        <div
            class="mt-16 relative overflow-hidden rounded-3xl bg-gradient-to-r from-amber-600 via-orange-600 to-yellow-600 p-8 shadow-xl">

            <div
                class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -mr-20 -mt-20">
            </div>

            <div
                class="absolute bottom-0 left-0 w-56 h-56 bg-black/5 rounded-full -ml-20 -mb-20">
            </div>

            <div class="relative">

                <div
                    class="inline-flex items-center px-3 py-1 rounded-full bg-white/20 text-white text-xs font-medium mb-3">

                    SUPPLIER MANAGEMENT

                </div>

                <h2 class="text-3xl font-bold text-white">
                    Tambah Supplier
                </h2>

                <p class="text-amber-100 mt-2">
                    Tambahkan supplier baru untuk kebutuhan pengadaan dan pemasok koperasi
                </p>

            </div>

        </div>

    </x-slot>

    <div class="p-6">

        <div
            class="bg-white/80 backdrop-blur-xl border border-white/30 rounded-3xl shadow-sm overflow-hidden">

            {{-- HEADER FORM --}}
            <div class="p-6 border-b border-slate-200">

                <h3 class="text-lg font-semibold text-slate-900">
                    Informasi Supplier
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Lengkapi informasi supplier yang akan menjadi mitra pemasok koperasi.
                </p>

            </div>

            <form action="{{ route('supplier.store') }}" method="POST">

                @csrf

                <div class="p-6">

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                        {{-- KODE SUPPLIER --}}
                        <div>

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Kode Supplier
                            </label>

                            <input
                                type="text"
                                name="kode_supplier"
                                value="{{ old('kode_supplier') }}"
                                placeholder="Contoh : SUP-001"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3
                                focus:border-orange-500 focus:ring-4 focus:ring-orange-100">

                            @error('kode_supplier')
                                <small class="text-red-500">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        {{-- STATUS --}}
                        <div>

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Status
                            </label>

                            <select
                                name="status"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3
                                focus:border-orange-500 focus:ring-4 focus:ring-orange-100">

                                <option value="active"
                                    {{ old('status') == 'active' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="inactive"
                                    {{ old('status') == 'inactive' ? 'selected' : '' }}>
                                    Inactive
                                </option>

                            </select>

                            @error('status')
                                <small class="text-red-500">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        {{-- INFO BOX --}}
                        <div class="lg:col-span-2">

                            <div
                                class="bg-orange-50 border border-orange-200 rounded-2xl p-4">

                                <div class="flex items-center gap-3">

                                    <div
                                        class="w-10 h-10 rounded-xl bg-orange-100 flex items-center justify-center">

                                        🚚

                                    </div>

                                    <div>

                                        <p class="font-medium text-orange-800">
                                            Supplier Aktif
                                        </p>

                                        <p class="text-sm text-orange-600">
                                            Supplier aktif dapat digunakan pada transaksi pembelian dan pengadaan barang.
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>

                        {{-- NAMA SUPPLIER --}}
                        <div>

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Nama Supplier
                            </label>

                            <input
                                type="text"
                                name="nama_supplier"
                                value="{{ old('nama_supplier') }}"
                                placeholder="Masukkan nama supplier"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3
                                focus:border-orange-500 focus:ring-4 focus:ring-orange-100">

                            @error('nama_supplier')
                                <small class="text-red-500">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        {{-- TELEPON --}}
                        <div>

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Nomor Telepon
                            </label>

                            <input
                                type="text"
                                name="telepon"
                                value="{{ old('telepon') }}"
                                placeholder="08xxxxxxxxxx"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3
                                focus:border-orange-500 focus:ring-4 focus:ring-orange-100">

                            @error('telepon')
                                <small class="text-red-500">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        {{-- EMAIL --}}
                        <div class="lg:col-span-2">

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="supplier@email.com"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3
                                focus:border-orange-500 focus:ring-4 focus:ring-orange-100">

                            @error('email')
                                <small class="text-red-500">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        {{-- ALAMAT --}}
                        <div class="lg:col-span-2">

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Alamat Supplier
                            </label>

                            <textarea
                                name="alamat"
                                rows="5"
                                placeholder="Masukkan alamat lengkap supplier"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3
                                focus:border-orange-500 focus:ring-4 focus:ring-orange-100">{{ old('alamat') }}</textarea>

                            @error('alamat')
                                <small class="text-red-500">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                    </div>

                    {{-- BUTTON --}}
                    <div class="flex justify-end gap-3 mt-10">

                        <a href="{{ route('supplier.index') }}"
                            class="px-6 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium transition">

                            Kembali

                        </a>

                        <button
                            type="submit"
                            class="px-6 py-3 rounded-2xl bg-gradient-to-r from-amber-600 to-orange-600 text-white font-medium shadow-lg hover:scale-105 transition">

                            Simpan Supplier

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>
