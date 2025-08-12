@extends('layouts.app')

@section('title', 'Laporan')
@section('page-title', 'Laporan & Analisis')
@section('page-description', 'Analisis penjualan dan laporan bisnis')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Laporan & Analisis</h1>
            <p class="mt-1 text-sm text-gray-500">Pantau performa bisnis dan analisis penjualan</p>
        </div>
        <div class="mt-4 sm:mt-0 sm:flex-shrink-0 flex space-x-3">
            <button class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <i class="fas fa-download mr-2"></i>
                Export PDF
            </button>
            <button class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                <i class="fas fa-envelope mr-2"></i>
                Email Laporan
            </button>
        </div>
    </div>

    <!-- Period Filter -->
    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
            <div class="flex items-center space-x-4">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-calendar-alt text-gray-400"></i>
                    <span class="text-sm font-medium text-gray-700">Periode:</span>
                </div>
                <select class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option>Hari Ini</option>
                    <option>Kemarin</option>
                    <option>Minggu Ini</option>
                    <option>Bulan Ini</option>
                    <option>Bulan Lalu</option>
                    <option>Custom Range</option>
                </select>
            </div>
            
            <div class="flex items-center space-x-3">
                <input type="date" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ date('Y-m-d', strtotime('-30 days')) }}">
                <span class="text-gray-500">s/d</span>
                <input type="date" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ date('Y-m-d') }}">
                <button class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Terapkan
                </button>
            </div>
        </div>
    </div>

    <!-- Main Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-chart-line text-green-600"></i>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Penjualan</dt>
                            <dd class="flex items-baseline">
                                <div class="text-2xl font-semibold text-gray-900">Rp 2.4 Juta</div>
                                <div class="ml-2 flex items-baseline text-sm font-semibold text-green-600">
                                    <i class="fas fa-arrow-up text-xs mr-1"></i>
                                    12%
                                </div>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <div class="text-sm">
                    <span class="text-gray-600">vs periode sebelumnya</span>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-blue-600"></i>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Jumlah Transaksi</dt>
                            <dd class="flex items-baseline">
                                <div class="text-2xl font-semibold text-gray-900">127</div>
                                <div class="ml-2 flex items-baseline text-sm font-semibold text-green-600">
                                    <i class="fas fa-arrow-up text-xs mr-1"></i>
                                    8%
                                </div>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <div class="text-sm">
                    <span class="text-gray-600">transaksi hari ini</span>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-calculator text-purple-600"></i>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Rata-rata Transaksi</dt>
                            <dd class="flex items-baseline">
                                <div class="text-2xl font-semibold text-gray-900">Rp 18.9K</div>
                                <div class="ml-2 flex items-baseline text-sm font-semibold text-green-600">
                                    <i class="fas fa-arrow-up text-xs mr-1"></i>
                                    3%
                                </div>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <div class="text-sm">
                    <span class="text-gray-600">per transaksi</span>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-percentage text-yellow-600"></i>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Margin Keuntungan</dt>
                            <dd class="flex items-baseline">
                                <div class="text-2xl font-semibold text-gray-900">24.5%</div>
                                <div class="ml-2 flex items-baseline text-sm font-semibold text-red-600">
                                    <i class="fas fa-arrow-down text-xs mr-1"></i>
                                    2%
                                </div>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <div class="text-sm">
                    <span class="text-gray-600">dari total penjualan</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Sales Chart -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Tren Penjualan</h3>
                <p class="mt-1 text-sm text-gray-500">Penjualan harian dalam 30 hari terakhir</p>
            </div>
            <div class="p-6">
                <div class="h-80 bg-gray-50 rounded-lg flex items-center justify-center">
                    <div class="text-center">
                        <i class="fas fa-chart-area text-4xl text-gray-400 mb-2"></i>
                        <p class="text-gray-500">Grafik Tren Penjualan</p>
                        <p class="text-sm text-gray-400">Chart.js akan ditambahkan di sini</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Methods Chart -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Metode Pembayaran</h3>
                <p class="mt-1 text-sm text-gray-500">Distribusi metode pembayaran</p>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                            <span class="text-sm font-medium text-gray-900">Tunai</span>
                        </div>
                        <div class="flex items-center">
                            <span class="text-sm text-gray-900 mr-3">68%</span>
                            <span class="text-sm text-gray-500">86 transaksi</span>
                        </div>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-500 h-2 rounded-full" style="width: 68%"></div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                            <span class="text-sm font-medium text-gray-900">Kartu Debit</span>
                        </div>
                        <div class="flex items-center">
                            <span class="text-sm text-gray-900 mr-3">23%</span>
                            <span class="text-sm text-gray-500">29 transaksi</span>
                        </div>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-500 h-2 rounded-full" style="width: 23%"></div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-purple-500 rounded-full mr-3"></div>
                            <span class="text-sm font-medium text-gray-900">QRIS</span>
                        </div>
                        <div class="flex items-center">
                            <span class="text-sm text-gray-900 mr-3">9%</span>
                            <span class="text-sm text-gray-500">12 transaksi</span>
                        </div>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-purple-500 h-2 rounded-full" style="width: 9%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Products & Customer Analysis -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top Products -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Produk Terlaris</h3>
                <p class="mt-1 text-sm text-gray-500">10 produk dengan penjualan tertinggi</p>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                <span class="text-sm font-medium text-blue-600">1</span>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">Aqua 600ml</h4>
                                <p class="text-xs text-gray-500">BRG001</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-medium text-gray-900">245 pcs</div>
                            <div class="text-xs text-gray-500">Rp 857.5K</div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0 w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                                <span class="text-sm font-medium text-gray-600">2</span>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">Indomie Goreng</h4>
                                <p class="text-xs text-gray-500">BRG003</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-medium text-gray-900">189 pcs</div>
                            <div class="text-xs text-gray-500">Rp 567K</div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0 w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                                <span class="text-sm font-medium text-gray-600">3</span>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">Roti Tawar</h4>
                                <p class="text-xs text-gray-500">BRG002</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-medium text-gray-900">156 pcs</div>
                            <div class="text-xs text-gray-500">Rp 858K</div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0 w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                                <span class="text-sm font-medium text-gray-600">4</span>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">Kopi Kapal Api</h4>
                                <p class="text-xs text-gray-500">BRG005</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-medium text-gray-900">134 pcs</div>
                            <div class="text-xs text-gray-500">Rp 670K</div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0 w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                                <span class="text-sm font-medium text-gray-600">5</span>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">Gula Gulaku 1kg</h4>
                                <p class="text-xs text-gray-500">BRG004</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-medium text-gray-900">89 pcs</div>
                            <div class="text-xs text-gray-500">Rp 1.335K</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Analysis -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Analisis Pelanggan</h3>
                <p class="mt-1 text-sm text-gray-500">Performa pelanggan dan member</p>
            </div>
            <div class="p-6 space-y-6">
                <!-- Member vs Non-Member -->
                <div>
                    <h4 class="text-sm font-medium text-gray-900 mb-3">Transaksi Member vs Non-Member</h4>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                <span class="text-sm font-medium text-gray-900">Member</span>
                            </div>
                            <div class="flex items-center">
                                <span class="text-sm text-gray-900 mr-3">72%</span>
                                <span class="text-sm text-gray-500">91 transaksi</span>
                            </div>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full" style="width: 72%"></div>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-gray-400 rounded-full mr-3"></div>
                                <span class="text-sm font-medium text-gray-900">Non-Member</span>
                            </div>
                            <div class="flex items-center">
                                <span class="text-sm text-gray-900 mr-3">28%</span>
                                <span class="text-sm text-gray-500">36 transaksi</span>
                            </div>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-gray-400 h-2 rounded-full" style="width: 28%"></div>
                        </div>
                    </div>
                </div>

                <!-- Top Customers -->
                <div>
                    <h4 class="text-sm font-medium text-gray-900 mb-3">Pelanggan Terbaik</h4>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between py-2">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-blue-600 text-xs"></i>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">Budi Santoso</div>
                                    <div class="text-xs text-gray-500">Member</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-medium text-gray-900">23 kali</div>
                                <div class="text-xs text-gray-500">Rp 456K</div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between py-2">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-purple-600 text-xs"></i>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">Siti Rahayu</div>
                                    <div class="text-xs text-gray-500">Member</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-medium text-gray-900">18 kali</div>
                                <div class="text-xs text-gray-500">Rp 324K</div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between py-2">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-green-600 text-xs"></i>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">Ahmad Fauzi</div>
                                    <div class="text-xs text-gray-500">Member</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-medium text-gray-900">15 kali</div>
                                <div class="text-xs text-gray-500">Rp 287K</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Inventory Analysis -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Analisis Stok</h3>
            <p class="mt-1 text-sm text-gray-500">Status dan performa inventori</p>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Stock Status -->
                <div>
                    <h4 class="text-sm font-medium text-gray-900 mb-3">Status Stok</h4>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Stok Normal</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                145 produk
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Stok Rendah</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                12 produk
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Stok Habis</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                3 produk
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Fast Moving -->
                <div>
                    <h4 class="text-sm font-medium text-gray-900 mb-3">Pergerakan Cepat</h4>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-700">Aqua 600ml</span>
                            <span class="text-xs text-gray-500">8.2/hari</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-700">Indomie Goreng</span>
                            <span class="text-xs text-gray-500">6.3/hari</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-700">Roti Tawar</span>
                            <span class="text-xs text-gray-500">5.2/hari</span>
                        </div>
                    </div>
                </div>

                <!-- Slow Moving -->
                <div>
                    <h4 class="text-sm font-medium text-gray-900 mb-3">Pergerakan Lambat</h4>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-700">Sabun Sunlight</span>
                            <span class="text-xs text-gray-500">0.3/hari</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-700">Detergen Rinso</span>
                            <span class="text-xs text-gray-500">0.5/hari</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-700">Shampo Pantene</span>
                            <span class="text-xs text-gray-500">0.7/hari</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
