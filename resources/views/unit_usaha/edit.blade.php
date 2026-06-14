<x-app-layout>

    <x-slot name="header">

        <div
            class="mt-16 relative overflow-hidden rounded-3xl bg-gradient-to-r from-emerald-600 via-green-600 to-teal-600 p-8 shadow-xl">

            <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -mr-20 -mt-20"></div>

            <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                <div>

                    <div
                        class="inline-flex items-center px-3 py-1 rounded-full bg-white/20 text-white text-xs font-medium mb-3">

                        UNIT USAHA MANAGEMENT

                    </div>

                    <h2 class="text-3xl font-bold text-white">
                        Edit Unit Usaha
                    </h2>

                    <p class="text-emerald-100 mt-2">
                        Perbarui informasi unit usaha koperasi
                    </p>

                </div>

                <a href="{{ route('unit_usaha.index') }}"
                    class="inline-flex items-center gap-2 bg-white text-emerald-700 px-6 py-3 rounded-2xl font-medium shadow-lg hover:scale-105 transition">

                    ← Kembali

                </a>

            </div>

        </div>

    </x-slot>

    <div class="p-6">

        <div
            class="max-w-5xl mx-auto bg-white/90 backdrop-blur-xl border border-slate-200 rounded-3xl shadow-xl overflow-hidden">

            {{-- Error Validation --}}
            @if ($errors->any())
                <div class="mx-6 mt-6 rounded-2xl border border-red-200 bg-red-50 p-5">

                    <div class="flex items-start gap-3">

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

            <form action="{{ route('unit_usaha.update', $usaha->id) }}" method="POST" class="p-8">

                @csrf
                @method('PUT')

                {{-- Header Form --}}
                <div class="mb-8">

                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                        <div>

                            <h3 class="text-xl font-bold text-slate-900">
                                Informasi Unit Usaha
                            </h3>

                            <p class="text-sm text-slate-500 mt-1">
                                Perbarui data usaha yang dipilih
                            </p>

                        </div>

                        <div
                            class="inline-flex items-center px-4 py-2 rounded-2xl bg-emerald-100 text-emerald-700 text-sm font-semibold">

                            {{ $usaha->kode }}

                        </div>

                    </div>

                </div>

                {{-- Form Card --}}
                <div class="border border-slate-200 rounded-3xl p-6 bg-slate-50/50">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        {{-- Kode Usaha --}}
                        <div>

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Kode Usaha
                            </label>

                            <input type="text" name="kode" value="{{ old('kode', $usaha->kode) }}"
                                placeholder="Masukkan kode usaha"
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3
                                    focus:border-emerald-500
                                    focus:ring-4
                                    focus:ring-emerald-100
                                    outline-none transition">

                        </div>

                        {{-- Nama Usaha --}}
                        <div>

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Nama Usaha
                            </label>

                            <input type="text" name="nama_usaha" value="{{ old('nama_usaha', $usaha->nama_usaha) }}"
                                placeholder="Masukkan nama usaha"
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3
                                    focus:border-emerald-500
                                    focus:ring-4
                                    focus:ring-emerald-100
                                    outline-none transition">

                        </div>

                        {{-- Jenis Usaha --}}
                        <div>

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Jenis Usaha
                            </label>

                            <input type="text" name="jenis_usaha"
                                value="{{ old('jenis_usaha', $usaha->jenis_usaha) }}" placeholder="Masukkan jenis usaha"
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3
                                    focus:border-emerald-500
                                    focus:ring-4
                                    focus:ring-emerald-100
                                    outline-none transition">

                        </div>

                        {{-- Status --}}
                        <div>

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Status Usaha
                            </label>

                            <select name="status"
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3
                                    focus:border-emerald-500
                                    focus:ring-4
                                    focus:ring-emerald-100
                                    outline-none transition">

                                <option value="1" @selected(old('status', $usaha->status) == 1)>
                                    Aktif
                                </option>

                                <option value="0" @selected(old('status', $usaha->status) == 0)>
                                    Nonaktif
                                </option>

                            </select>

                        </div>

                        {{-- Deskripsi --}}
                        <div class="md:col-span-2">

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Deskripsi Usaha
                            </label>

                            <textarea name="deskripsi" rows="6" placeholder="Masukkan deskripsi usaha"
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3
                                    focus:border-emerald-500
                                    focus:ring-4
                                    focus:ring-emerald-100
                                    outline-none resize-none transition">{{ old('deskripsi', $usaha->deskripsi) }}</textarea>

                        </div>

                    </div>

                </div>

                {{-- Footer Action --}}
                <div class="sticky bottom-0 bg-white border-t border-slate-200 p-6 mt-8 flex justify-end gap-3">

                    <a href="{{ route('unit_usaha.index') }}"
                        class="px-6 py-3 rounded-2xl border border-slate-300 text-slate-700 hover:bg-slate-100 transition">

                        Batal

                    </a>

                    <button type="submit"
                        class="px-8 py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-medium shadow-lg transition">

                        Update Data

                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>
