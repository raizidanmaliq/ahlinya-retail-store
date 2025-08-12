<?php

use Illuminate\Support\Facades\Route;

// Dashboard Route
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard.index');

// Barang/Product Routes
Route::prefix('barang')->name('barang.')->group(function () {
    Route::get('/', function () {
        return view('barang.index');
    })->name('index');
    
    Route::get('/create', function () {
        return view('barang.create');
    })->name('create');
    
    Route::get('/edit/{id}', function ($id) {
        return view('barang.create');
    })->name('edit');
});

// Pelanggan/Customer Routes
Route::prefix('pelanggan')->name('pelanggan.')->group(function () {
    Route::get('/', function () {
        return view('pelanggan.index');
    })->name('index');
    
    Route::get('/create', function () {
        return view('pelanggan.create');
    })->name('create');
    
    Route::get('/edit/{id}', function ($id) {
        return view('pelanggan.create');
    })->name('edit');
});

// Member Routes
Route::prefix('member')->name('member.')->group(function () {
    Route::get('/', function () {
        return view('member.index');
    })->name('index');
});

// Transaksi/Transaction Routes
Route::prefix('transaksi')->name('transaksi.')->group(function () {
    Route::get('/', function () {
        return view('transaksi.index');
    })->name('index');
    
    Route::get('/create', function () {
        return view('transaksi.create');
    })->name('create');
    
    Route::get('/kasir', function () {
        return view('transaksi.create');
    })->name('kasir');
});

// Laporan/Report Routes
Route::prefix('laporan')->name('laporan.')->group(function () {
    Route::get('/', function () {
        return view('laporan.index');
    })->name('index');
});
