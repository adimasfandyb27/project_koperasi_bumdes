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
                        Tambah Unit Usaha
                    </h2>

                    <p class="text-emerald-100 mt-2">
                        Tambahkan satu atau beberapa unit usaha sekaligus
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

        <div class="bg-white/90 backdrop-blur-xl border border-slate-200 rounded-3xl shadow-xl overflow-hidden">

            <div x-data="usahaForm()">

                <!-- Tombol tambah -->
                <div
                    class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 p-6 border-b border-slate-200">

                    <div>

                        <h3 class="text-xl font-bold text-slate-900">
                            Input Data Unit Usaha
                        </h3>

                        <p class="text-sm text-slate-500 mt-1">
                            Maksimal 5 unit usaha dalam satu transaksi
                        </p>

                    </div>

                    <div class="flex items-center gap-4">

                        <div class="px-4 py-2 rounded-2xl bg-slate-100 text-slate-700 text-sm">

                            Total :
                            <span class="font-bold" x-text="rows.length"></span>
                            /
                            <span x-text="maxRows"></span>

                        </div>

                        <button type="button" @click="addRow" :disabled="rows.length >= maxRows"
                            :class="rows.length >= maxRows ?
                                'bg-slate-300 cursor-not-allowed' :
                                'bg-emerald-600 hover:bg-emerald-700'"
                            class="text-white px-5 py-3 rounded-2xl shadow-md transition">

                            + Tambah Usaha

                        </button>

                    </div>

                </div>

                {{-- @if ($errors->any())
                    <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-4">
                        <h3 class="font-semibold text-red-700 mb-2">
                            Terjadi kesalahan:
                        </h3>

                        <ul class="list-disc list-inside text-red-600">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif --}}

                <form action="{{ route('unit_usaha.store') }}" method="POST">

                    @csrf

                    <div class="space-y-4">

                        <template x-for="(item, index) in rows" :key="index">

                            <div
                                class="relative border border-slate-200 bg-slate-50/50 rounded-3xl p-6 shadow-sm hover:shadow-lg transition">

                                <!-- Header Card -->
                                <div class="flex items-center justify-between mb-6">

                                    <div>

                                        <h4 class="font-semibold text-slate-900">
                                            Unit Usaha #<span x-text="index + 1"></span>
                                        </h4>

                                        <p class="text-sm text-slate-500">
                                            Informasi usaha
                                        </p>

                                    </div>

                                    <button type="button" @click="removeRow(index)" x-show="rows.length > 1"
                                        class="w-10 h-10 rounded-xl bg-red-100 text-red-600 hover:bg-red-200 transition">

                                        ✕

                                    </button>

                                </div>

                                <!-- Form Grid -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                    <!-- Kode Usaha -->
                                    <div>

                                        <label class="block text-sm font-medium text-slate-700 mb-2">
                                            Kode Usaha
                                        </label>

                                        <input type="text" :name="'usahas[' + index + '][kode]'"
                                            placeholder="Masukkan kode usaha"
                                            class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3
                           focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100
                           outline-none transition">

                                    </div>

                                    <!-- Nama Usaha -->
                                    <div>

                                        <label class="block text-sm font-medium text-slate-700 mb-2">
                                            Nama Usaha
                                        </label>

                                        <input type="text" :name="'usahas[' + index + '][nama_usaha]'"
                                            placeholder="Masukkan nama usaha"
                                            class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3
                           focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100
                           outline-none transition">

                                    </div>

                                    <!-- Jenis Usaha -->
                                    <div>

                                        <label class="block text-sm font-medium text-slate-700 mb-2">
                                            Jenis Usaha
                                        </label>

                                        <input type="text" :name="'usahas[' + index + '][jenis_usaha]'"
                                            placeholder="Contoh: Pertanian"
                                            class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3
                           focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100
                           outline-none transition">

                                    </div>

                                    <!-- Status -->
                                    <div>

                                        <label class="block text-sm font-medium text-slate-700 mb-2">
                                            Status Usaha
                                        </label>

                                        <select :name="'usahas[' + index + '][status]'"
                                            class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3
                           focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100
                           outline-none transition">

                                            <option value="1">
                                                Aktif
                                            </option>

                                            <option value="0">
                                                Nonaktif
                                            </option>

                                        </select>

                                    </div>

                                    <!-- Deskripsi -->
                                    <div class="md:col-span-2">

                                        <label class="block text-sm font-medium text-slate-700 mb-2">
                                            Deskripsi Usaha
                                        </label>

                                        <textarea :name="'usahas[' + index + '][deskripsi]'" rows="4" placeholder="Masukkan deskripsi usaha"
                                            class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3
                           focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100
                           outline-none resize-none transition"></textarea>

                                    </div>

                                </div>

                            </div>

                        </template>

                    </div>

                    <!-- Button submit -->
                    <div class="sticky bottom-0 bg-white border-t border-slate-200 p-6 mt-8 flex justify-end gap-3">

                        <a href="{{ route('unit_usaha.index') }}"
                            class="px-6 py-3 rounded-2xl border border-slate-300 text-slate-700 hover:bg-slate-100 transition">

                            Batal

                        </a>

                        <button type="submit"
                            class="px-8 py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-medium shadow-lg transition">

                            Simpan Semua Data

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <!-- Alpine JS -->
    <script>
        function usahaForm() {
            return {
                maxRows: 5,

                rows: [{
                    kode: '',
                    nama_usaha: '',
                    jenis_usaha: '',
                    deskripsi: '',
                    status: ''
                }],

                addRow() {
                    if (this.rows.length < this.maxRows) {
                        this.rows.push({
                            kode: '',
                            nama_usaha: '',
                            jenis_usaha: '',
                            deskripsi: '',
                            status: ''
                        });
                    }
                },

                removeRow(index) {
                    this.rows.splice(index, 1);
                }
            }
        }
    </script>

    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {

                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: @json($errors->first()),
                    showConfirmButton: false,
                    timer: 4000,
                    timerProgressBar: true
                });

            });
        </script>
    @endif
</x-app-layout>
