@extends('layouts.app')

@section('title', 'Verifikasi Daftar UMKM - Admin')

@section('content')
    <div class="min-h-screen bg-gray-100 flex">

        <!-- SIDEBAR -->
        <div class="w-72 bg-[#0f172a] text-white h-screen fixed">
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
                <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="/admin/umkm/verifikasi"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 bg-white/10 font-medium">
                    <i class="fas fa-check-circle"></i> Verifikasi Daftar UMKM
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10">
                    <i class="fas fa-store"></i> Mengelola Data UMKM
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10">
                    <i class="fas fa-database"></i> Melihat Semua Data
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10">
                    <i class="fas fa-users-cog"></i> Manajemen User & Seller
                </a>
            </nav>

            <div class="p-4 border-t border-white/10 mt-auto">
                <div class="flex items-center gap-3 px-4 py-3">
                    <div class="w-9 h-9 bg-green-400 rounded-full flex items-center justify-center text-white font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-medium">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-green-400">Admin Dinas</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="ml-72 flex-1 p-8">
            <h1 class="text-3xl font-bold mb-2">Verifikasi Daftar UMKM</h1>
            <p class="text-gray-600 mb-8">Daftar UMKM yang belum diverifikasi</p>

            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-2xl mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-3xl shadow overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left">Nama UMKM</th>
                            <th class="px-6 py-4 text-left">Pemilik</th>
                            <th class="px-6 py-4 text-left">Kategori</th>
                            <th class="px-6 py-4 text-left">No HP</th>
                            <th class="px-6 py-4 text-left">Tanggal Daftar</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($umkms as $umkm)
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium">{{ $umkm->nama_umkm }}</td>
                                <td class="px-6 py-4">{{ $umkm->nama_pemilik }}</td>
                                <td class="px-6 py-4">{{ $umkm->kategori }}</td>
                                <td class="px-6 py-4">{{ $umkm->no_hp }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $umkm->created_at->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-center">
                                    <form action="/admin/umkm/{{ $umkm->id }}/verify" method="POST">
                                        @csrf
                                        <button type="submit" onclick="return confirm('Verifikasi UMKM ini?')"
                                            class="bg-[#00A651] hover:bg-green-700 text-white px-6 py-2 rounded-2xl text-sm font-medium">
                                            ✅ Verifikasi
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                                    ✅ Semua UMKM sudah diverifikasi
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
