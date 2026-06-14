<x-app-layout>

    <x-slot name="header">

        <div
            class="mt-16 relative overflow-hidden rounded-3xl bg-gradient-to-r from-amber-600 via-orange-600 to-amber-700 p-8 shadow-xl">

            <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -mr-20 -mt-20">
            </div>

            <div class="absolute bottom-0 left-0 w-56 h-56 bg-black/5 rounded-full -ml-20 -mb-20">
            </div>

            <div class="relative">

                <div
                    class="inline-flex items-center px-3 py-1 rounded-full bg-white/20 text-white text-xs font-medium mb-3">

                    SUPPLIER MANAGEMENT

                </div>

                <h2 class="text-3xl font-bold text-white">
                    Edit Supplier
                </h2>

                <p class="text-amber-100 mt-2">
                    Perbarui informasi supplier dan data kemitraan koperasi
                </p>

            </div>

        </div>

    </x-slot>

    <div class="p-6">

        <div class="bg-white/80 backdrop-blur-xl border border-white/30 rounded-3xl shadow-sm overflow-hidden">

            {{-- HEADER FORM --}}
            <div class="px-8 py-6 border-b border-slate-200 bg-gradient-to-r from-slate-50 to-amber-50">

                <h3 class="text-lg font-semibold text-slate-900">
                    Form Edit Supplier
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Lengkapi informasi supplier yang akan diperbarui
                </p>

            </div>

            <form action="{{ route('supplier.update', $supplier->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="p-8">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        {{-- KODE SUPPLIER --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Kode Supplier
                            </label>

                            <input type="text" name="kode_supplier"
                                value="{{ old('kode_supplier', $supplier->kode_supplier) }}"
                                class="w-full rounded-2xl border-slate-300 shadow-sm focus:border-amber-500 focus:ring-4 focus:ring-amber-100">

                            @error('kode_supplier')
                                <small class="text-red-500 mt-1 block">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        {{-- STATUS --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Status Supplier
                            </label>

                            <select name="status"
                                class="w-full rounded-2xl border-slate-300 shadow-sm focus:border-amber-500 focus:ring-4 focus:ring-amber-100">

                                <option value="active"
                                    {{ old('status', $supplier->status) == 'active' ? 'selected' : '' }}>
                                    🟢 Active
                                </option>

                                <option value="inactive"
                                    {{ old('status', $supplier->status) == 'inactive' ? 'selected' : '' }}>
                                    🔴 Inactive
                                </option>

                            </select>

                            @error('status')
                                <small class="text-red-500 mt-1 block">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        {{-- NAMA SUPPLIER --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Nama Supplier
                            </label>

                            <input type="text" name="nama_supplier"
                                value="{{ old('nama_supplier', $supplier->nama_supplier) }}"
                                placeholder="Masukkan nama supplier"
                                class="w-full rounded-2xl border-slate-300 shadow-sm focus:border-amber-500 focus:ring-4 focus:ring-amber-100">

                            @error('nama_supplier')
                                <small class="text-red-500 mt-1 block">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        {{-- TELEPON --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Nomor Telepon
                            </label>

                            <input type="text" name="telepon" value="{{ old('telepon', $supplier->telepon) }}"
                                placeholder="08xxxxxxxxxx"
                                class="w-full rounded-2xl border-slate-300 shadow-sm focus:border-amber-500 focus:ring-4 focus:ring-amber-100">

                            @error('telepon')
                                <small class="text-red-500 mt-1 block">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        {{-- EMAIL --}}
                        <div class="md:col-span-2">

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Email
                            </label>

                            <input type="email" name="email" value="{{ old('email', $supplier->email) }}"
                                placeholder="supplier@email.com"
                                class="w-full rounded-2xl border-slate-300 shadow-sm focus:border-amber-500 focus:ring-4 focus:ring-amber-100">

                            @error('email')
                                <small class="text-red-500 mt-1 block">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        {{-- ALAMAT --}}
                        <div class="md:col-span-2">

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Alamat Supplier
                            </label>

                            <textarea name="alamat" rows="5" placeholder="Masukkan alamat lengkap supplier"
                                class="w-full rounded-2xl border-slate-300 shadow-sm focus:border-amber-500 focus:ring-4 focus:ring-amber-100">{{ old('alamat', $supplier->alamat) }}</textarea>

                            @error('alamat')
                                <small class="text-red-500 mt-1 block">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                    </div>

                </div>

                {{-- ACTION BUTTON --}}
                <div
                    class="px-8 py-6 border-t border-slate-200 bg-slate-50 flex flex-col sm:flex-row justify-end gap-3">

                    <a href="{{ route('supplier.index') }}"
                        class="px-6 py-3 rounded-2xl bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 transition text-center">

                        Kembali

                    </a>

                    <button type="submit"
                        class="px-6 py-3 rounded-2xl bg-gradient-to-r from-amber-600 to-orange-600 text-white font-medium shadow-lg hover:scale-105 transition">

                        Update Supplier

                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>
