@extends('layouts.app')

@section('title', 'Tambah Barang')
@section('page-title', 'Tambah Barang Baru')
@section('page-description', 'Tambahkan barang baru ke dalam database toko')

@section('content')
<div class="max-w-4xl mx-auto">
    <form class="space-y-8">
        <!-- Basic Information -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Informasi Dasar</h3>
                <p class="text-sm text-gray-500">Informasi dasar tentang barang</p>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div>
                        <label for="kode_barang" class="block text-sm font-medium text-gray-700 mb-2">
                            Kode Barang <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="kode_barang" name="kode_barang" placeholder="Contoh: BRG001" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="mt-1 text-sm text-gray-500">Kode unik untuk identifikasi barang</p>
                    </div>
                    <div>
                        <label for="nama_barang" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Barang <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="nama_barang" name="nama_barang" placeholder="Contoh: Aqua Air Mineral 600ml" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">
                        Deskripsi Barang
                    </label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" placeholder="Masukkan deskripsi detail barang..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div>
                        <label for="kategori" class="block text-sm font-medium text-gray-700 mb-2">
                            Kategori <span class="text-red-500">*</span>
                        </label>
                        <select id="kategori" name="kategori" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Kategori</option>
                            <option value="makanan">Makanan</option>
                            <option value="minuman">Minuman</option>
                            <option value="kebersihan">Kebersihan</option>
                            <option value="kebutuhan">Kebutuhan Pokok</option>
                            <option value="atk">ATK</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label for="tempat_rak" class="block text-sm font-medium text-gray-700 mb-2">
                            Tempat Rak <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="tempat_rak" name="tempat_rak" placeholder="Contoh: A-12" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="mt-1 text-sm text-gray-500">Lokasi penyimpanan barang di toko</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Photo Upload -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Foto Barang</h3>
                <p class="text-sm text-gray-500">Upload foto barang untuk memudahkan identifikasi</p>
            </div>
            <div class="p-6">
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-gray-400 transition-colors">
                    <div class="space-y-4">
                        <div class="flex justify-center">
                            <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-camera text-2xl text-gray-400"></i>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">
                                <button type="button" class="text-blue-600 hover:text-blue-700 font-medium">Klik untuk upload</button>
                                atau drag and drop file
                            </p>
                            <p class="text-xs text-gray-500 mt-1">PNG, JPG, JPEG hingga 2MB</p>
                        </div>
                    </div>
                    <input type="file" class="hidden" accept="image/*">
                </div>
            </div>
        </div>

        <!-- Pricing & Stock -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Harga & Stok</h3>
                <p class="text-sm text-gray-500">Informasi harga beli, jual, dan jumlah stok</p>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div>
                        <label for="harga_beli" class="block text-sm font-medium text-gray-700 mb-2">
                            Harga Beli <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                            <input type="number" id="harga_beli" name="harga_beli" placeholder="0" class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div>
                        <label for="harga_jual" class="block text-sm font-medium text-gray-700 mb-2">
                            Harga Jual <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                            <input type="number" id="harga_jual" name="harga_jual" placeholder="0" class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div>
                        <label for="profit" class="block text-sm font-medium text-gray-700 mb-2">
                            Keuntungan
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                            <input type="number" id="profit" name="profit" placeholder="0" class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg bg-gray-50" readonly>
                        </div>
                        <p class="mt-1 text-sm text-gray-500">Otomatis dihitung dari selisih harga</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div>
                        <label for="jumlah_barang" class="block text-sm font-medium text-gray-700 mb-2">
                            Jumlah Stok <span class="text-red-500">*</span>
                        </label>
                        <div class="flex">
                            <input type="number" id="jumlah_barang" name="jumlah_barang" placeholder="0" class="flex-1 px-3 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <select class="px-3 py-2 border border-l-0 border-gray-300 rounded-r-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option>pcs</option>
                                <option>kg</option>
                                <option>liter</option>
                                <option>pack</option>
                                <option>box</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="minimum_stok" class="block text-sm font-medium text-gray-700 mb-2">
                            Minimum Stok
                        </label>
                        <input type="number" id="minimum_stok" name="minimum_stok" placeholder="10" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="mt-1 text-sm text-gray-500">Peringatan stok habis jika kurang dari jumlah ini</p>
                    </div>
                </div>

                <!-- Profit Margin Display -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-info-circle text-blue-600"></i>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-blue-900">Margin Keuntungan</p>
                            <p class="text-xs text-blue-700">Keuntungan: <span id="profit_amount">Rp 0</span> (<span id="profit_percentage">0%</span>)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-end space-x-4 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <button type="button" class="px-6 py-2 text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500">
                <i class="fas fa-times mr-2"></i>Batal
            </button>
            <button type="button" class="px-6 py-2 text-blue-700 border border-blue-300 bg-blue-50 rounded-lg hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <i class="fas fa-save mr-2"></i>Simpan Draft
            </button>
            <button type="submit" class="px-6 py-2 text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <i class="fas fa-check mr-2"></i>Simpan Barang
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const hargaBeli = document.getElementById('harga_beli');
    const hargaJual = document.getElementById('harga_jual');
    const profit = document.getElementById('profit');
    const profitAmount = document.getElementById('profit_amount');
    const profitPercentage = document.getElementById('profit_percentage');
    
    function calculateProfit() {
        const beli = parseFloat(hargaBeli.value) || 0;
        const jual = parseFloat(hargaJual.value) || 0;
        const untung = jual - beli;
        const percentage = beli > 0 ? ((untung / beli) * 100) : 0;
        
        profit.value = untung;
        profitAmount.textContent = 'Rp ' + untung.toLocaleString('id-ID');
        profitPercentage.textContent = percentage.toFixed(1) + '%';
    }
    
    hargaBeli.addEventListener('input', calculateProfit);
    hargaJual.addEventListener('input', calculateProfit);
});
</script>
@endpush
@endsection
