@extends('layouts.app')

@section('title', 'Tambah Pelanggan')
@section('page-title', 'Tambah Pelanggan Baru')
@section('page-description', 'Daftarkan pelanggan baru ke dalam sistem')

@section('content')
<div class="max-w-4xl mx-auto">
    <form class="space-y-8">
        <!-- Personal Information -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Informasi Pribadi</h3>
                <p class="text-sm text-gray-500">Data pribadi pelanggan</p>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div>
                        <label for="nama_pelanggan" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="nama_pelanggan" name="nama_pelanggan" placeholder="Masukkan nama lengkap" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="nomor_telepon" class="block text-sm font-medium text-gray-700 mb-2">
                            Nomor Telepon <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" id="nomor_telepon" name="nomor_telepon" placeholder="Contoh: 0812-3456-7890" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email (Opsional)
                        </label>
                        <input type="email" id="email" name="email" placeholder="email@example.com" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700 mb-2">
                            Tanggal Lahir (Opsional)
                        </label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>
        </div>

        <!-- Address Information -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Informasi Alamat</h3>
                <p class="text-sm text-gray-500">Alamat lengkap pelanggan</p>
            </div>
            <div class="p-6 space-y-6">
                <div>
                    <label for="alamat_jalan" class="block text-sm font-medium text-gray-700 mb-2">
                        Alamat Jalan <span class="text-red-500">*</span>
                    </label>
                    <textarea id="alamat_jalan" name="alamat_jalan" rows="3" placeholder="Contoh: Jl. Merdeka No. 123, Kelurahan ABC" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div>
                        <label for="rt" class="block text-sm font-medium text-gray-700 mb-2">
                            RT <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="rt" name="rt" placeholder="Contoh: 01" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="rw" class="block text-sm font-medium text-gray-700 mb-2">
                            RW <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="rw" name="rw" placeholder="Contoh: 02" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div>
                        <label for="kelurahan" class="block text-sm font-medium text-gray-700 mb-2">
                            Kelurahan/Desa
                        </label>
                        <input type="text" id="kelurahan" name="kelurahan" placeholder="Masukkan kelurahan/desa" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="kecamatan" class="block text-sm font-medium text-gray-700 mb-2">
                            Kecamatan
                        </label>
                        <input type="text" id="kecamatan" name="kecamatan" placeholder="Masukkan kecamatan" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div>
                        <label for="kota" class="block text-sm font-medium text-gray-700 mb-2">
                            Kota/Kabupaten <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="kota" name="kota" placeholder="Contoh: Jakarta Selatan" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="provinsi" class="block text-sm font-medium text-gray-700 mb-2">
                            Provinsi <span class="text-red-500">*</span>
                        </label>
                        <select id="provinsi" name="provinsi" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Provinsi</option>
                            <option value="DKI Jakarta">DKI Jakarta</option>
                            <option value="Jawa Barat">Jawa Barat</option>
                            <option value="Jawa Tengah">Jawa Tengah</option>
                            <option value="Jawa Timur">Jawa Timur</option>
                            <option value="Banten">Banten</option>
                            <option value="Yogyakarta">D.I. Yogyakarta</option>
                            <option value="Bali">Bali</option>
                            <option value="Sumatera Utara">Sumatera Utara</option>
                            <option value="Sumatera Barat">Sumatera Barat</option>
                            <option value="Sumatera Selatan">Sumatera Selatan</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="kode_pos" class="block text-sm font-medium text-gray-700 mb-2">
                        Kode Pos
                    </label>
                    <input type="text" id="kode_pos" name="kode_pos" placeholder="Contoh: 12345" class="w-48 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
        </div>

        <!-- Membership Type -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Tipe Pelanggan</h3>
                <p class="text-sm text-gray-500">Pilih tipe pelanggan</p>
            </div>
            <div class="p-6 space-y-6">
                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <input type="radio" id="pelanggan_biasa" name="tipe_pelanggan" value="biasa" class="mt-1" checked>
                        <div class="flex-1">
                            <label for="pelanggan_biasa" class="flex items-center cursor-pointer">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-user text-blue-600"></i>
                                        <h4 class="text-base font-medium text-gray-900">Pelanggan Biasa</h4>
                                    </div>
                                    <p class="text-sm text-gray-500 mt-1">Pelanggan reguler tanpa benefit khusus</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3">
                        <input type="radio" id="member" name="tipe_pelanggan" value="member" class="mt-1">
                        <div class="flex-1">
                            <label for="member" class="flex items-center cursor-pointer">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-star text-yellow-600"></i>
                                        <h4 class="text-base font-medium text-gray-900">Member Setia</h4>
                                        <span class="inline-flex px-2 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">Premium</span>
                                    </div>
                                    <p class="text-sm text-gray-500 mt-1">Dapatkan diskon 5% setiap transaksi</p>
                                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mt-2">
                                        <div class="flex items-center space-x-2 text-sm">
                                            <i class="fas fa-info-circle text-yellow-600"></i>
                                            <span class="font-medium text-yellow-800">Syarat Member:</span>
                                        </div>
                                        <ul class="text-sm text-yellow-700 mt-2 ml-6 space-y-1">
                                            <li>• Iuran bulanan Rp 50.000</li>
                                            <li>• Diskon 5% setiap pembelian</li>
                                            <li>• Berlaku selama 1 tahun</li>
                                        </ul>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Member Payment Section -->
                <div id="member_payment" class="hidden bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <h5 class="font-medium text-blue-900 mb-3">
                        <i class="fas fa-credit-card mr-2"></i>Pembayaran Member
                    </h5>
                    <div class="space-y-4">
                        <div>
                            <label class="flex items-center space-x-3">
                                <input type="radio" name="payment_type" value="monthly" class="text-blue-600" checked>
                                <div>
                                    <span class="font-medium text-blue-900">Bayar Bulanan</span>
                                    <p class="text-sm text-blue-700">Rp 50.000/bulan</p>
                                </div>
                            </label>
                        </div>
                        <div>
                            <label class="flex items-center space-x-3">
                                <input type="radio" name="payment_type" value="yearly" class="text-blue-600">
                                <div>
                                    <span class="font-medium text-blue-900">Bayar Tahunan</span>
                                    <p class="text-sm text-blue-700">Rp 500.000/tahun <span class="text-green-600">(Hemat 2 bulan!)</span></p>
                                </div>
                            </label>
                        </div>
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label for="payment_method" class="block text-sm font-medium text-blue-900 mb-2">
                                    Metode Pembayaran
                                </label>
                                <select id="payment_method" name="payment_method" class="w-full px-3 py-2 border border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">Pilih Metode</option>
                                    <option value="cash">Tunai</option>
                                    <option value="transfer">Transfer Bank</option>
                                    <option value="ewallet">E-Wallet</option>
                                </select>
                            </div>
                            <div>
                                <label for="payment_amount" class="block text-sm font-medium text-blue-900 mb-2">
                                    Jumlah Pembayaran
                                </label>
                                <div class="relative">
                                    <span class="absolute left-3 top-2 text-blue-700">Rp</span>
                                    <input type="number" id="payment_amount" name="payment_amount" value="50000" class="w-full pl-10 pr-3 py-2 border border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" readonly>
                                </div>
                            </div>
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
                <i class="fas fa-user-plus mr-2"></i>Daftarkan Pelanggan
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const memberRadio = document.getElementById('member');
    const pelangganBiasaRadio = document.getElementById('pelanggan_biasa');
    const memberPayment = document.getElementById('member_payment');
    const paymentAmount = document.getElementById('payment_amount');
    const paymentTypeRadios = document.querySelectorAll('input[name="payment_type"]');
    
    function toggleMemberPayment() {
        if (memberRadio.checked) {
            memberPayment.classList.remove('hidden');
        } else {
            memberPayment.classList.add('hidden');
        }
    }
    
    function updatePaymentAmount() {
        const selectedPaymentType = document.querySelector('input[name="payment_type"]:checked');
        if (selectedPaymentType) {
            if (selectedPaymentType.value === 'yearly') {
                paymentAmount.value = 500000;
            } else {
                paymentAmount.value = 50000;
            }
        }
    }
    
    memberRadio.addEventListener('change', toggleMemberPayment);
    pelangganBiasaRadio.addEventListener('change', toggleMemberPayment);
    
    paymentTypeRadios.forEach(radio => {
        radio.addEventListener('change', updatePaymentAmount);
    });
    
    // Initial setup
    toggleMemberPayment();
});
</script>
@endpush
@endsection
