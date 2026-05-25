@extends('layouts.seller')

@section('title', 'Seller Dashboard')

@section('content')
    <div class="p-6 max-w-7xl mx-auto">

        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Seller Dashboard</h1>
                <p class="text-gray-600 mt-1">Selamat datang kembali di Dashboard Penjual</p>
            </div>

            <a href="{{ route('home') }}"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-gray-200 hover:border-[#00A651] rounded-2xl text-sm font-medium text-gray-700 hover:text-[#00A651] transition-all">
                <i class="fas fa-arrow-left"></i>
                Kembali ke User Dashboard
            </a>
        </div>

        <!-- Satu Baris: Total UMKM | Total Produk | Tambah Produk -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <!-- Total UMKM -->
            <div class="bg-white rounded-3xl p-5 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">TOTAL UMKM</p>
                    <p class="text-4xl font-bold text-gray-800 mt-1">1</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-2xl flex items-center justify-center text-3xl">🏪</div>
            </div>

            <!-- Total Produk -->
            <div class="bg-white rounded-3xl p-5 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">TOTAL PRODUK</p>
                    <p class="text-4xl font-bold text-gray-800 mt-1">0</p>
                </div>
                <div class="w-12 h-12 bg-amber-100 rounded-2xl flex items-center justify-center text-3xl">📦</div>
            </div>

            <!-- Tombol Tambah Produk (pojok kanan) -->
            <a href="{{ route('seller.products.create') }}"
                class="bg-[#00A651] text-white rounded-3xl p-5 flex flex-col items-center justify-center hover:bg-green-700 transition-all">
                <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center text-5xl mb-2">
                    +
                </div>
                <h3 class="text-lg font-semibold">Tambah Produk Saya</h3>
                <p class="text-green-100 text-xs text-center">Produk baru</p>
            </a>

        </div>

        <!-- Produk Saya Section -->
        <div class="mt-12">
            <div class="flex justify-between items-baseline mb-4">
                <h2 class="text-xl font-bold">Produk Saya</h2>
                <a href="{{ route('seller.products.index') }}" class="text-[#00A651] hover:underline">Lihat Semua →</a>
            </div>
            <p class="text-gray-400 text-center py-12">Belum ada produk. Silakan tambahkan produk terlebih dahulu.</p>
        </div>
    </div>
@endsection
