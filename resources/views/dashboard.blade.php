@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-description', 'Ringkasan aktivitas toko hari ini')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Penjualan Hari Ini -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Penjualan Hari Ini</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">Rp 2.450.000</p>
                    <p class="text-green-600 text-sm mt-1">
                        <i class="fas fa-arrow-up"></i> +12.5% dari kemarin
                    </p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-money-bill-wave text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Transaksi -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Transaksi</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">87</p>
                    <p class="text-blue-600 text-sm mt-1">
                        <i class="fas fa-arrow-up"></i> +8.2% dari kemarin
                    </p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-receipt text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Barang -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Barang</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">1.234</p>
                    <p class="text-gray-500 text-sm mt-1">Tersedia di stock</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-box text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Member -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Member Aktif</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">456</p>
                    <p class="text-yellow-600 text-sm mt-1">
                        <i class="fas fa-star"></i> Member setia
                    </p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Chart Penjualan Mingguan -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Penjualan Mingguan</h3>
                        <p class="text-gray-500 text-sm">7 hari terakhir</p>
                    </div>
                    <button class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                        Lihat Detail <i class="fas fa-arrow-right ml-1"></i>
                    </button>
                </div>
            </div>
            <div class="p-6">
                <!-- Simple Bar Chart Representation -->
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Senin</span>
                        <div class="flex-1 mx-4">
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-blue-600 h-3 rounded-full" style="width: 80%"></div>
                            </div>
                        </div>
                        <span class="text-sm font-medium text-gray-900">Rp 2.1M</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Selasa</span>
                        <div class="flex-1 mx-4">
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-blue-600 h-3 rounded-full" style="width: 95%"></div>
                            </div>
                        </div>
                        <span class="text-sm font-medium text-gray-900">Rp 2.5M</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Rabu</span>
                        <div class="flex-1 mx-4">
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-blue-600 h-3 rounded-full" style="width: 70%"></div>
                            </div>
                        </div>
                        <span class="text-sm font-medium text-gray-900">Rp 1.8M</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Kamis</span>
                        <div class="flex-1 mx-4">
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-blue-600 h-3 rounded-full" style="width: 85%"></div>
                            </div>
                        </div>
                        <span class="text-sm font-medium text-gray-900">Rp 2.2M</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Jumat</span>
                        <div class="flex-1 mx-4">
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-blue-600 h-3 rounded-full" style="width: 100%"></div>
                            </div>
                        </div>
                        <span class="text-sm font-medium text-gray-900">Rp 2.6M</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Sabtu</span>
                        <div class="flex-1 mx-4">
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-blue-600 h-3 rounded-full" style="width: 90%"></div>
                            </div>
                        </div>
                        <span class="text-sm font-medium text-gray-900">Rp 2.4M</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 font-medium">Minggu</span>
                        <div class="flex-1 mx-4">
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-green-500 h-3 rounded-full" style="width: 93%"></div>
                            </div>
                        </div>
                        <span class="text-sm font-medium text-gray-900">Rp 2.45M</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Selling Products -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Barang Terlaris</h3>
                        <p class="text-gray-500 text-sm">Minggu ini</p>
                    </div>
                    <button class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                        Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                    </button>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-bottle-water text-blue-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">Aqua 600ml</p>
                                <p class="text-sm text-gray-500">Terjual 245 pcs</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-medium text-gray-900">Rp 735.000</p>
                            <p class="text-sm text-green-600">+18.2%</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-bread-slice text-yellow-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">Roti Tawar Sari Roti</p>
                                <p class="text-sm text-gray-500">Terjual 89 pcs</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-medium text-gray-900">Rp 445.000</p>
                            <p class="text-sm text-green-600">+12.5%</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-coffee text-red-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">Kopi Kapal Api</p>
                                <p class="text-sm text-gray-500">Terjual 67 pcs</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-medium text-gray-900">Rp 335.000</p>
                            <p class="text-sm text-green-600">+8.7%</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-apple-alt text-green-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">Indomie Goreng</p>
                                <p class="text-sm text-gray-500">Terjual 156 pcs</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-medium text-gray-900">Rp 468.000</p>
                            <p class="text-sm text-green-600">+15.3%</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stock Alert & Recent Transactions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Stock Alert -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Peringatan Stok</h3>
                        <p class="text-gray-500 text-sm">Barang yang hampir habis</p>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                        5 Items
                    </span>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-red-50 border border-red-200 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-exclamation-triangle text-red-500"></i>
                            <div>
                                <p class="font-medium text-gray-900">Gula Pasir Gulaku 1kg</p>
                                <p class="text-sm text-gray-500">Rak: B-12</p>
                            </div>
                        </div>
                        <span class="text-red-600 font-bold">2 tersisa</span>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-exclamation-triangle text-yellow-500"></i>
                            <div>
                                <p class="font-medium text-gray-900">Minyak Goreng Bimoli 2L</p>
                                <p class="text-sm text-gray-500">Rak: C-8</p>
                            </div>
                        </div>
                        <span class="text-yellow-600 font-bold">5 tersisa</span>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-exclamation-triangle text-yellow-500"></i>
                            <div>
                                <p class="font-medium text-gray-900">Sabun Cuci Piring Sunlight</p>
                                <p class="text-sm text-gray-500">Rak: D-15</p>
                            </div>
                        </div>
                        <span class="text-yellow-600 font-bold">7 tersisa</span>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-gray-100">
                    <button class="w-full text-center text-blue-600 hover:text-blue-700 font-medium">
                        Lihat Semua Peringatan Stok
                    </button>
                </div>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Transaksi Terbaru</h3>
                        <p class="text-gray-500 text-sm">Hari ini</p>
                    </div>
                    <button class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                        Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                    </button>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-green-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">#TRX-001</p>
                                <p class="text-sm text-gray-500">Budi Santoso (Member) - 2 items</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-medium text-gray-900">Rp 47.500</p>
                            <p class="text-sm text-gray-500">13:45</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-green-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">#TRX-002</p>
                                <p class="text-sm text-gray-500">Siti Rahma - 5 items</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-medium text-gray-900">Rp 125.000</p>
                            <p class="text-sm text-gray-500">13:32</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-green-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">#TRX-003</p>
                                <p class="text-sm text-gray-500">Ahmad Fauzi (Member) - 3 items</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-medium text-gray-900">Rp 85.500</p>
                            <p class="text-sm text-gray-500">13:18</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-green-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">#TRX-004</p>
                                <p class="text-sm text-gray-500">Maria Dewi - 1 item</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-medium text-gray-900">Rp 15.000</p>
                            <p class="text-sm text-gray-500">12:55</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
