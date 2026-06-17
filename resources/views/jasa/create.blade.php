<x-app-layout>

    <x-slot name="header">

        <div
            class="mt-16 relative overflow-hidden rounded-3xl bg-gradient-to-r from-teal-600 via-cyan-600 to-sky-600 p-8 shadow-xl">

            <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -mr-20 -mt-20">
            </div>

            <div class="absolute bottom-0 left-0 w-52 h-52 bg-white/5 rounded-full -ml-16 -mb-16">
            </div>

            <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                <div>

                    <div
                        class="inline-flex items-center px-3 py-1 rounded-full bg-white/20 text-white text-xs font-medium mb-3">

                        SERVICE MANAGEMENT

                    </div>

                    <h2 class="text-3xl font-bold text-white">
                        Tambah Jasa
                    </h2>

                    <p class="text-cyan-100 mt-2">
                        Tambahkan layanan jasa baru ke dalam sistem koperasi
                    </p>

                </div>

                <a href="{{ route('jasa.index') }}"
                    class="inline-flex items-center gap-2 bg-white text-teal-700 px-6 py-3 rounded-2xl font-medium shadow-lg hover:scale-105 transition">

                    Kembali

                </a>

            </div>

        </div>

    </x-slot>

    <div class="p-6">

        <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">

            {{-- FORM HEADER --}}
            <div class="px-8 py-6 border-b border-slate-200 bg-slate-50">

                <h3 class="text-lg font-semibold text-slate-900">
                    Form Input Jasa
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Lengkapi informasi layanan jasa yang akan ditambahkan
                </p>

            </div>

            <form action="{{ route('jasa.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="p-8">

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                        {{-- UNIT USAHA --}}
                        <div>

                            <label class="block text-sm font-medium text-slate-700 mb-2">

                                Unit Usaha

                            </label>

                            <select name="unit_usaha_id" id="unit_usaha_id" required
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3
                                focus:border-teal-500 focus:ring-4 focus:ring-teal-100">

                                <option value="">
                                    -- Pilih Unit Usaha --
                                </option>

                                @foreach ($unitUsaha as $usaha)
                                    <option value="{{ $usaha->id }}" data-kode="{{ $usaha->kode }}"
                                        {{ old('unit_usaha_id') == $usaha->id ? 'selected' : '' }}>

                                        {{ $usaha->kode }} - {{ $usaha->nama_usaha }}

                                    </option>
                                @endforeach

                            </select>

                            @error('unit_usaha_id')
                                <p class="text-red-500 text-sm mt-2">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        {{-- PREVIEW KODE --}}
                        <div>

                            <label class="block text-sm font-medium text-slate-700 mb-2">

                                Preview Kode Jasa

                            </label>

                            <div class="rounded-2xl border border-cyan-200 bg-cyan-50 px-4 py-3">

                                <input type="text" id="preview_kode_jasa" value="-" readonly
                                    class="w-full bg-transparent border-0 p-0 text-lg font-semibold text-cyan-700 focus:ring-0">

                            </div>

                            <p class="text-xs text-slate-500 mt-2">
                                Kode jasa dibuat otomatis berdasarkan unit usaha.
                            </p>

                        </div>

                        {{-- NAMA JASA --}}
                        <div>

                            <label class="block text-sm font-medium text-slate-700 mb-2">

                                Nama Jasa

                            </label>

                            <input type="text" name="nama_jasa" value="{{ old('nama_jasa') }}"
                                placeholder="Contoh: Jasa Giling Padi"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3
                                focus:border-teal-500 focus:ring-4 focus:ring-teal-100">

                            @error('nama_jasa')
                                <p class="text-red-500 text-sm mt-2">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        {{-- HARGA --}}
                        <div>

                            <label class="block text-sm font-medium text-slate-700 mb-2">

                                Harga Jasa

                            </label>

                            <input type="text" id="harga_display" value="{{ old('harga') }}" placeholder="0"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3
    focus:border-teal-500 focus:ring-4 focus:ring-teal-100">

                            <input type="hidden" name="harga" id="harga" value="{{ old('harga') }}">

                            @error('harga')
                                <p class="text-red-500 text-sm mt-2">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        {{-- DESKRIPSI --}}
                        <div class="lg:col-span-2">

                            <label class="block text-sm font-medium text-slate-700 mb-2">

                                Deskripsi Jasa

                            </label>

                            <textarea name="deskripsi" rows="5" placeholder="Masukkan deskripsi jasa..."
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3
                                focus:border-teal-500 focus:ring-4 focus:ring-teal-100 resize-none">{{ old('deskripsi') }}</textarea>

                            @error('deskripsi')
                                <p class="text-red-500 text-sm mt-2">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                    </div>

                </div>

                {{-- ACTION BAR --}}
                <div class="sticky bottom-0 bg-white border-t border-slate-200 p-6 flex justify-end gap-3">

                    <a href="{{ route('jasa.index') }}"
                        class="px-6 py-3 rounded-2xl border border-slate-300 text-slate-700 hover:bg-slate-100 transition">

                        Batal

                    </a>

                    <button type="submit"
                        class="px-8 py-3 rounded-2xl bg-teal-600 hover:bg-teal-700 text-white font-medium shadow-lg shadow-teal-500/20 transition">

                        Simpan Jasa

                    </button>

                </div>

            </form>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const unitUsaha = document.getElementById('unit_usaha_id');
            const previewKode = document.getElementById('preview_kode_jasa');

            function updatePreview() {

                const selected =
                    unitUsaha.options[unitUsaha.selectedIndex];

                if (selected && selected.dataset.kode) {
                    previewKode.value =
                        selected.dataset.kode + '-JSA';
                } else {
                    previewKode.value = '-';
                }

            }

            updatePreview();
            unitUsaha.addEventListener('change', updatePreview);

            // Cleave Harga Jasa
            const harga = new Cleave('#harga_display', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand',
                delimiter: '.',
                numeralDecimalMark: ','
            });

            // sync hidden input
            document.getElementById('harga_display')
                .addEventListener('input', function() {
                    document.getElementById('harga').value =
                        harga.getRawValue();
                });

        });
    </script>

</x-app-layout>
