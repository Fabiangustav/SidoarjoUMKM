@extends('layouts.app')
@section('title', 'Sidoarjo.UMKM - Marketplace UMKM Sidoarjo')
@section('content')
    <div class="min-h-screen bg-gray-50">

        {{-- NAVBAR --}}
        <nav class="bg-[#00A651] text-white sticky top-0 z-50 shadow-lg">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex items-center justify-between h-20 gap-5">

                    <a href="/" class="flex items-center gap-3 shrink-0">
                        <img src="{{ asset('images/logo_darjo.png') }}" alt="Logo" class="w-12 h-12 object-contain">
                        <div class="leading-tight">
                            <h1 class="text-xl font-black tracking-tight">Sidoarjo<span class="font-light">.UMKM</span></h1>
                            <p class="text-[10px] text-green-100 uppercase tracking-widest">Marketplace UMKM Lokal</p>
                        </div>
                    </a>

                    <div class="hidden md:block flex-1 max-w-2xl">
                        <div class="relative flex">
                            <input type="text" placeholder="Cari produk UMKM Sidoarjo..."
                                class="w-full py-3 pl-5 pr-4 rounded-l-full text-gray-800 text-sm focus:outline-none border-0">
                            <button
                                class="px-6 bg-[#007A3D] hover:bg-green-900 text-white rounded-r-full text-sm font-semibold transition">
                                Cari
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        @auth
                            <a href="{{ route('seller.dashboard') }}"
                                class="px-5 py-2.5 bg-white text-[#00A651] text-sm font-bold rounded-full hover:bg-green-50 transition">
                                Dashboard Seller
                            </a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button
                                    class="px-5 py-2.5 bg-red-500 hover:bg-red-600 text-white text-sm font-bold rounded-full transition">
                                    Logout
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}"
                                class="px-5 py-2.5 text-sm font-semibold hover:bg-white/20 rounded-full transition">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}"
                                class="px-5 py-2.5 bg-white text-[#00A651] text-sm font-bold rounded-full hover:bg-yellow-300 transition shadow">
                                Daftar
                            </a>
                        @endauth
                    </div>

                </div>
            </div>
        </nav>

        {{-- HERO --}}
        <section class="bg-[#00A651] text-white overflow-hidden relative min-h-[90vh] flex items-center">

            <div class="absolute top-0 left-0 w-64 h-64 rounded-full opacity-10"
                style="background:#007A3D; transform: translate(-30%, -30%);"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 rounded-full opacity-10"
                style="background:#007A3D; transform: translate(20%, 30%);"></div>

            <div class="max-w-7xl mx-auto px-6 py-16 relative z-10 w-full">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    {{-- LEFT --}}
                    <div>
                        <span
                            class="inline-block bg-yellow-300 text-[#00A651] text-xs font-black px-4 py-2 rounded-full mb-6 uppercase tracking-wider">
                            Platform Resmi UMKM Sidoarjo
                        </span>

                        <h1 class="text-5xl lg:text-6xl font-black leading-[1.1]">
                            Belanja Lokal,<br>
                            <span class="text-yellow-300">Dukung UMKM</span><br>
                            Sidoarjo
                        </h1>

                        <p class="mt-6 text-green-100 leading-relaxed text-lg max-w-lg">
                            Temukan ribuan produk unggulan langsung dari pelaku UMKM lokal
                            Kabupaten Sidoarjo. Mulai dari makanan, fashion, kerajinan, hingga
                            produk kreatif lainnya.
                        </p>

                        <div class="mt-10 flex flex-wrap gap-4">
                            <a href="#produk"
                                class="px-8 py-4 bg-white text-[#00A651] font-black rounded-2xl hover:bg-yellow-300 transition shadow-lg text-lg">
                                Mulai Belanja
                            </a>
                            <a href="{{ route('umkm.create') }}"
                                class="px-8 py-4 border-2 border-white text-white font-bold rounded-2xl hover:bg-white/10 transition text-lg">
                                Daftarkan UMKM
                            </a>
                        </div>

                        <div class="grid grid-cols-3 gap-8 mt-16 pt-10 border-t border-white/20">
                            <div>
                                <h3 class="text-4xl font-black">1.2K+</h3>
                                <p class="text-green-200 text-sm mt-1">Produk</p>
                            </div>
                            <div>
                                <h3 class="text-4xl font-black">340+</h3>
                                <p class="text-green-200 text-sm mt-1">UMKM</p>
                            </div>
                            <div>
                                <h3 class="text-4xl font-black">8K+</h3>
                                <p class="text-green-200 text-sm mt-1">Pembeli</p>
                            </div>
                        </div>
                    </div>

                    {{-- RIGHT - Foto grid makanan UMKM Sidoarjo --}}
                    <div class="hidden lg:flex items-center justify-center">
                        <div class="relative w-full max-w-lg">

                            {{-- Grid 3x3 foto makanan --}}
                            {{-- RIGHT - Foto makanan UMKM Sidoarjo --}}
                            <div class="hidden lg:block">
                                <div class="relative">
                                    <div class="rounded-2xl overflow-hidden shadow-2xl">
                                        <img src="{{ asset('images/grid makanan.png') }}" class="w-full h-auto object-cover"
                                            alt="Produk UMKM Sidoarjo">
                                    </div>

                                    {{-- Overlay card --}}
                                    <div
                                        class="absolute -bottom-4 -left-4 bg-white text-gray-800 rounded-2xl p-4 shadow-xl">
                                        <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Produk
                                            Terlaris</p>
                                        <h4 class="font-black text-[#00A651] text-lg mt-1">340+ UMKM Aktif</h4>
                                    </div>
                                </div>
                            </div>

                            {{-- Card overlay bawah kiri --}}
                            <div class="absolute -bottom-5 -left-5 bg-white text-gray-800 rounded-2xl px-5 py-4 shadow-2xl">
                                <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Produk Terlaris</p>
                                <h4 class="font-black text-[#00A651] text-xl mt-1">340+ UMKM Aktif</h4>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- PRODUK + SIDEBAR --}}
        <section id="produk" class="py-16">
            <div class="max-w-7xl mx-auto px-6">
                <div class="grid lg:grid-cols-12 gap-8">
                    {{-- PRODUK --}}
                    <div class="lg:col-span-9">
                        <div class="flex items-end justify-between mb-8">
                            <div>
                                <p class="text-xs text-[#00A651] font-bold uppercase tracking-widest mb-1">Produk UMKM</p>
                                <h2 class="text-3xl font-black text-gray-800">Produk Unggulan</h2>
                                <p class="text-gray-400 text-sm mt-1">Temukan berbagai produk terbaik UMKM Kabupaten
                                    Sidoarjo</p>
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-5">
                            @forelse($products as $product)
                                <div
                                    class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all duration-200 group">
                                    <div class="relative overflow-hidden">
                                        <img src="{{ asset('storage/' . $product->image) }}"
                                            class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">
                                        <div class="absolute top-3 left-3">
                                            <span
                                                class="bg-white text-[#00A651] text-xs font-bold px-3 py-1 rounded-full shadow">
                                                {{ $product->category ?? 'UMKM' }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="p-4">
                                        <h3 class="font-bold text-gray-800 text-base leading-tight line-clamp-2">
                                            {{ $product->name }}</h3>
                                        <div class="mt-2 space-y-0.5">
                                            <p class="text-xs text-gray-500">
                                                {{ $product->umkm->nama_umkm ?? 'UMKM Sidoarjo' }}</p>
                                            <p class="text-xs text-gray-400">Sidoarjo</p>
                                        </div>
                                        <div class="mt-3">
                                            <h4 class="text-lg font-black text-[#00A651]">
                                                Rp{{ number_format($product->price, 0, ',', '.') }}
                                            </h4>
                                        </div>
                                        <a href="{{ route('produk.detail', $product->id) }}"
                                            class="block w-full mt-3 bg-[#00A651] hover:bg-green-700 text-white py-2.5 rounded-xl font-semibold text-sm transition text-center">
                                            Beli Sekarang
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-3 text-center py-20">
                                    <div
                                        class="w-20 h-20 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                        </svg>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-400">Belum ada produk</h3>
                                    <p class="text-gray-300 text-sm mt-1">Produk UMKM akan segera hadir</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- FOOTER --}}
        <footer class="bg-[#263238] text-white py-12 mt-10">
            <div class="max-w-7xl mx-auto px-6">
                <div class="grid md:grid-cols-3 gap-10 pb-10 border-b border-white/10">
                    <div>
                        <div class="flex items-center gap-3 mb-4">
                            <img src="{{ asset('images/logo_darjo.png') }}" alt="Logo"
                                class="w-10 h-10 object-contain">
                            <div>
                                <h3 class="font-black text-lg">Sidoarjo<span class="text-[#00A651]">.UMKM</span></h3>
                                <p class="text-gray-400 text-xs">Marketplace UMKM Lokal</p>
                            </div>
                        </div>
                        <p class="text-gray-400 text-sm leading-relaxed">
                            Platform resmi digital untuk mendukung pertumbuhan UMKM Kabupaten Sidoarjo.
                        </p>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm uppercase tracking-wider mb-4 text-gray-300">Layanan</h4>
                        <ul class="space-y-2 text-gray-400 text-sm">
                            <li><a href="#produk" class="hover:text-[#00A651] transition">Belanja Produk</a></li>
                            <li><a href="{{ route('umkm.create') }}" class="hover:text-[#00A651] transition">Daftarkan
                                    UMKM</a></li>
                            <li><a href="{{ route('login') }}" class="hover:text-[#00A651] transition">Masuk</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-[#00A651] transition">Daftar</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm uppercase tracking-wider mb-4 text-gray-300">Kontak</h4>
                        <ul class="space-y-2 text-gray-400 text-sm">
                            <li>Kabupaten Sidoarjo, Jawa Timur</li>
                            <li>gustavfabian07@gmail.com</li>
                            <li>(083) 112000681</li>
                        </ul>
                    </div>
                </div>
                <div class="pt-6 flex flex-col md:flex-row items-center justify-between gap-3">
                    <p class="text-gray-400 text-sm">© {{ date('Y') }} Sidoarjo.UMKM — Semua Hak Dilindungi</p>
                    <p class="text-gray-500 text-xs">Dinas Koperasi & UMKM Kabupaten Sidoarjo</p>
                </div>
            </div>
        </footer>

    </div>
@endsection
