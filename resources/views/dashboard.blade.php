<x-app-layout>
    {{-- <x-slot name="header">
        <div>
            <h2 class=" mt-16 text-2xl font-bold text-gray-800">
                Dashboard
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Selamat datang kembali, {{ Auth::user()->name }}
            </p>
        </div>
    </x-slot> --}}

    <div
        class="relative p-8 min-h-screen space-y-10 overflow-hidden bg-gradient-to-br from-blue-50 via-white to-indigo-50">

        <!-- BACKGROUND MESH -->
        <div class="absolute top-[-200px] right-[-200px] w-[600px] h-[600px] bg-blue-400/10 blur-3xl rounded-full -z-10">
        </div>
        <div
            class="absolute bottom-[-200px] left-[-200px] w-[600px] h-[600px] bg-indigo-400/10 blur-3xl rounded-full -z-10">
        </div>

        <!-- HEADER -->
        <div class="rounded-3xl bg-white/60 backdrop-blur-xl border border-white/30 shadow-sm p-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

                <!-- LEFT -->
                <div>
                    <h1 class="text-3xl font-semibold tracking-tight text-gray-800">
                        Dashboard
                    </h1>

                    <p class="text-gray-500 mt-1">
                        Welcome back,
                        <span class="font-medium text-gray-700">
                            {{ Auth::user()->name }}
                        </span>
                    </p>
                </div>

                <!-- RIGHT -->
                <div class="flex flex-col items-start lg:items-end gap-3">

                    <div class="text-sm text-gray-500">
                        Last update:
                        <span class="text-gray-800 font-medium">
                            Realtime
                        </span>
                    </div>

                    <div class="flex flex-wrap gap-2">

                        <a href="?period=today"
                            class="px-4 py-2 rounded-xl text-sm font-medium transition
                    {{ request('period', 'today') == 'today'
                        ? 'bg-blue-600 text-white shadow'
                        : 'bg-white hover:bg-blue-50 border border-gray-200' }}">
                            Hari Ini
                        </a>

                        <a href="?period=week"
                            class="px-4 py-2 rounded-xl text-sm font-medium transition
                    {{ request('period') == 'week'
                        ? 'bg-blue-600 text-white shadow'
                        : 'bg-white hover:bg-blue-50 border border-gray-200' }}">
                            Minggu Ini
                        </a>

                        <a href="?period=month"
                            class="px-4 py-2 rounded-xl text-sm font-medium transition
                    {{ request('period') == 'month'
                        ? 'bg-blue-600 text-white shadow'
                        : 'bg-white hover:bg-blue-50 border border-gray-200' }}">
                            Bulan Ini
                        </a>

                        <a href="?period=year"
                            class="px-4 py-2 rounded-xl text-sm font-medium transition
                    {{ request('period') == 'year'
                        ? 'bg-blue-600 text-white shadow'
                        : 'bg-white hover:bg-blue-50 border border-gray-200' }}">
                            Tahun Ini
                        </a>

                    </div>

                </div>

            </div>
        </div>

        <!-- KPI CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">

            @foreach ($kpis as $kpi)
                <div
                    class="h-full min-h-[140px]
                    bg-white/60 backdrop-blur-xl
                    border border-white/30
                    rounded-2xl p-6 shadow-sm
                    hover:shadow-lg transition">

                    <p class="text-gray-500 text-sm">
                        {{ $kpi['label'] }}
                    </p>

                    <h2 class="text-3xl font-bold mt-2">
                        {{ $kpi['value'] }}
                    </h2>

                    <div class="mt-4 flex items-center gap-2">

                        <span class="text-green-600 text-sm font-medium">
                            +12%
                        </span>

                        <span class="text-gray-400 text-xs">
                            dibanding bulan lalu
                        </span>

                    </div>

                </div>
            @endforeach

        </div>
        
        <!-- QUICK ACTION -->
        <div class="flex flex-wrap gap-3">

            <a href="{{ route('data_anggota.create') }}"
                class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md transition">
                <div class="text-2xl mb-2">👤</div>
                <div class="font-medium">Tambah Anggota</div>
            </a>

            <a href="{{ route('product.create') }}"
                class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md transition">
                <div class="text-2xl mb-2">📦</div>
                <div class="font-medium">Tambah Produk</div>
            </a>

            <a href="{{ route('sales.create') }}" class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md transition">
                <div class="text-2xl mb-2">💰</div>
                <div class="font-medium">Input Penjualan</div>
            </a>

            <a href="{{ route('purchase.create') }}"
                class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md transition">
                <div class="text-2xl mb-2">🛒</div>
                <div class="font-medium">Input Pembelian</div>
            </a>

        </div>

        <div class="grid lg:grid-cols-12 gap-6">

            <!-- TRANSAKSI TERBARU -->
            <div
                class="lg:col-span-4
        bg-white/70 backdrop-blur-xl
        border border-white/30
        rounded-2xl p-6 shadow-sm">

                <div class="flex items-center justify-between mb-5">

                    <div>
                        <h3 class="font-semibold text-gray-800">
                            Transaksi Terbaru
                        </h3>

                        <p class="text-sm text-gray-500">
                            Aktivitas penjualan terbaru
                        </p>
                    </div>

                    <span class="text-xs text-gray-400">
                        {{ $recentTransactions->count() }} data
                    </span>

                </div>

                <div class="space-y-3 max-h-[350px] overflow-y-auto pr-2">

                    @foreach ($recentTransactions as $trx)
                        <div class="p-3 rounded-xl border border-gray-100 hover:bg-gray-50 transition">

                            <div class="flex justify-between items-center">

                                <span class="font-medium text-gray-700">
                                    #{{ $trx->kode_penjualan }}
                                </span>

                                <span class="font-semibold text-emerald-600">
                                    Rp {{ number_format($trx->total) }}
                                </span>

                            </div>

                            <div class="mt-1 text-xs text-gray-500">
                                {{ $trx->created_at->diffForHumans() }}
                            </div>

                        </div>
                    @endforeach

                </div>

            </div>

            <!-- RINGKASAN + TARGET -->
            <div
                class="lg:col-span-8
        bg-white/70 backdrop-blur-xl
        border border-white/30
        rounded-2xl p-6 shadow-sm">

                <div class="flex flex-col xl:flex-row gap-8">

                    <!-- SUMMARY -->
                    <div class="flex-1">

                        <div class="flex items-center justify-between mb-6">

                            <div>
                                <h3 class="font-semibold text-gray-800">
                                    Ringkasan Hari Ini
                                </h3>

                                <p class="text-sm text-gray-500">
                                    Statistik operasional harian
                                </p>
                            </div>

                            <span class="text-xs text-gray-500">
                                {{ now()->format('d M Y') }}
                            </span>

                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

                            <!-- PENJUALAN -->
                            <div class="bg-slate-50 rounded-xl p-4">
                                <p class="text-xs text-gray-500 mb-1">
                                    Penjualan
                                </p>

                                <h4 class="text-lg font-bold text-gray-800">
                                    Rp {{ number_format($totalSales) }}
                                </h4>
                            </div>

                            <!-- PEMBELIAN -->
                            <div class="bg-slate-50 rounded-xl p-4">
                                <p class="text-xs text-gray-500 mb-1">
                                    Pembelian
                                </p>

                                <h4 class="text-lg font-bold text-gray-800">
                                    Rp {{ number_format($totalPurchase) }}
                                </h4>
                            </div>

                            <!-- LABA -->
                            <div class="bg-emerald-50 rounded-xl p-4">
                                <p class="text-xs text-emerald-600 mb-1">
                                    Laba
                                </p>

                                <h4 class="text-lg font-bold text-emerald-700">
                                    Rp {{ number_format($totalProfit) }}
                                </h4>
                            </div>

                            <!-- TRANSAKSI -->
                            <div class="bg-blue-50 rounded-xl p-4">
                                <p class="text-xs text-blue-600 mb-1">
                                    Transaksi
                                </p>

                                <h4 class="text-lg font-bold text-blue-700">
                                    {{ $totalTransactions }}
                                </h4>
                            </div>

                        </div>

                    </div>

                    <!-- TARGET -->
                    <div
                        class="xl:w-80 shrink-0
                border-t xl:border-t-0 xl:border-l
                border-gray-100
                pt-6 xl:pt-0 xl:pl-6">

                        <div class="flex items-center justify-between mb-3">

                            <div>
                                <h3 class="font-semibold text-gray-800">
                                    Target Bulan
                                </h3>

                                <p class="text-sm text-gray-500">
                                    Progress penjualan
                                </p>
                            </div>

                            <span class="text-3xl font-bold text-blue-600">
                                {{ $targetPercent }}%
                            </span>

                        </div>

                        <div class="mt-6">

                            <div class="h-3 bg-gray-100 rounded-full overflow-hidden">

                                <div class="h-full bg-blue-600 rounded-full transition-all duration-700"
                                    style="width: {{ $targetPercent }}%">
                                </div>

                            </div>

                            <div class="mt-3 text-sm text-gray-500">

                                Rp {{ number_format($currentSales) }}

                                <span class="mx-1">/</span>

                                Rp {{ number_format($targetSales) }}

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- MAIN CHARTS -->
        <div class="grid lg:grid-cols-2 gap-6">

            <!-- SALES VS PURCHASE -->
            <div class="bg-white/70 backdrop-blur-xl border border-white/30 rounded-2xl p-7 shadow-sm">

                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Penjualan vs Pembelian
                    </h3>

                    <p class="text-sm text-gray-500">
                        Perbandingan transaksi penjualan dan pembelian per periode
                    </p>
                </div>

                <div class="h-[350px]">
                    <canvas id="chartSalesPurchase"></canvas>
                </div>

            </div>

            <!-- PROFIT -->
            <div class="bg-white/70 backdrop-blur-xl border border-white/30 rounded-2xl p-7 shadow-sm">

                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Trend Laba Rugi
                    </h3>

                    <p class="text-sm text-gray-500">
                        Monitoring pertumbuhan profit usaha
                    </p>
                </div>

                <div class="h-[350px]">
                    <canvas id="chartProfit"></canvas>
                </div>

            </div>

        </div>

        <!-- SECONDARY CHARTS -->
        <div class="grid lg:grid-cols-3 gap-6">

            <div class="bg-white/70 backdrop-blur-xl border border-white/30 rounded-2xl p-6 shadow-sm">

                <div class="mb-5">
                    <h3 class="font-semibold text-gray-800">
                        Top Produk
                    </h3>

                    <p class="text-sm text-gray-500">
                        Produk dengan penjualan tertinggi
                    </p>
                </div>

                <div class="space-y-4">

                    @foreach ($topProducts as $index => $item)
                        <div>

                            <div class="flex justify-between mb-2">

                                <div class="flex items-center gap-2">
                                    <span
                                        class="w-6 h-6 rounded-full bg-indigo-100 text-indigo-700 text-xs flex items-center justify-center font-semibold">
                                        {{ $index + 1 }}
                                    </span>

                                    <span class="text-sm font-medium">
                                        {{ $item->nama_produk }}
                                    </span>
                                </div>

                                <span class="text-sm text-gray-600">
                                    {{ $item->total_sold }}
                                </span>

                            </div>

                            <div class="w-full bg-gray-100 h-2 rounded-full">

                                <div class="bg-indigo-600 h-2 rounded-full"
                                    style="width: {{ min(($item->total_sold / $topProducts[0]->total_sold) * 100, 100) }}%">
                                </div>

                            </div>

                        </div>
                    @endforeach

                </div>

            </div>

            <di<div class="bg-white/70 backdrop-blur-xl border border-white/30 rounded-2xl p-6 shadow-sm">

                <div class="mb-5">
                    <h3 class="font-semibold text-gray-800">
                        Stock Alert
                    </h3>

                    <p class="text-sm text-gray-500">
                        Produk yang perlu segera direstock
                    </p>
                </div>

                <div class="space-y-3">

                    @foreach ($lowStocks as $item)
                        <div class="flex justify-between items-center p-3 rounded-xl bg-red-50 border border-red-100">

                            <span class="font-medium text-gray-700">
                                {{ $item->nama_produk }}
                            </span>

                            <span class="px-2 py-1 rounded-lg text-xs font-semibold bg-red-100 text-red-700">
                                {{ $item->stok }} pcs
                            </span>

                        </div>
                    @endforeach

                </div>

        </div>

        {{-- <div class="bg-white/70 backdrop-blur-xl border border-white/30 rounded-2xl p-7 shadow-sm">

            <div class="mb-5">
                <h3 class="font-semibold text-gray-800">
                    Unit Performance
                </h3>

                <p class="text-sm text-gray-500">
                    Total penjualan berdasarkan unit usaha
                </p>
            </div>

            <div class="h-[300px]">
                <canvas id="chartUnitSales"></canvas>
            </div>

        </div> --}}

    </div>

    <!-- BOTTOM GRID -->
    <div class="grid lg:grid-cols-3 gap-6">

        <!-- ACTIVITY FEED -->
        <div class="lg:col-span-2 bg-white/60 backdrop-blur-xl border border-white/30 rounded-2xl p-7 shadow-sm">

            <div class="flex justify-between mb-6">

                <h3 class="font-semibold text-gray-800">
                    Recent Activity
                </h3>

                <span class="text-xs text-gray-500">
                    {{ $activities->count() }} aktivitas
                </span>

            </div>

            <div class="space-y-5 max-h-[450px] overflow-y-auto pr-2">

                @foreach ($activities as $activity)
                    <div class="flex gap-4">

                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center shrink-0">

                            @if ($activity->event == 'created')
                                ➕
                            @elseif($activity->event == 'updated')
                                ✏️
                            @elseif($activity->event == 'deleted')
                                🗑️
                            @endif

                        </div>

                        <div>

                            <p class="font-medium text-gray-800">
                                {{ $activity->description }}
                            </p>

                            <p class="text-xs text-gray-500 mt-1">
                                {{ $activity->causer?->name ?? 'System' }}
                            </p>

                            <p class="text-xs text-gray-400">
                                {{ $activity->created_at->diffForHumans() }}
                            </p>

                        </div>

                    </div>
                @endforeach

            </div>

        </div>

        <!-- INFO PANEL -->
        <div class="bg-white/60 backdrop-blur-xl border border-white/30 rounded-2xl p-7 shadow-sm h-full">

            <h3 class="font-semibold mb-5">
                System Information
            </h3>

            <div class="space-y-4">

                <div class="flex justify-between">
                    <span>Version</span>
                    <span>1.0.0</span>
                </div>

                <div class="flex justify-between">
                    <span>Total User</span>
                    <span>{{ $totalUsers }}</span>
                </div>

                <div class="flex justify-between">
                    <span>Database</span>
                    <span class="text-green-600">
                        Connected
                    </span>
                </div>

                <div class="flex justify-between">
                    <span>Last Backup</span>
                    <span>2 Jam Lalu</span>
                </div>

            </div>

        </div>

    </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const months = @json($months);
        const sales = @json($salesData);
        const purchase = @json($purchaseData);
        const topProducts = @json($topProducts);



        // ======================
        // CHART: SALES VS PURCHASE
        // ======================
        new Chart(document.getElementById('chartSalesPurchase'), {
            type: 'bar',
            data: {
                labels: months,
                datasets: [{
                        label: 'Penjualan',
                        data: sales,
                        backgroundColor: '#3B82F6'
                    },
                    {
                        label: 'Pembelian',
                        data: purchase,
                        backgroundColor: '#F97316'
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                }
            }
        });

        // ======================
        // CHART: PROFIT
        // ======================
        const profit = sales.map((val, i) => val - purchase[i]);

        new Chart(document.getElementById('chartProfit'), {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Laba Rugi',
                    data: profit,
                    borderColor: '#10B981',
                    backgroundColor: 'rgba(16,185,129,0.2)',
                    fill: true,
                    tension: 0.4
                }]
            }
        });

        const productLabels = topProducts.map(item => item.nama_produk);
        const productValues = topProducts.map(item => item.total_sold);

        new Chart(document.getElementById('chartTopProducts'), {
            type: 'bar',
            data: {
                labels: productLabels,
                datasets: [{
                    label: 'Total Terjual',
                    data: productValues,
                    backgroundColor: '#6366F1',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + ' pcs';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });

        const stockProducts = @json($stockProducts);

        const labels = stockProducts.map(item => item.nama_produk);
        const data = stockProducts.map(item => item.stok);

        new Chart(document.getElementById('chartStockAlert'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Stok Produk',
                    data: data,
                    backgroundColor: function(context) {
                        const value = context.raw;

                        if (value <= 10) return '#EF4444'; // merah (kritikal)
                        if (value <= 30) return '#F59E0B'; // kuning (menipis)
                        return '#10B981'; // hijau (aman)
                    },
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Stok: ' + context.parsed.y;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });

        const unitSales = @json($unitSales);

        const unitlabels = unitSales.map(item => item.nama_usaha);
        const unitData = unitSales.map(item => item.total_sales);

        new Chart(document.getElementById('chartUnitSales'), {
            type: 'bar',
            data: {
                labels: unitlabels,
                datasets: [{
                    label: 'Total Penjualan',
                    data: unitData,
                    backgroundColor: '#3B82F6',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + context.parsed.y.toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</x-app-layout>
