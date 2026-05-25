<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard - Dinas Koperasi')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        body {
            font-family: 'Inter', system-ui, sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100">

    <div class="flex h-screen overflow-hidden">

        <!-- SIDEBAR ADMIN -->
        <div class="w-72 bg-[#0f172a] text-white flex flex-col h-screen">
            <div class="p-6 border-b border-white/10">
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 bg-[#00A651] rounded-2xl flex items-center justify-center text-white font-bold text-2xl">
                        DK</div>
                    <div>
                        <h1 class="text-xl font-bold">Dinas Koperasi</h1>
                        <p class="text-xs text-green-400">Sidoarjo.UMKM</p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 p-4 space-y-1">
                <a href="/admin/dashboard"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/25 transition-all
              {{ request()->is('admin/dashboard') ? 'bg-white/20 font-medium' : '' }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="/admin/umkm/verifikasi"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/25 transition-all
              {{ request()->is('admin/umkm/verifikasi') ? 'bg-white/20 font-medium' : '' }}">
                    <i class="fas fa-check-circle"></i> Verifikasi Daftar UMKM
                </a>
                <a href="{{ route('admin.umkm.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10">
                    <i class="fas fa-store"></i> Mengelola Data UMKM
                </a>
                <a href="{{ route('admin.semua-data') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/25 transition-all">
                    <i class="fas fa-database"></i> Melihat Semua Data
                </a>
                <a href="{{ route('admin.user.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/25 transition-all
          @if (request()->routeIs('admin.user.*')) bg-white/25 font-semibold @endif">
                    <i class="fas fa-users-cog"></i>
                    Manajemen User & Seller
                </a>
            </nav>

            <!-- PROFILE + LOGOUT -->
            <div class="p-4 border-t border-white/10">
                <div class="flex items-center gap-3 px-4 py-3">
                    <div
                        class="w-9 h-9 bg-green-400 rounded-full flex items-center justify-center text-white font-bold">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="flex-1">
                        <p class="font-medium">{{ Auth::user()->name ?? 'Admin' }}</p>
                        <p class="text-xs text-green-400">Admin Dinas</p>
                    </div>
                </div>

                <!-- LOGOUT YANG BENAR -->
                <form action="{{ route('logout') }}" method="POST" class="mt-2">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 text-red-400 hover:bg-white/10 rounded-2xl transition-all text-left">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="flex-1 overflow-auto">
            @yield('content')
        </div>
    </div>

</body>

</html>
