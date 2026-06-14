<x-app-layout>

    <x-slot name="header">
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-800">
                Laporan Laba Rugi
            </h2>
            <p class="text-sm text-gray-500">
                Ringkasan keuangan BUMDes
            </p>
        </div>
    </x-slot>

    <div class="p-6">

        {{-- FILTER --}}
        <div class="bg-white p-6 rounded-2xl shadow mb-6">

            <form method="GET" class="grid md:grid-cols-3 gap-4">

                <input type="date" name="tanggal_awal" class="border rounded-xl px-4 py-2"
                    value="{{ request('tanggal_awal') }}">

                <input type="date" name="tanggal_akhir" class="border rounded-xl px-4 py-2"
                    value="{{ request('tanggal_akhir') }}">

                <button class="bg-blue-700 text-white rounded-xl">
                    Filter
                </button>

            </form>

        </div>

        {{-- CARD --}}
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-4">

            <div class="bg-white p-5 rounded-2xl shadow">
                <p class="text-gray-500">Total Penjualan</p>
                <h3 class="text-xl font-bold text-green-600">
                    Rp {{ number_format($totalPenjualan, 0, ',', '.') }}
                </h3>
            </div>

            <div class="bg-white p-5 rounded-2xl shadow">
                <p class="text-gray-500">Total Pembelian</p>
                <h3 class="text-xl font-bold text-red-600">
                    Rp {{ number_format($totalPembelian, 0, ',', '.') }}
                </h3>
            </div>

            <div class="bg-white p-5 rounded-2xl shadow">
                <p class="text-gray-500">Laba Kotor</p>
                <h3 class="text-xl font-bold text-blue-600">
                    Rp {{ number_format($labaKotor, 0, ',', '.') }}
                </h3>
            </div>

            <div class="bg-white p-5 rounded-2xl shadow">
                <p class="text-gray-500">Laba Bersih</p>
                <h3 class="text-xl font-bold text-purple-600">
                    Rp {{ number_format($labaBersih, 0, ',', '.') }}
                </h3>
            </div>

        </div>

    </div>

</x-app-layout>
