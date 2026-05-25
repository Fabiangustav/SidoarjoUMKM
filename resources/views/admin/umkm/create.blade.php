@extends('layouts.app')

@section('title', 'Daftar UMKM Baru')

@section('content')
    <div class="max-w-2xl mx-auto mt-10">
        <div class="bg-white rounded-3xl shadow-lg p-8">
            <h1 class="text-3xl font-bold text-center mb-8">Daftarkan UMKM Anda</h1>

            <form action="{{ route('umkm.store') }}" method="POST">
                @csrf

                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">Nama UMKM</label>
                    <input type="text" name="nama_umkm"
                        class="w-full px-5 py-3 border border-gray-300 rounded-2xl focus:outline-none focus:border-[#00A651]"
                        placeholder="Contoh: Lontong Kupang Pak Andre" required>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium mb-2">Kategori</label>
                        <input type="text" name="kategori"
                            class="w-full px-5 py-3 border border-gray-300 rounded-2xl focus:outline-none focus:border-[#00A651]"
                            placeholder="Makanan / Minuman / dll" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2">Kecamatan</label>
                        <input type="text" name="kecamatan"
                            class="w-full px-5 py-3 border border-gray-300 rounded-2xl focus:outline-none focus:border-[#00A651]"
                            placeholder="Buduran / dll" required>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">Nama Pemilik</label>
                    <input type="text" name="nama_pemilik"
                        class="w-full px-5 py-3 border border-gray-300 rounded-2xl focus:outline-none focus:border-[#00A651]"
                        value="{{ Auth::user()->name }}" required>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">No HP</label>
                    <input type="text" name="no_hp"
                        class="w-full px-5 py-3 border border-gray-300 rounded-2xl focus:outline-none focus:border-[#00A651]"
                        placeholder="083112000681" required>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">Deskripsi</label>
                    <textarea name="deskripsi" rows="4"
                        class="w-full px-5 py-3 border border-gray-300 rounded-2xl focus:outline-none focus:border-[#00A651]"
                        placeholder="Jelaskan singkat tentang UMKM Anda..."></textarea>
                </div>

                <div class="flex gap-4">
                    <button type="submit"
                        class="flex-1 bg-[#00A651] hover:bg-green-700 text-white py-4 rounded-2xl font-bold">
                        Daftarkan UMKM
                    </button>
                    <a href="{{ route('seller.dashboard') }}"
                        class="flex-1 border border-gray-300 text-center py-4 rounded-2xl font-medium hover:bg-gray-50">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
