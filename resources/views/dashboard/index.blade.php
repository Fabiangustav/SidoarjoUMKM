{{-- resources/views/dashboard/index.blade.php --}}

@extends('layouts.app')

@section('content')
    @php
        $user = Auth::user();
        $status = $user->umkm_status ?? null;
    @endphp

    <div class="min-h-screen bg-gray-50">

        {{-- NAVBAR --}}
        <nav class="bg-[#00A651] text-white sticky top-0 z-50 shadow-lg">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex items-center justify-between h-20 gap-5">

                    <a href="/" class="flex items-center gap-3 shrink-0">
                        <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center shadow">
                            <span class="text-[#00A651] text-xl font-black">SU</span>
                        </div>
                        <div class="leading-tight">
                            <h1 class="text-2xl font-black">Sidoarjo<span class="font-medium">.UMKM</span></h1>
                            <p class="text-[11px] text-green-100">Marketplace UMKM Lokal</p>
                        </div>
                    </a>

                    <div class="hidden md:block flex-1 max-w-2xl">
                        <div class="relative">
                            <input type="text" placeholder="Cari produk UMKM Sidoarjo..."
                                class="w-full py-3 pl-6 pr-14 rounded-full text-gray-700 text-sm focus:outline-none focus:ring-4 focus:ring-green-300 shadow-inner">
                            <button
                                class="absolute right-2 top-1/2 -translate-y-1/2 bg-[#00A651] hover:bg-green-700 text-white w-10 h-10 rounded-full transition border-2 border-white text-xs">
                                Cari
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        @if ($status == 'verified')
                            <a href="#"
                                class="hidden md:block px-4 py-2 text-sm font-semibold hover:bg-white/20 rounded-xl transition">Produk
                                Saya</a>
                            <a href="#"
                                class="hidden md:block px-4 py-2 text-sm font-semibold hover:bg-white/20 rounded-xl transition">Pesanan</a>
                        @endif

                        <div class="flex items-center gap-2 bg-white/10 px-4 py-2 rounded-xl">
                            <div
                                class="w-8 h-8 rounded-full bg-yellow-300 flex items-center justify-center text-[#00A651] font-black text-sm shrink-0">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div class="hidden lg:block leading-tight">
                                <p class="text-sm font-bold">{{ $user->name }}</p>
                                <p class="text-[10px] text-green-200">{{ $status == 'verified' ? 'Seller UMKM' : 'User' }}
                                </p>
                            </div>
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
                    </div>

                </div>
            </div>
        </nav>

        {{-- CONTENT --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

            {{-- BELUM DAFTAR UMKM --}}
            @if ($status == null)
                <div class="bg-white rounded-3xl p-10 shadow-sm border border-gray-100">
                    <div class="grid lg:grid-cols-2 gap-10 items-center">

                        <div>
                            <span
                                class="inline-flex items-center gap-2 bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">
                                Selamat Datang di SIDOARJO.UMKM
                            </span>
                            <h1 class="text-4xl font-black text-gray-800 leading-tight mt-5">
                                Mulai Daftarkan UMKM Anda Sekarang
                            </h1>
                            <p class="text-gray-500 mt-5 leading-relaxed">
                                Bergabung bersama marketplace UMKM lokal Kabupaten Sidoarjo.
                                Promosikan produk Anda, tingkatkan penjualan, dan jangkau lebih banyak pelanggan.
                            </p>
                            <div class="flex flex-wrap gap-4 mt-8">
                                <a href="{{ route('umkm.create') }}"
                                    class="bg-[#00A651] hover:bg-green-700 text-white px-7 py-3 rounded-2xl font-bold shadow-lg transition">
                                    + Daftar UMKM
                                </a>
                                <a href="#"
                                    class="border border-gray-200 hover:bg-gray-50 text-gray-700 px-7 py-3 rounded-2xl font-semibold transition">
                                    Pelajari Sistem
                                </a>
                            </div>
                        </div>

                        <div class="flex justify-center">
                            <div
                                class="w-full max-w-md bg-gradient-to-br from-green-500 to-green-700 rounded-[40px] p-10 text-white shadow-2xl">
                                <h2 class="text-2xl font-black">Marketplace UMKM Modern</h2>
                                <p class="text-green-100 mt-3">
                                    Sistem digital untuk membantu UMKM Sidoarjo berkembang lebih cepat.
                                </p>
                                <div class="grid grid-cols-2 gap-4 mt-8">
                                    <div class="bg-white/10 rounded-2xl p-4 backdrop-blur">
                                        <h3 class="text-3xl font-black">100+</h3>
                                        <p class="text-sm text-green-100 mt-1">UMKM Aktif</p>
                                    </div>
                                    <div class="bg-white/10 rounded-2xl p-4 backdrop-blur">
                                        <h3 class="text-3xl font-black">24/7</h3>
                                        <p class="text-sm text-green-100 mt-1">Marketplace Online</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            @endif

            {{-- MENUNGGU VERIFIKASI --}}
            @if ($status == 'pending')
                <div class="bg-white rounded-3xl p-10 shadow-sm border border-gray-100 text-center">
                    <div class="w-28 h-28 rounded-full bg-yellow-100 flex items-center justify-center text-5xl mx-auto">
                        ⏳
                    </div>
                    <h1 class="text-4xl font-black text-gray-800 mt-8">Verifikasi Sedang Diproses</h1>
                    <p class="text-gray-500 max-w-2xl mx-auto mt-5 leading-relaxed">
                        Data UMKM Anda sudah berhasil dikirim. Admin sedang melakukan proses pengecekan dan verifikasi data.
                    </p>
                    <div class="max-w-xl mx-auto mt-10 bg-yellow-50 border border-yellow-200 rounded-3xl p-6">
                        <h3 class="font-bold text-yellow-700 text-lg">Status Pendaftaran</h3>
                        <p class="text-yellow-600 mt-2 text-sm leading-relaxed">
                            Mohon tunggu 1x24 jam untuk proses verifikasi admin.
                            Setelah diverifikasi, Anda dapat mulai upload produk dan berjualan.
                        </p>
                    </div>
                </div>
            @endif

            {{-- SUDAH VERIFIED --}}
            @if ($status == 'verified')
                <div
                    class="bg-gradient-to-r from-[#00A651] to-green-600 rounded-[35px] p-10 text-white shadow-xl relative overflow-hidden">
                    <div class="relative z-10">
                        <p class="uppercase tracking-[0.3em] text-green-100 text-xs font-semibold">Seller Dashboard</p>
                        <h1 class="text-4xl lg:text-5xl font-black mt-4 leading-tight">
                            Selamat Datang, {{ $user->name }}
                        </h1>
                        <p class="text-green-50 mt-5 max-w-2xl leading-relaxed">
                            Kelola toko UMKM Anda, upload produk terbaik, dan tingkatkan penjualan marketplace lokal
                            Sidoarjo.
                        </p>
                        <a href="#"
                            class="inline-flex items-center gap-2 bg-white text-[#00A651] px-7 py-3 rounded-2xl font-bold mt-7 shadow-lg hover:bg-yellow-300 transition">
                            + Tambah Produk Baru
                        </a>
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-6 mt-8">
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-400 text-sm">Total Produk</p>
                                <h2 class="text-5xl font-black text-gray-800 mt-2">12</h2>
                                <p class="text-green-600 text-sm mt-2 font-medium">↑ 2 produk baru bulan ini</p>
                            </div>
                            <div
                                class="w-16 h-16 rounded-2xl bg-green-50 flex items-center justify-center text-2xl font-bold text-green-600">
                                Prd</div>
                        </div>
                    </div>
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-400 text-sm">Pesanan</p>
                                <h2 class="text-5xl font-black text-gray-800 mt-2">28</h2>
                                <p class="text-blue-600 text-sm mt-2 font-medium">↑ 5 pesanan baru hari ini</p>
                            </div>
                            <div
                                class="w-16 h-16 rounded-2xl bg-blue-50 flex items-center justify-center text-2xl font-bold text-blue-600">
                                Ord</div>
                        </div>
                    </div>
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-400 text-sm">Pendapatan</p>
                                <h2 class="text-5xl font-black text-gray-800 mt-2">Rp5JT</h2>
                                <p class="text-yellow-600 text-sm mt-2 font-medium">↑ Naik 12% bulan ini</p>
                            </div>
                            <div
                                class="w-16 h-16 rounded-2xl bg-yellow-50 flex items-center justify-center text-2xl font-bold text-yellow-600">
                                Rp</div>
                        </div>
                    </div>
                </div>
            @endif

        </div>

    </div>
@endsection
