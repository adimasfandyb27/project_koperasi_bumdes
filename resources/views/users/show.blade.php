<x-app-layout>

    <x-slot name="header">
        <div class="mt-16 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Detail Anggota
                </h2>

                <p class="text-sm text-gray-500">
                    Informasi lengkap data anggota
                </p>
            </div>

            <a href="{{ route('data_anggota.index') }}"
                class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-3 rounded-xl shadow-md">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="p-6">

        <div class="bg-white rounded-2xl shadow-lg p-6">

            <!-- Foto -->
            <div class="flex justify-center mb-6">
                <div class="w-20 h-20">
                    <img src="{{ $anggota->foto ? asset('uploads/anggota/' . $anggota->foto) : asset('default.png') }}"
                        class="w-full h-full rounded-full object-cover border-2 border-blue-500">
                </div>
            </div>

            <!-- Data -->
            <div class="grid md:grid-cols-2 gap-6">

                <div>
                    <p class="text-gray-500 text-sm">Nama</p>
                    <p class="font-semibold text-lg">{{ $anggota->nama }}</p>
                </div>

                <div>
                    <p class="text-gray-500 text-sm">NIK</p>
                    <p class="font-semibold text-lg">{{ $anggota->nik }}</p>
                </div>

                <div>
                    <p class="text-gray-500 text-sm">Tempat Lahir</p>
                    <p class="font-semibold text-lg">{{ $anggota->tempat_lahir }}</p>
                </div>

                <div>
                    <p class="text-gray-500 text-sm">Tanggal Lahir</p>
                    <p class="font-semibold text-lg">{{ $anggota->tanggal_lahir }}</p>
                </div>

                <div>
                    <p class="text-gray-500 text-sm">No HP</p>
                    <p class="font-semibold text-lg">{{ $anggota->no_hp }}</p>
                </div>

                <div>
                    <p class="text-gray-500 text-sm">Jenis Kelamin</p>
                    <p class="font-semibold text-lg">{{ $anggota->jenis_kelamin }}</p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-gray-500 text-sm">Alamat</p>
                    <p class="font-semibold text-lg">{{ $anggota->alamat }}</p>
                </div>

                <div>
                    <p class="text-gray-500 text-sm">Status</p>
                    <p>
                        @if ($anggota->status == 1)
                            <span class="text-green-600 font-semibold">Aktif</span>
                        @else
                            <span class="text-red-600 font-semibold">Nonaktif</span>
                        @endif
                    </p>
                </div>

            </div>

        </div>

    </div>

</x-app-layout>
