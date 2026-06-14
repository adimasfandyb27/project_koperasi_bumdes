@php

    $usahaMenus = [
        [
            'route' => 'unit_usaha.index',
            'label' => 'Unit Usaha',
            'permission' => 'unit-usaha.view',
        ],
        [
            'route' => 'product.index',
            'label' => 'Product',
            'permission' => 'product.view',
        ],
        [
            'route' => 'jasa.index',
            'label' => 'Jasa',
            'permission' => 'jasa.view',
        ],
        [
            'route' => 'aset.index',
            'label' => 'Aset',
            'permission' => 'aset.view',
        ],
        [
            'route' => 'lahan.index',
            'label' => 'Lahan',
            'permission' => 'lahan.view',
        ],
        [
            'route' => 'supplier.index',
            'label' => 'Supplier',
            'permission' => 'supplier.view',
        ],
    ];

@endphp

<aside class="fixed top-0 left-0 w-72 h-screen bg-slate-950 text-slate-200
    border-r border-slate-800 flex flex-col">

    <!-- BRAND -->
    <div class="px-6 py-5 border-b border-slate-800">
        <div class="flex items-center gap-3">

            <div class="w-10 h-10 rounded-lg bg-white flex items-center justify-center">
                <img src="{{ asset('images/logo2.png') }}" class="w-8 h-8">
            </div>

            <div>
                <h2 class="text-sm font-semibold text-white">
                    Koperasi BUMDes
                </h2>
                <p class="text-xs text-slate-400">
                    Admin Panel
                </p>
            </div>

        </div>
    </div>

    <!-- USER -->
    <div class="px-6 py-4 border-b border-slate-800">

        <div class="flex items-center gap-3">

            <!-- Avatar -->
            @if (Auth::user()->photo)
                <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="{{ Auth::user()->name }}"
                    class="w-10 h-10 rounded-full object-cover border border-slate-700">
            @else
                <div
                    class="w-10 h-10 rounded-full
                bg-gradient-to-br from-blue-500 to-indigo-600
                flex items-center justify-center
                text-sm font-bold text-white">

                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}

                </div>
            @endif

            <!-- User Info -->
            <div class="min-w-0">

                <p class="text-sm font-semibold text-white truncate">
                    {{ Auth::user()->name }}
                </p>

                <div class="flex items-center gap-2 mt-1">

                    <span
                        class="inline-flex items-center px-2 py-0.5 rounded-md
        text-[10px] font-medium
        bg-blue-500/15 text-blue-300 border border-blue-500/20">

                        {{ Auth::user()->role_name }}

                    </span>

                </div>

            </div>

        </div>

    </div>

    <!-- NAV -->
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-6 scrollbar-modern scroll-fade">

        @can('dashboard.view')
            <!-- DASHBOARD -->
            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition
   {{ request()->routeIs('dashboard') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800/50 text-slate-300' }}">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7m-9 11V9m0 0H5m7 0h7" />
                </svg>

                <span>Dashboard</span>
            </a>
        @endcan

        @canany(['anggota.view', 'unit-usaha.view', 'product.view', 'jasa.view', 'aset.view', 'lahan.view',
            'supplier.view'])

            <div class="space-y-1">

                <p class="px-3 text-[11px] uppercase text-slate-500 tracking-widest">
                    Master Data
                </p>

                @can('anggota.view')
                    <a href="{{ route('data_anggota.index') }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition
        {{ request()->routeIs('data_anggota.*') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800/50 text-slate-300' }}">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5V4H2v16h5m10 0v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4m10 0H7" />
                        </svg>

                        <span>Data Anggota</span>
                    </a>
                @endcan

                @canany(['unit-usaha.view', 'product.view', 'jasa.view', 'aset.view', 'lahan.view', 'supplier.view'])
                    <div x-data="{ open: {{ request()->routeIs('unit_usaha.*', 'product.*', 'jasa.*', 'aset.*', 'lahan.*', 'supplier.*') ? 'true' : 'false' }} }">

                        <button @click="open = !open"
                            class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-sm hover:bg-slate-800/50">

                            <div class="flex items-center gap-3">

                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 13V7a2 2 0 00-2-2h-6l-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2h4" />
                                </svg>

                                <span>Data Usaha</span>

                            </div>

                            <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>

                        </button>

                        <div x-show="open" x-transition class="ml-4 mt-1 space-y-1">

                            @foreach ($usahaMenus as $menu)
                                @can($menu['permission'])
                                    <a href="{{ route($menu['route']) }}"
                                        class="block px-3 py-2 rounded-md text-sm
                    {{ request()->routeIs(str_replace('.index', '.*', $menu['route']))
                        ? 'bg-slate-800 text-white'
                        : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">

                                        {{ $menu['label'] }}

                                    </a>
                                @endcan
                            @endforeach

                        </div>

                    </div>
                @endcanany

            </div>

        @endcanany


        <!-- OPERASIONAL -->
        @canany(['sales.view', 'purchase.view'])

            <div class="space-y-1 mt-4">

                <p class="px-3 text-[11px] uppercase text-slate-500 tracking-widest">
                    Operasional
                </p>

                @can('sales.view')
                    <a href="{{ route('sales.index') }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition
        {{ request()->routeIs('sales.*') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800/50 text-slate-300' }}">

                        <!-- ICON PENJUALAN -->
                        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-2.21 0-4 .895-4 2s1.79 2 4 2 4 .895 4 2-1.79 2-4 2m0-10v12" />

                        </svg>

                        <span>Penjualan</span>

                    </a>
                @endcan

                @can('purchase.view')
                    <a href="{{ route('purchase.index') }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition
        {{ request()->routeIs('purchase.*') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800/50 text-slate-300' }}">

                        <!-- ICON PEMBELIAN -->
                        <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18l-2 13H5L3 3z" />

                        </svg>

                        <span>Pembelian</span>

                    </a>
                @endcan

            </div>

        @endcanany

        <!-- LAPORAN -->
        @canany(['laporan.penjualan', 'laporan.pembelian', 'laporan.stok', 'laporan.produk-terlaris',
            'laporan.laba-rugi'])

            <div class="space-y-1">

                <p class="px-3 text-[11px] uppercase text-slate-500 tracking-widest">
                    Laporan
                </p>

                <div x-data="{ open: {{ request()->routeIs('laporan.*') ? 'true' : 'false' }} }">

                    <button @click="open = !open"
                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-sm hover:bg-slate-800/50">

                        <div class="flex items-center gap-3">

                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 17v-6h13v6M9 7h13M5 7h.01M5 17h.01" />

                            </svg>

                            <span>Laporan</span>

                        </div>

                        <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />

                        </svg>

                    </button>

                    <div x-show="open" x-transition class="ml-4 mt-1 space-y-1">

                        @can('laporan.penjualan')
                            <a href="{{ route('laporan.penjualan') }}"
                                class="block px-3 py-2 rounded-md text-sm
                {{ request()->routeIs('laporan.penjualan')
                    ? 'bg-slate-800 text-white'
                    : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">
                                Penjualan
                            </a>
                        @endcan

                        @can('laporan.pembelian')
                            <a href="{{ route('laporan.pembelian') }}"
                                class="block px-3 py-2 rounded-md text-sm
                {{ request()->routeIs('laporan.pembelian')
                    ? 'bg-slate-800 text-white'
                    : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">
                                Pembelian
                            </a>
                        @endcan

                        @can('laporan.stok')
                            <a href="{{ route('laporan.stok') }}"
                                class="block px-3 py-2 rounded-md text-sm
                {{ request()->routeIs('laporan.stok')
                    ? 'bg-slate-800 text-white'
                    : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">
                                Stok
                            </a>
                        @endcan

                        @can('laporan.produk-terlaris')
                            <a href="{{ route('laporan.produk-terlaris') }}"
                                class="block px-3 py-2 rounded-md text-sm
                {{ request()->routeIs('laporan.produk-terlaris')
                    ? 'bg-slate-800 text-white'
                    : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">
                                Produk Terlaris
                            </a>
                        @endcan

                        @can('laporan.laba-rugi')
                            <a href="{{ route('laporan.laba-rugi') }}"
                                class="block px-3 py-2 rounded-md text-sm
                {{ request()->routeIs('laporan.laba-rugi')
                    ? 'bg-slate-800 text-white'
                    : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">
                                Laba Rugi
                            </a>
                        @endcan

                    </div>
'
                </div>

            </div>

        @endcanany

        @canany(['user.manage', 'role.manage', 'permission.manage', 'activity.view'])

            <div class="space-y-1 mt-6">

                <p class="px-3 text-[11px] uppercase text-slate-500 tracking-widest">
                    System
                </p>

                @can('user.manage')
                    <a href="{{ route('users.index') }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition
        {{ request()->routeIs('users.*') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800/50 text-slate-300' }}">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5V4H2v16h5m10 0v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4m10 0H7" />
                        </svg>

                        <span>User</span>
                    </a>
                @endcan

                @can('role.manage')
                    <a href="{{ route('roles.index') }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition
        {{ request()->routeIs('roles.*') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800/50 text-slate-300' }}">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-3.314 0-6 1.343-6 3s2.686 3 6 3 6-1.343 6-3-2.686-3-6-3z" />
                        </svg>

                        <span>Role</span>
                    </a>
                @endcan

                @can('permission.manage')
                    <a href="{{ route('permissions.index') }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition
                        {{ request()->routeIs('permissions.*') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800/50 text-slate-300' }}">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 14l9-5-9-5-9 5 9 5z" />
                        </svg>

                        <span>Permission</span>
                    </a>
                @endcan

                @can('activity.view')
                    <a href="{{ route('activity.index') }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition
   {{ request()->routeIs('activity.*') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800/50 text-slate-300' }}">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-6h13v6M9 7h13M5 7h.01M5 17h.01" />
                        </svg>

                        <span>Activity Logs</span>
                    </a>
                @endcan

            </div>

        @endcanany

    </nav>

    <!-- FOOTER -->
    <div class="border-t border-slate-800 px-6 py-3">
        <p class="text-xs text-slate-500 text-center">
            v1.0 • Koperasi System
        </p>
    </div>

</aside>
