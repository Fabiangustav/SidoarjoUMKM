{{-- resources/views/frontend/home.blade.php --}}

@extends('layouts.app')

@section('title', 'Sidoarjo.UMKM - Marketplace UMKM Sidoarjo')

@section('content')

    <div class="min-h-screen bg-gray-100">

        {{-- ================= NAVBAR ================= --}}
        <nav class="bg-[#00A651] text-white sticky top-0 z-50 shadow-lg">

            <div class="max-w-7xl mx-auto px-6">

                <div class="flex items-center justify-between h-20 gap-5">

                    {{-- LOGO --}}
                    <a href="/" class="flex items-center gap-3 shrink-0">

                        <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center shadow">
                            <span class="text-[#00A651] text-xl font-black">SU</span>
                        </div>

                        <div class="leading-tight">
                            <h1 class="text-2xl font-black">
                                Sidoarjo<span class="font-medium">.UMKM</span>
                            </h1>

                            <p class="text-[11px] text-green-100">
                                Marketplace UMKM Lokal
                            </p>
                        </div>

                    </a>


                    {{-- SEARCH --}}
                    <div class="hidden md:block flex-1 max-w-2xl">

                        <div class="relative">

                            <input type="text" placeholder="Cari produk UMKM Sidoarjo..."
                                class="w-full py-3 pl-6 pr-14 rounded-full text-gray-700 text-sm focus:outline-none focus:ring-4 focus:ring-green-300 shadow-inner">

                            <button
                                class="absolute right-2 top-1/2 -translate-y-1/2 bg-[#00A651] hover:bg-green-700 text-white w-10 h-10 rounded-full transition">

                                🔍

                            </button>

                        </div>

                    </div>


                    {{-- MENU --}}
                    <div class="flex items-center gap-3 shrink-0">

                        @auth
                            {{-- Avatar + Nama --}}
                            <div class="flex items-center gap-2 bg-white/10 px-4 py-2 rounded-xl">
                                <div
                                    class="w-8 h-8 rounded-full bg-yellow-300 flex items-center justify-center text-[#00A651] font-black text-sm shrink-0">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <span class="text-sm font-semibold hidden lg:block">{{ auth()->user()->name }}</span>
                            </div>

                            <a href="{{ route('dashboard') }}"
                                class="px-5 py-2.5 rounded-xl bg-white text-[#00A651] text-sm font-bold hover:bg-green-50 transition">
                                Dashboard
                            </a>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button
                                    class="px-5 py-2.5 rounded-xl bg-red-500 hover:bg-red-600 text-white text-sm font-bold transition">
                                    Logout
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}"
                                class="px-5 py-2.5 text-sm font-semibold hover:bg-white/20 rounded-xl transition">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}"
                                class="bg-white text-[#00A651] px-5 py-2.5 rounded-xl text-sm font-black hover:bg-yellow-300 transition shadow">
                                Daftar
                            </a>
                        @endauth

                    </div>

                </div>

            </div>

        </nav>


        {{-- ================= HERO ================= --}}
        <section class="bg-gradient-to-br from-[#00A651] via-green-700 to-emerald-900 text-white overflow-hidden relative">

            {{-- BACKGROUND --}}
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-10 left-10 text-[180px]">🛍️</div>
                <div class="absolute bottom-0 right-0 text-[220px]">🏪</div>
            </div>

            <div class="max-w-7xl mx-auto px-6 py-24 relative z-10">

                <div class="grid lg:grid-cols-2 gap-12 items-center">

                    {{-- LEFT --}}
                    <div>

                        <span
                            class="inline-flex items-center gap-2 bg-yellow-300 text-[#00A651] text-sm font-black px-5 py-2 rounded-full shadow">

                            🌟 Platform Resmi UMKM Sidoarjo

                        </span>

                        <h1 class="mt-7 text-5xl lg:text-6xl font-black leading-tight">

                            Belanja Lokal,
                            <span class="text-yellow-300">
                                Dukung UMKM Sidoarjo
                            </span>

                        </h1>

                        <p class="mt-6 text-lg text-green-100 leading-relaxed max-w-xl">

                            Temukan ribuan produk unggulan langsung dari pelaku UMKM lokal Kabupaten Sidoarjo.
                            Mulai dari makanan, fashion, kerajinan, hingga produk kreatif lainnya.

                        </p>

                        {{-- BUTTON --}}
                        <div class="mt-10 flex flex-col sm:flex-row gap-4">

                            <a href="#produk"
                                class="bg-white text-[#00A651] font-black text-lg px-10 py-4 rounded-2xl hover:bg-yellow-300 transition shadow-lg text-center">

                                Mulai Belanja →

                            </a>

                            <a href="{{ route('register') }}"
                                class="border-2 border-white text-white font-bold text-lg px-10 py-4 rounded-2xl hover:bg-white/10 transition text-center">

                                Daftarkan UMKM

                            </a>

                        </div>


                        {{-- STATS --}}
                        <div class="grid grid-cols-3 gap-6 mt-16 max-w-xl">

                            <div>
                                <h3 class="text-4xl font-black">1.2K+</h3>
                                <p class="text-green-200 mt-1">Produk</p>
                            </div>

                            <div>
                                <h3 class="text-4xl font-black">340+</h3>
                                <p class="text-green-200 mt-1">UMKM</p>
                            </div>

                            <div>
                                <h3 class="text-4xl font-black">8K+</h3>
                                <p class="text-green-200 mt-1">Pembeli</p>
                            </div>

                        </div>

                    </div>


                    {{-- RIGHT --}}
                    <div class="hidden lg:block">

                        <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-[40px] p-8 shadow-2xl">

                            <div class="grid grid-cols-2 gap-5">

                                <div class="bg-white rounded-3xl p-6 text-center shadow-lg">
                                    <div class="text-5xl">🍜</div>
                                    <h3 class="mt-4 text-gray-800 font-black text-lg">Kuliner</h3>
                                    <p class="text-gray-500 text-sm mt-1">Makanan & Minuman</p>
                                </div>

                                <div class="bg-white rounded-3xl p-6 text-center shadow-lg">
                                    <div class="text-5xl">👕</div>
                                    <h3 class="mt-4 text-gray-800 font-black text-lg">Fashion</h3>
                                    <p class="text-gray-500 text-sm mt-1">Produk lokal</p>
                                </div>

                                <div class="bg-white rounded-3xl p-6 text-center shadow-lg">
                                    <div class="text-5xl">🪴</div>
                                    <h3 class="mt-4 text-gray-800 font-black text-lg">Kerajinan</h3>
                                    <p class="text-gray-500 text-sm mt-1">Handmade UMKM</p>
                                </div>

                                <div class="bg-white rounded-3xl p-6 text-center shadow-lg">
                                    <div class="text-5xl">💄</div>
                                    <h3 class="mt-4 text-gray-800 font-black text-lg">Kecantikan</h3>
                                    <p class="text-gray-500 text-sm mt-1">Produk beauty</p>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>



        {{-- ================= PRODUK + SIDEBAR ================= --}}
        <section id="produk" class="py-20">

            <div class="max-w-7xl mx-auto px-6">

                <div class="grid lg:grid-cols-12 gap-8">

                    {{-- ================= SIDEBAR KATEGORI ================= --}}
                    <div class="lg:col-span-3">

                        <div class="bg-white rounded-[30px] shadow-sm border border-gray-100 p-6 sticky top-24">

                            <div class="mb-8">

                                <h2 class="text-3xl font-black text-gray-800">
                                    Kategori
                                </h2>

                                <p class="text-gray-400 text-sm mt-2">
                                    Pilih kategori produk UMKM
                                </p>

                            </div>


                            {{-- CATEGORY LIST --}}
                            <div class="space-y-4">

                                @foreach ([['emoji' => '🍱', 'title' => 'Makanan', 'desc' => 'Kuliner lokal'], ['emoji' => '🥤', 'title' => 'Minuman', 'desc' => 'Minuman segar'], ['emoji' => '👗', 'title' => 'Fashion', 'desc' => 'Pakaian lokal'], ['emoji' => '🪴', 'title' => 'Kerajinan', 'desc' => 'Handmade UMKM'], ['emoji' => '💄', 'title' => 'Kecantikan', 'desc' => 'Beauty & skincare'], ['emoji' => '📦', 'title' => 'Lainnya', 'desc' => 'Kategori lainnya']] as $cat)
                                    <a href="#"
                                        class="group flex items-center gap-4 p-4 rounded-2xl border border-gray-100 hover:border-[#00A651] hover:bg-green-50 transition-all">

                                        <div
                                            class="w-14 h-14 rounded-2xl bg-green-100 flex items-center justify-center text-3xl">

                                            {{ $cat['emoji'] }}

                                        </div>

                                        <div>

                                            <h3 class="font-black text-gray-800 group-hover:text-[#00A651]">

                                                {{ $cat['title'] }}

                                            </h3>

                                            <p class="text-xs text-gray-400 mt-1">
                                                {{ $cat['desc'] }}
                                            </p>

                                        </div>

                                    </a>
                                @endforeach

                            </div>

                        </div>

                    </div>



                    {{-- ================= PRODUK ================= --}}
                    <div class="lg:col-span-9">

                        {{-- TITLE --}}
                        <div class="mb-10">

                            <span class="bg-green-100 text-[#00A651] px-5 py-2 rounded-full text-sm font-bold">

                                PRODUK UMKM

                            </span>

                            <h2 class="mt-5 text-4xl font-black text-gray-800">
                                Produk Unggulan
                            </h2>

                            <p class="text-gray-500 mt-3">
                                Temukan berbagai produk terbaik UMKM Kabupaten Sidoarjo
                            </p>

                        </div>


                        {{-- GRID PRODUK --}}
                        <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-6">

                            @for ($i = 1; $i <= 6; $i++)
                                <div
                                    class="bg-white rounded-3xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">

                                    {{-- IMAGE --}}
                                    <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836"
                                        class="w-full h-52 object-cover">

                                    {{-- CONTENT --}}
                                    <div class="p-5">

                                        <span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1 rounded-full">

                                            Food & Culinary

                                        </span>

                                        <h3 class="text-xl font-black text-gray-800 mt-4">
                                            Produk UMKM {{ $i }}
                                        </h3>

                                        <div class="mt-3 space-y-1 text-sm text-gray-500">

                                            <p>🏪 Toko UMKM</p>
                                            <p>📍 Sidoarjo</p>

                                        </div>

                                        <div class="mt-5">

                                            <h4 class="text-2xl font-black text-[#00A651]">
                                                Rp25.000
                                            </h4>

                                        </div>

                                        <button
                                            class="w-full mt-5 bg-[#00A651] hover:bg-green-700 text-white py-3 rounded-2xl font-bold transition">

                                            + Keranjang

                                        </button>

                                    </div>

                                </div>
                            @endfor

                        </div>

                    </div>

                </div>

            </div>

        </section>



        {{-- ================= FOOTER ================= --}}
        <footer class="bg-[#00A651] text-white py-10 mt-10">

            <div class="max-w-7xl mx-auto px-6">

                <div class="flex flex-col md:flex-row items-center justify-between gap-5">

                    <div>

                        <h3 class="text-2xl font-black">
                            Sidoarjo.UMKM
                        </h3>

                        <p class="text-green-100 text-sm mt-2">
                            Platform Resmi UMKM Kabupaten Sidoarjo
                        </p>

                    </div>

                    <div class="text-sm text-green-100">
                        © {{ date('Y') }} Semua Hak Dilindungi
                    </div>

                </div>

            </div>

        </footer>

    </div>

@endsection
