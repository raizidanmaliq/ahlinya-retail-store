@extends('layouts.app')

@section('title', 'Kasir')
@section('page-title', 'Point of Sale (POS)')
@section('page-description', 'Sistem kasir untuk transaksi penjualan')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 h-full">
    <!-- Left Panel - Product Selection -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Search & Categories -->
        <div class="bg-white rounded-lg border border-gray-200 p-6">
            <div class="flex flex-col sm:flex-row gap-4 mb-6">
                <div class="flex-1 relative">
                    <input type="text" id="product-search" placeholder="Cari barang (nama, kode, atau scan barcode)..." class="w-full px-4 py-3 pl-12 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-lg">
                    <i class="fas fa-search absolute left-4 top-4 text-gray-400"></i>
                </div>
                <button class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-barcode mr-2"></i>Scan Barcode
                </button>
            </div>

            <!-- Category Tabs -->
            <div class="flex space-x-2 overflow-x-auto">
                <button class="px-4 py-2 text-sm font-medium text-blue-600 bg-blue-50 border border-blue-200 rounded-lg whitespace-nowrap">
                    Semua
                </button>
                <button class="px-4 py-2 text-sm font-medium text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 whitespace-nowrap">
                    Makanan
                </button>
                <button class="px-4 py-2 text-sm font-medium text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 whitespace-nowrap">
                    Minuman
                </button>
                <button class="px-4 py-2 text-sm font-medium text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 whitespace-nowrap">
                    Kebersihan
                </button>
                <button class="px-4 py-2 text-sm font-medium text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 whitespace-nowrap">
                    Kebutuhan
                </button>
                <button class="px-4 py-2 text-sm font-medium text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 whitespace-nowrap">
                    ATK
                </button>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="bg-white rounded-lg border border-gray-200">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Pilih Produk</h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4" id="product-grid">
                    <!-- Product Card 1 -->
                    <div class="product-card border border-gray-200 rounded-lg p-4 hover:border-blue-300 hover:shadow-md cursor-pointer transition-all" data-id="1" data-name="Aqua 600ml" data-price="3500" data-stock="150">
                        <div class="w-full h-20 bg-blue-100 rounded-lg flex items-center justify-center mb-3">
                            <i class="fas fa-bottle-water text-blue-600 text-2xl"></i>
                        </div>
                        <div class="text-center">
                            <h4 class="font-medium text-gray-900 text-sm mb-1">Aqua 600ml</h4>
                            <p class="text-gray-500 text-xs mb-2">BRG001</p>
                            <p class="font-bold text-blue-600">Rp 3.500</p>
                            <p class="text-xs text-green-600 mt-1">Stok: 150</p>
                        </div>
                    </div>

                    <!-- Product Card 2 -->
                    <div class="product-card border border-gray-200 rounded-lg p-4 hover:border-blue-300 hover:shadow-md cursor-pointer transition-all" data-id="2" data-name="Roti Tawar Sari Roti" data-price="5500" data-stock="45">
                        <div class="w-full h-20 bg-yellow-100 rounded-lg flex items-center justify-center mb-3">
                            <i class="fas fa-bread-slice text-yellow-600 text-2xl"></i>
                        </div>
                        <div class="text-center">
                            <h4 class="font-medium text-gray-900 text-sm mb-1">Roti Tawar</h4>
                            <p class="text-gray-500 text-xs mb-2">BRG002</p>
                            <p class="font-bold text-blue-600">Rp 5.500</p>
                            <p class="text-xs text-green-600 mt-1">Stok: 45</p>
                        </div>
                    </div>

                    <!-- Product Card 3 -->
                    <div class="product-card border border-gray-200 rounded-lg p-4 hover:border-blue-300 hover:shadow-md cursor-pointer transition-all" data-id="3" data-name="Indomie Goreng" data-price="3000" data-stock="89">
                        <div class="w-full h-20 bg-green-100 rounded-lg flex items-center justify-center mb-3">
                            <i class="fas fa-apple-alt text-green-600 text-2xl"></i>
                        </div>
                        <div class="text-center">
                            <h4 class="font-medium text-gray-900 text-sm mb-1">Indomie Goreng</h4>
                            <p class="text-gray-500 text-xs mb-2">BRG003</p>
                            <p class="font-bold text-blue-600">Rp 3.000</p>
                            <p class="text-xs text-green-600 mt-1">Stok: 89</p>
                        </div>
                    </div>

                    <!-- Product Card 4 -->
                    <div class="product-card border border-gray-200 rounded-lg p-4 hover:border-blue-300 hover:shadow-md cursor-pointer transition-all" data-id="4" data-name="Gula Gulaku 1kg" data-price="15000" data-stock="2">
                        <div class="w-full h-20 bg-purple-100 rounded-lg flex items-center justify-center mb-3">
                            <i class="fas fa-cube text-purple-600 text-2xl"></i>
                        </div>
                        <div class="text-center">
                            <h4 class="font-medium text-gray-900 text-sm mb-1">Gula Gulaku</h4>
                            <p class="text-gray-500 text-xs mb-2">BRG004</p>
                            <p class="font-bold text-blue-600">Rp 15.000</p>
                            <p class="text-xs text-yellow-600 mt-1">Stok: 2</p>
                        </div>
                    </div>

                    <!-- Product Card 5 -->
                    <div class="product-card border border-gray-200 rounded-lg p-4 hover:border-blue-300 hover:shadow-md cursor-pointer transition-all" data-id="5" data-name="Kopi Kapal Api" data-price="5000" data-stock="67">
                        <div class="w-full h-20 bg-red-100 rounded-lg flex items-center justify-center mb-3">
                            <i class="fas fa-coffee text-red-600 text-2xl"></i>
                        </div>
                        <div class="text-center">
                            <h4 class="font-medium text-gray-900 text-sm mb-1">Kopi Kapal Api</h4>
                            <p class="text-gray-500 text-xs mb-2">BRG005</p>
                            <p class="font-bold text-blue-600">Rp 5.000</p>
                            <p class="text-xs text-green-600 mt-1">Stok: 67</p>
                        </div>
                    </div>

                    <!-- Product Card 6 -->
                    <div class="product-card border border-gray-200 rounded-lg p-4 hover:border-blue-300 hover:shadow-md cursor-pointer transition-all" data-id="6" data-name="Sabun Sunlight" data-price="11000" data-stock="0">
                        <div class="w-full h-20 bg-gray-100 rounded-lg flex items-center justify-center mb-3">
                            <i class="fas fa-spray-can text-gray-400 text-2xl"></i>
                        </div>
                        <div class="text-center">
                            <h4 class="font-medium text-gray-400 text-sm mb-1">Sabun Sunlight</h4>
                            <p class="text-gray-400 text-xs mb-2">BRG006</p>
                            <p class="font-bold text-gray-400">Rp 11.000</p>
                            <p class="text-xs text-red-600 mt-1">Stok Habis</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Panel - Cart & Checkout -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg border border-gray-200 sticky top-6">
            <!-- Customer Selection -->
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Pelanggan</h3>
                <div class="space-y-3">
                    <div class="relative">
                        <input type="text" id="customer-search" placeholder="Cari pelanggan..." class="w-full px-4 py-2 pl-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                    <div class="flex space-x-2">
                        <button class="flex-1 px-3 py-2 text-sm bg-blue-50 text-blue-600 border border-blue-200 rounded-lg hover:bg-blue-100">
                            <i class="fas fa-user-plus mr-1"></i>Baru
                        </button>
                        <button class="flex-1 px-3 py-2 text-sm bg-gray-50 text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-100">
                            <i class="fas fa-user mr-1"></i>Walk-in
                        </button>
                    </div>
                    <!-- Selected Customer -->
                    <div id="selected-customer" class="hidden p-3 bg-green-50 border border-green-200 rounded-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-medium text-green-900">Budi Santoso</p>
                                <p class="text-sm text-green-700">Member • Diskon 5%</p>
                            </div>
                            <button class="text-green-600 hover:text-green-800">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shopping Cart -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Keranjang</h3>
                    <button id="clear-cart" class="text-red-600 hover:text-red-800 text-sm">
                        <i class="fas fa-trash mr-1"></i>Kosongkan
                    </button>
                </div>
                
                <div id="cart-items" class="space-y-3 min-h-[200px]">
                    <div class="text-center text-gray-500 py-8">
                        <i class="fas fa-shopping-cart text-4xl mb-2"></i>
                        <p>Keranjang kosong</p>
                        <p class="text-sm">Pilih produk untuk memulai transaksi</p>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="p-6 border-b border-gray-200">
                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Subtotal</span>
                        <span id="subtotal">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Diskon Member (5%)</span>
                        <span id="discount" class="text-green-600">- Rp 0</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Tax (11%)</span>
                        <span id="tax">Rp 0</span>
                    </div>
                    <hr>
                    <div class="flex justify-between font-bold text-lg">
                        <span>Total</span>
                        <span id="total" class="text-blue-600">Rp 0</span>
                    </div>
                </div>
            </div>

            <!-- Payment Method -->
            <div class="p-6">
                <h4 class="font-medium text-gray-900 mb-3">Metode Pembayaran</h4>
                <div class="space-y-2 mb-4">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="radio" name="payment_method" value="cash" class="text-blue-600" checked>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-money-bill text-green-600"></i>
                            <span>Tunai</span>
                        </div>
                    </label>
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="radio" name="payment_method" value="debit" class="text-blue-600">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-credit-card text-blue-600"></i>
                            <span>Kartu Debit</span>
                        </div>
                    </label>
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="radio" name="payment_method" value="qris" class="text-blue-600">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-qrcode text-purple-600"></i>
                            <span>QRIS</span>
                        </div>
                    </label>
                </div>

                <!-- Cash Payment -->
                <div id="cash-payment" class="space-y-3">
                    <div>
                        <label for="cash-received" class="block text-sm font-medium text-gray-700 mb-1">Uang Diterima</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                            <input type="number" id="cash-received" class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="0">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kembalian</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                            <input type="text" id="change-amount" class="w-full pl-10 pr-3 py-2 bg-gray-50 border border-gray-300 rounded-lg" readonly value="0">
                        </div>
                    </div>

                    <!-- Quick Cash Buttons -->
                    <div class="grid grid-cols-3 gap-2">
                        <button class="quick-cash px-3 py-2 text-sm border border-gray-300 rounded hover:bg-gray-50" data-amount="50000">50K</button>
                        <button class="quick-cash px-3 py-2 text-sm border border-gray-300 rounded hover:bg-gray-50" data-amount="100000">100K</button>
                        <button class="exact-cash px-3 py-2 text-sm border border-blue-300 bg-blue-50 text-blue-600 rounded hover:bg-blue-100">Pas</button>
                    </div>
                </div>

                <!-- Checkout Button -->
                <button id="checkout-btn" class="w-full mt-6 px-4 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-300 disabled:cursor-not-allowed" disabled>
                    <i class="fas fa-cash-register mr-2"></i>Proses Pembayaran
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let cart = [];
    let customer = null;
    
    // Product selection
    document.querySelectorAll('.product-card').forEach(card => {
        if (card.dataset.stock === '0') {
            card.classList.add('opacity-50', 'cursor-not-allowed');
            return;
        }
        
        card.addEventListener('click', function() {
            const productId = this.dataset.id;
            const productName = this.dataset.name;
            const productPrice = parseInt(this.dataset.price);
            const productStock = parseInt(this.dataset.stock);
            
            addToCart(productId, productName, productPrice, productStock);
        });
    });
    
    function addToCart(id, name, price, stock) {
        const existingItem = cart.find(item => item.id === id);
        
        if (existingItem) {
            if (existingItem.quantity < stock) {
                existingItem.quantity += 1;
            } else {
                alert('Stok tidak mencukupi');
                return;
            }
        } else {
            cart.push({
                id: id,
                name: name,
                price: price,
                quantity: 1,
                stock: stock
            });
        }
        
        updateCartDisplay();
        updateOrderSummary();
    }
    
    function updateCartDisplay() {
        const cartContainer = document.getElementById('cart-items');
        
        if (cart.length === 0) {
            cartContainer.innerHTML = `
                <div class="text-center text-gray-500 py-8">
                    <i class="fas fa-shopping-cart text-4xl mb-2"></i>
                    <p>Keranjang kosong</p>
                    <p class="text-sm">Pilih produk untuk memulai transaksi</p>
                </div>
            `;
            return;
        }
        
        cartContainer.innerHTML = cart.map(item => `
            <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-gray-900 truncate">${item.name}</p>
                    <p class="text-sm text-gray-500">Rp ${item.price.toLocaleString('id-ID')}</p>
                </div>
                <div class="flex items-center space-x-2">
                    <button class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center hover:bg-gray-200 decrease-qty" data-id="${item.id}">
                        <i class="fas fa-minus text-xs"></i>
                    </button>
                    <span class="w-8 text-center font-medium">${item.quantity}</span>
                    <button class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center hover:bg-blue-200 increase-qty" data-id="${item.id}">
                        <i class="fas fa-plus text-xs"></i>
                    </button>
                </div>
            </div>
        `).join('');
        
        // Add event listeners
        document.querySelectorAll('.decrease-qty').forEach(btn => {
            btn.addEventListener('click', function() {
                const itemId = this.dataset.id;
                const item = cart.find(item => item.id === itemId);
                if (item.quantity > 1) {
                    item.quantity -= 1;
                } else {
                    cart = cart.filter(item => item.id !== itemId);
                }
                updateCartDisplay();
                updateOrderSummary();
            });
        });
        
        document.querySelectorAll('.increase-qty').forEach(btn => {
            btn.addEventListener('click', function() {
                const itemId = this.dataset.id;
                const item = cart.find(item => item.id === itemId);
                if (item.quantity < item.stock) {
                    item.quantity += 1;
                } else {
                    alert('Stok tidak mencukupi');
                }
                updateCartDisplay();
                updateOrderSummary();
            });
        });
    }
    
    function updateOrderSummary() {
        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const discount = customer && customer.isMember ? Math.floor(subtotal * 0.05) : 0;
        const tax = Math.floor((subtotal - discount) * 0.11);
        const total = subtotal - discount + tax;
        
        document.getElementById('subtotal').textContent = `Rp ${subtotal.toLocaleString('id-ID')}`;
        document.getElementById('discount').textContent = `- Rp ${discount.toLocaleString('id-ID')}`;
        document.getElementById('tax').textContent = `Rp ${tax.toLocaleString('id-ID')}`;
        document.getElementById('total').textContent = `Rp ${total.toLocaleString('id-ID')}`;
        
        // Enable/disable checkout button
        const checkoutBtn = document.getElementById('checkout-btn');
        checkoutBtn.disabled = cart.length === 0;
    }
    
    // Clear cart
    document.getElementById('clear-cart').addEventListener('click', function() {
        cart = [];
        updateCartDisplay();
        updateOrderSummary();
    });
    
    // Cash payment calculations
    document.getElementById('cash-received').addEventListener('input', function() {
        const received = parseInt(this.value) || 0;
        const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const discount = customer && customer.isMember ? Math.floor(total * 0.05) : 0;
        const tax = Math.floor((total - discount) * 0.11);
        const finalTotal = total - discount + tax;
        const change = received - finalTotal;
        
        document.getElementById('change-amount').value = change >= 0 ? change.toLocaleString('id-ID') : '0';
    });
    
    // Quick cash buttons
    document.querySelectorAll('.quick-cash').forEach(btn => {
        btn.addEventListener('click', function() {
            const amount = parseInt(this.dataset.amount);
            document.getElementById('cash-received').value = amount;
            document.getElementById('cash-received').dispatchEvent(new Event('input'));
        });
    });
    
    document.querySelector('.exact-cash').addEventListener('click', function() {
        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const discount = customer && customer.isMember ? Math.floor(subtotal * 0.05) : 0;
        const tax = Math.floor((subtotal - discount) * 0.11);
        const total = subtotal - discount + tax;
        
        document.getElementById('cash-received').value = total;
        document.getElementById('cash-received').dispatchEvent(new Event('input'));
    });
    
    // Checkout
    document.getElementById('checkout-btn').addEventListener('click', function() {
        if (cart.length === 0) return;
        
        // Simulate checkout process
        alert('Transaksi berhasil! Struk akan dicetak.');
        
        // Reset
        cart = [];
        customer = null;
        document.getElementById('selected-customer').classList.add('hidden');
        document.getElementById('cash-received').value = '';
        document.getElementById('change-amount').value = '0';
        updateCartDisplay();
        updateOrderSummary();
    });
});
</script>
@endpush
@endsection
