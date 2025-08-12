<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') - Ahlinya Retail Store</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-lg">
            <div class="p-6 border-b">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-store text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">Ahlinya Retail</h1>
                        <p class="text-sm text-gray-500">Store Management</p>
                    </div>
                </div>
            </div>

            <nav class="p-6">
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600 border-r-2 border-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
                            <i class="fas fa-chart-pie w-5"></i>
                            <span class="font-medium">Dashboard</span>
                        </a>
                    </li>
                    
                    <!-- Database Barang -->
                    <li class="pt-4">
                        <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Database Barang</h3>
                        <ul class="space-y-1">
                            <li>
                                <a href="{{ route('barang.index') }}" class="flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('barang.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
                                    <i class="fas fa-box w-5"></i>
                                    <span>Daftar Barang</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('barang.create') }}" class="flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('barang.create') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
                                    <i class="fas fa-plus w-5"></i>
                                    <span>Tambah Barang</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Database Pelanggan -->
                    <li class="pt-4">
                        <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Database Pelanggan</h3>
                        <ul class="space-y-1">
                            <li>
                                <a href="{{ route('pelanggan.index') }}" class="flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('pelanggan.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
                                    <i class="fas fa-users w-5"></i>
                                    <span>Daftar Pelanggan</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('pelanggan.create') }}" class="flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('pelanggan.create') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
                                    <i class="fas fa-user-plus w-5"></i>
                                    <span>Tambah Pelanggan</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('member.index') }}" class="flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('member.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
                                    <i class="fas fa-star w-5"></i>
                                    <span>Member Management</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Transaksi -->
                    <li class="pt-4">
                        <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Transaksi</h3>
                        <ul class="space-y-1">
                            <li>
                                <a href="{{ route('transaksi.create') }}" class="flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('transaksi.create') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
                                    <i class="fas fa-cash-register w-5"></i>
                                    <span>Kasir</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('transaksi.index') }}" class="flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('transaksi.index') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
                                    <i class="fas fa-receipt w-5"></i>
                                    <span>Riwayat Transaksi</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Laporan -->
                    <li class="pt-4">
                        <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Laporan</h3>
                        <ul class="space-y-1">
                            <li>
                                <a href="{{ route('laporan.index') }}" class="flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('laporan.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
                                    <i class="fas fa-chart-bar w-5"></i>
                                    <span>Laporan Penjualan</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col">
            <!-- Top Header -->
            <header class="bg-white shadow-sm border-b px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">@yield('page-title')</h2>
                        <p class="text-gray-600">@yield('page-description')</p>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <!-- Search Global -->
                        <div class="relative">
                            <input type="text" placeholder="Cari barang, pelanggan..." class="w-80 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <i class="fas fa-search absolute right-3 top-3 text-gray-400"></i>
                        </div>
                        
                        <!-- Profile Dropdown -->
                        <div class="relative">
                            <button class="flex items-center space-x-2 p-2 rounded-lg hover:bg-gray-50">
                                <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-white text-sm"></i>
                                </div>
                                <span class="text-gray-700 font-medium">Admin</span>
                                <i class="fas fa-chevron-down text-gray-400 text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="flex-1 p-6">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Toast Notifications -->
    <div id="toast-container" class="fixed top-4 right-4 space-y-2 z-50">
        <!-- Toast notifications will be dynamically inserted here -->
    </div>

    @stack('scripts')
</body>
</html>
