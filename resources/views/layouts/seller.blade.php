<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Seller Dashboard - Sidoarjo UMKM')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap');

        body {
            font-family: 'Inter', system-ui, sans-serif;
        }

        .sidebar {
            background: linear-gradient(to bottom, #00A651, #008C44);
        }
    </style>
</head>

<body class="bg-gray-100">

    <div class="flex h-screen overflow-hidden">

        <!-- SIDEBAR -->
        <div class="w-72 sidebar text-white flex flex-col">

            <!-- PROFILE SELLER -->
            <div class="p-5 border-b border-white/10">

                <div class="flex items-center justify-between">

                    <!-- LEFT -->
                    <div class="flex items-center gap-3 min-w-0">

                        <!-- FOTO PROFILE -->
                        <div class="relative shrink-0">

                            @if (Auth::user()->umkm && Auth::user()->umkm->foto)
                                <img src="{{ asset('storage/' . Auth::user()->umkm->foto) }}"
                                    class="w-14 h-14 rounded-full object-cover border-2 border-white shadow-lg">
                            @else
                                <div class="w-14 h-14 rounded-full bg-white flex items-center justify-center shadow-lg">
                                    <span class="text-[#00A651] font-black text-xl">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </span>
                                </div>
                            @endif

                            <!-- STATUS ONLINE -->
                            <div
                                class="absolute bottom-0 right-0 w-4 h-4 bg-green-300 border-2 border-white rounded-full">
                            </div>

                        </div>

                        <!-- NAMA -->
                        <div class="min-w-0">

                            <h2 class="font-bold text-lg truncate">
                                {{ Auth::user()->name }}
                            </h2>

                            <p class="text-green-100 text-sm">
                                Seller Panel
                            </p>

                        </div>

                    </div>

                    <!-- DROPDOWN -->
                    <div class="relative group">

                        <button
                            class="w-10 h-10 rounded-xl bg-white/10 hover:bg-white/20 flex items-center justify-center transition">

                            <i class="fas fa-chevron-down text-sm"></i>

                        </button>

                        <!-- MENU -->
                        <div
                            class="absolute right-0 mt-3 w-64 bg-white rounded-2xl shadow-2xl overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">

                            <!-- HEADER -->
                            <div class="p-5 text-center border-b">

                                @if (Auth::user()->photo)
                                    <img src="{{ asset('storage/' . Auth::user()->photo) }}"
                                        class="w-20 h-20 rounded-full object-cover mx-auto border shadow">
                                @else
                                    <div
                                        class="w-20 h-20 rounded-full bg-[#00A651] text-white flex items-center justify-center mx-auto text-3xl font-black shadow">

                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}

                                    </div>
                                @endif

                                <h3 class="mt-4 text-gray-800 font-bold text-lg">
                                    {{ Auth::user()->name }}
                                </h3>

                                <p class="text-gray-400 text-sm">
                                    Seller UMKM
                                </p>

                            </div>

                            <!-- MENU ITEM -->
                            <div class="py-2">

                                {{-- Profil Toko - tetap seperti semula --}}
                                <a href="{{ route('seller.profil.edit') }}"
                                    class="flex items-center gap-3 px-5 py-3 text-gray-700 hover:bg-gray-100 transition">
                                    <i class="fas fa-store w-5"></i>
                                    Profil Toko
                                </a>

                                {{-- Pengaturan Toko - ganti ke route baru --}}
                                <a href="{{ route('seller.notification.edit') }}"
                                    class="flex items-center gap-3 px-5 py-3 text-gray-700 hover:bg-gray-100 transition">
                                    <i class="fas fa-cog w-5"></i>
                                    Pengaturan Toko
                                </a>

                                <a href="#"
                                    class="flex items-center gap-3 px-5 py-3 text-gray-700 hover:bg-gray-100 transition">

                                    <i class="fas fa-globe w-5"></i>
                                    Bahasa Indonesia

                                </a>

                            </div>

                            <!-- LOGOUT -->
                            <div class="border-t">

                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf

                                    <button
                                        class="w-full text-left flex items-center gap-3 px-5 py-4 text-red-500 hover:bg-red-50 transition">

                                        <i class="fas fa-sign-out-alt w-5"></i>
                                        Logout

                                    </button>
                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- NAVIGATION -->
            <nav class="flex-1 p-4 space-y-2">

                <a href="{{ route('seller.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-white/10 transition
                @if (request()->routeIs('seller.dashboard')) bg-white/20 font-semibold @endif">

                    <i class="fas fa-gauge-high w-5"></i>
                    Dashboard

                </a>

                <a href="{{ route('seller.products.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-white/10 transition
                @if (request()->routeIs('seller.products.*')) bg-white/20 font-semibold @endif">

                    <i class="fas fa-box w-5"></i>
                    Produk

                </a>

                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-white/10 transition">

                    <i class="fas fa-cart-shopping w-5"></i>
                    Pesanan

                </a>

            </nav>

            <!-- FOOTER -->
            <div class="p-4 border-t border-white/10">

                <div class="bg-white/10 rounded-2xl p-4">

                    <p class="text-sm text-green-100">
                        Login sebagai
                    </p>

                    <h3 class="font-bold text-lg truncate">
                        {{ Auth::user()->name }}
                    </h3>

                </div>

            </div>

        </div>

        <!-- CONTENT -->
        <div class="flex-1 overflow-auto">

            <div class="p-8">
                @yield('content')
            </div>

        </div>

    </div>

</body>

</html>
