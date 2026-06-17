<x-app-layout>

    <x-slot name="header">

        <div
            class="mt-16 relative overflow-hidden rounded-3xl bg-gradient-to-r from-sky-600 via-cyan-600 to-blue-600 p-8 shadow-xl">

            <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -mr-20 -mt-20">
            </div>

            <div class="absolute bottom-0 left-0 w-56 h-56 bg-white/5 rounded-full -ml-16 -mb-16">
            </div>

            <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                <div>

                    <div
                        class="inline-flex items-center px-3 py-1 rounded-full bg-white/20 text-white text-xs font-medium mb-3">

                        SERVICE MANAGEMENT

                    </div>

                    <h2 class="text-3xl font-bold text-white">
                        Edit Jasa
                    </h2>

                    <p class="text-sky-100 mt-2">
                        Perbarui informasi layanan jasa yang tersedia pada unit usaha
                    </p>

                </div>

                <a href="{{ route('jasa.index') }}"
                    class="inline-flex items-center gap-2 bg-white text-sky-700 px-6 py-3 rounded-2xl font-medium shadow-lg hover:scale-105 transition">

                    ← Kembali

                </a>

            </div>

        </div>

    </x-slot>

    <div class="p-6">

        <div class="max-w-6xl mx-auto bg-white border border-slate-200 rounded-3xl shadow-xl overflow-hidden">

            {{-- HEADER FORM --}}
            <div class="px-8 py-6 border-b border-slate-200 bg-gradient-to-r from-sky-50 to-cyan-50">

                <h3 class="text-xl font-bold text-slate-800">
                    Form Edit Jasa
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Ubah data layanan jasa sesuai kebutuhan operasional.
                </p>

            </div>

            {{-- ERROR --}}
            @if ($errors->any())
                <div class="m-6 rounded-2xl bg-red-50 border border-red-200 p-5">

                    <div class="flex items-center gap-2 mb-3">
                        <span class="text-red-600 text-lg">⚠️</span>
                        <h4 class="font-semibold text-red-700">
                            Terjadi kesalahan
                        </h4>
                    </div>

                    <ul class="space-y-1 text-sm text-red-600">

                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach

                    </ul>

                </div>
            @endif

            <form action="{{ route('jasa.update', $jasa->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="p-8 space-y-8">

                    {{-- INFO CARD --}}
                    <div class="rounded-2xl border border-sky-200 bg-gradient-to-r from-sky-50 to-cyan-50 p-5">

                        <div class="flex items-center gap-4">

                            <div class="w-14 h-14 rounded-2xl bg-sky-100 flex items-center justify-center text-2xl">

                                🛠️

                            </div>

                            <div>

                                <h4 class="font-semibold text-slate-800">
                                    {{ $jasa->nama_jasa }}
                                </h4>

                                <p class="text-sm text-slate-500">
                                    Terdaftar sejak
                                    {{ $jasa->created_at->format('d M Y') }}
                                </p>

                            </div>

                        </div>

                    </div>

                    {{-- FORM --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        {{-- UNIT USAHA --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">

                                Unit Usaha

                            </label>

                            <select name="unit_usaha_id"
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                                required>

                                @foreach ($unitUsaha as $usaha)
                                    <option value="{{ $usaha->id }}"
                                        {{ old('unit_usaha_id', $jasa->unit_usaha_id) == $usaha->id ? 'selected' : '' }}>

                                        {{ $usaha->kode }} -
                                        {{ $usaha->nama_usaha }}

                                    </option>
                                @endforeach

                            </select>

                            @error('unit_usaha_id')
                                <p class="mt-2 text-sm text-red-500">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        {{-- HARGA --}}
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">

                                Harga Jasa

                            </label>

                            <input type="text" id="harga_display"
                                value="{{ old('harga', number_format($jasa->harga, 0, ',', '.')) }}"
                                placeholder="Masukkan harga jasa"
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 focus:border-sky-500 focus:ring-4 focus:ring-sky-100">

                            <input type="hidden" name="harga" id="harga"
                                value="{{ old('harga', $jasa->harga) }}">

                            @error('harga')
                                <p class="mt-2 text-sm text-red-500">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        {{-- NAMA JASA --}}
                        <div class="md:col-span-2">

                            <label class="block text-sm font-semibold text-slate-700 mb-2">

                                Nama Jasa

                            </label>

                            <input type="text" name="nama_jasa" value="{{ old('nama_jasa', $jasa->nama_jasa) }}"
                                placeholder="Contoh: Jasa Giling Padi"
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 focus:border-sky-500 focus:ring-4 focus:ring-sky-100">

                            @error('nama_jasa')
                                <p class="mt-2 text-sm text-red-500">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        {{-- DESKRIPSI --}}
                        <div class="md:col-span-2">

                            <label class="block text-sm font-semibold text-slate-700 mb-2">

                                Deskripsi Jasa

                            </label>

                            <textarea name="deskripsi" rows="6" placeholder="Masukkan deskripsi layanan jasa"
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 resize-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100">{{ old('deskripsi', $jasa->deskripsi) }}</textarea>

                            @error('deskripsi')
                                <p class="mt-2 text-sm text-red-500">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                    </div>

                </div>

                {{-- ACTION BAR --}}
                <div class="sticky bottom-0 bg-white border-t border-slate-200 px-8 py-5 flex justify-end gap-3">

                    <a href="{{ route('jasa.index') }}"
                        class="px-6 py-3 rounded-2xl border border-slate-300 text-slate-700 hover:bg-slate-100 transition">

                        Batal

                    </a>

                    <button type="submit"
                        class="px-8 py-3 rounded-2xl bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-700 hover:to-cyan-700 text-white font-semibold shadow-lg transition">

                        Update Jasa

                    </button>

                </div>

            </form>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const harga = new Cleave('#harga_display', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand',
                delimiter: '.',
                numeralDecimalMark: ','
            });

            // isi nilai awal hidden input
            document.getElementById('harga').value =
                harga.getRawValue();

            // update saat user mengetik
            document.getElementById('harga_display')
                .addEventListener('input', function() {
                    document.getElementById('harga').value =
                        harga.getRawValue();
                });

        });
    </script>

</x-app-layout>
