<x-app-layout>

    <x-slot name="header">

        <div
            class="mt-16 relative overflow-hidden rounded-3xl bg-gradient-to-r from-amber-500 via-orange-500 to-red-500 p-8 shadow-xl">

            <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -mr-20 -mt-20">
            </div>

            <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                <div>

                    <div
                        class="inline-flex items-center px-3 py-1 rounded-full bg-white/20 text-white text-xs font-medium mb-3">

                        EDIT DATA ANGGOTA

                    </div>

                    <h2 class="text-3xl font-bold text-white">
                        {{ $anggota->nama }}
                    </h2>

                    <p class="text-orange-100 mt-2">
                        Perbarui informasi anggota koperasi
                    </p>

                </div>

                <a href="{{ route('data_anggota.index') }}"
                    class="inline-flex items-center gap-2 bg-white text-orange-600 px-5 py-3 rounded-2xl font-medium shadow-lg hover:scale-105 transition">

                    ← Kembali

                </a>

            </div>

        </div>

    </x-slot>

    <div class="p-6">

        <div class="bg-white/90 backdrop-blur-xl border border-slate-200 rounded-3xl shadow-xl overflow-hidden">

            <div class="px-8 py-6 border-b border-slate-200 bg-gradient-to-r from-slate-50 to-white">
                <div class="flex items-center justify-between">

                    <div>

                        <h3 class="text-xl font-bold text-slate-900">
                            Form Edit Anggota
                        </h3>

                        <p class="text-sm text-slate-500 mt-1">
                            Perbarui informasi anggota
                        </p>

                    </div>

                    <div
                        class="px-4 py-2 rounded-2xl bg-orange-50 border border-orange-200 text-orange-700 text-sm font-medium">

                        ID #{{ $anggota->id }}

                    </div>

                </div>
            </div>
            <div class="p-8 border-b border-slate-200">

                <div class="flex items-center gap-5">

                    <img id="preview"
                        src="{{ $anggota->foto ? asset('uploads/anggota/' . $anggota->foto) : asset('default.png') }}"
                        class="w-24 h-24 rounded-3xl object-cover shadow-lg">

                    <div>

                        <h4 class="font-semibold text-lg text-slate-900">
                            {{ $anggota->nama }}
                        </h4>

                        <p class="text-sm text-slate-500">
                            NIK : {{ $anggota->nik }}
                        </p>

                        <div class="mt-2">

                            @if ($anggota->status)
                                <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs">

                                    Aktif

                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs">

                                    Nonaktif

                                </span>
                            @endif

                        </div>

                    </div>

                </div>

            </div>

            <form action="{{ route('data_anggota.update', $anggota->id) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')

                {{-- INFORMASI PRIBADI --}}
                <div class="bg-slate-50/70 border border-slate-200 rounded-3xl p-6">

                    <div class="mb-6">
                        <h4 class="text-lg font-semibold text-slate-900">
                            Informasi Pribadi
                        </h4>

                        <p class="text-sm text-slate-500">
                            Data identitas anggota koperasi
                        </p>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Nama Lengkap
                            </label>

                            <input type="text" name="nama" value="{{ old('nama', $anggota->nama) }}"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3.5
                focus:border-orange-500 focus:ring-4 focus:ring-orange-100">

                            @error('nama')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                NIK
                            </label>

                            <input type="text" name="nik" value="{{ old('nik', $anggota->nik) }}"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3.5
                focus:border-orange-500 focus:ring-4 focus:ring-orange-100">

                            @error('nik')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Tempat Lahir
                            </label>

                            <input type="text" name="tempat_lahir"
                                value="{{ old('tempat_lahir', $anggota->tempat_lahir) }}"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3.5
                focus:border-orange-500 focus:ring-4 focus:ring-orange-100">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Tanggal Lahir
                            </label>

                            <input type="date" name="tanggal_lahir"
                                value="{{ old('tanggal_lahir', $anggota->tanggal_lahir) }}"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3.5
                focus:border-orange-500 focus:ring-4 focus:ring-orange-100">
                        </div>

                    </div>

                </div>

                {{-- INFORMASI KONTAK --}}
                <div class="bg-slate-50/70 border border-slate-200 rounded-3xl p-6">

                    <div class="mb-6">
                        <h4 class="text-lg font-semibold text-slate-900">
                            Informasi Kontak
                        </h4>

                        <p class="text-sm text-slate-500">
                            Informasi komunikasi anggota
                        </p>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Nomor HP
                            </label>

                            <input type="text" name="no_hp" value="{{ old('no_hp', $anggota->no_hp) }}"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3.5
                focus:border-orange-500 focus:ring-4 focus:ring-orange-100">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Jenis Kelamin
                            </label>

                            <select name="jenis_kelamin"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3.5
                focus:border-orange-500 focus:ring-4 focus:ring-orange-100">

                                <option value="Laki-laki"
                                    {{ old('jenis_kelamin', $anggota->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>

                                <option value="Perempuan"
                                    {{ old('jenis_kelamin', $anggota->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>

                            </select>
                        </div>

                        <div class="md:col-span-2">

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Alamat
                            </label>

                            <textarea name="alamat" rows="4"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3.5
                focus:border-orange-500 focus:ring-4 focus:ring-orange-100">{{ old('alamat', $anggota->alamat) }}</textarea>

                        </div>

                    </div>

                </div>

                {{-- STATUS & DOKUMEN --}}
                <div class="bg-slate-50/70 border border-slate-200 rounded-3xl p-6">

                    <div class="mb-6">
                        <h4 class="text-lg font-semibold text-slate-900">
                            Status & Dokumen
                        </h4>

                        <p class="text-sm text-slate-500">
                            Pengaturan status keanggotaan
                        </p>
                    </div>

                    <div class="grid lg:grid-cols-2 gap-8">

                        <div>

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Status Anggota
                            </label>

                            <select name="status"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3.5
                focus:border-orange-500 focus:ring-4 focus:ring-orange-100">

                                <option value="1" {{ old('status', $anggota->status) == 1 ? 'selected' : '' }}>
                                    Aktif
                                </option>

                                <option value="0" {{ old('status', $anggota->status) == 0 ? 'selected' : '' }}>
                                    Nonaktif
                                </option>

                            </select>

                        </div>

                        <div>

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Foto Anggota
                            </label>

                            <div class="border-2 border-dashed border-slate-300 rounded-3xl p-6 text-center bg-white">

                                <img id="preview"
                                    src="{{ $anggota->foto ? asset('uploads/anggota/' . $anggota->foto) : asset('default.png') }}"
                                    class="w-24 h-24 rounded-2xl object-cover mx-auto mb-4 shadow">

                                <input type="file" id="foto" name="foto" accept="image/*"
                                    class="block w-full text-sm text-slate-600">

                                <p class="text-xs text-slate-400 mt-3">
                                    Kosongkan jika tidak ingin mengganti foto
                                </p>

                            </div>

                            @error('foto')
                                <p class="text-red-500 text-sm mt-2">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                    </div>

                </div>

                {{-- ACTION BAR --}}
                <div
                    class="sticky bottom-0 bg-white/95 backdrop-blur-xl border border-slate-200 rounded-3xl px-6 py-4 flex justify-end gap-3 shadow-lg">

                    <a href="{{ route('data_anggota.index') }}"
                        class="px-6 py-3 rounded-2xl border border-slate-300 text-slate-700 hover:bg-slate-50 transition">

                        Batal

                    </a>

                    <button type="submit"
                        class="px-8 py-3 rounded-2xl bg-orange-500 hover:bg-orange-600 text-white shadow-lg transition">

                        Update Data

                    </button>

                </div>

            </form>

        </div>
    </div>

    <script>
        document.getElementById('foto')?.addEventListener('change', function(e) {

            const file = e.target.files[0];

            if (file) {
                document.getElementById('preview').src =
                    URL.createObjectURL(file);
            }

        });
    </script>

</x-app-layout>
