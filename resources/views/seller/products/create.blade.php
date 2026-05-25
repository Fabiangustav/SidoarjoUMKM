@extends('layouts.seller')

@section('title', 'Tambah Produk Baru')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Tambah Produk Baru</h1>
            <p class="text-gray-600">Isi informasi produk dari UMKM Anda</p>
        </div>

        <div class="bg-white rounded-3xl shadow-sm p-8">
            <form action="{{ route('seller.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Foto Produk -->
                <div class="mb-8">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Foto Produk <span
                            class="text-red-500">*</span></label>
                    <div class="border-2 border-dashed border-gray-300 rounded-3xl p-12 text-center hover:border-[#00A651] transition cursor-pointer"
                        onclick="document.getElementById('image').click()">
                        <input type="file" name="image" id="image" class="hidden" accept="image/*">
                        <div
                            class="mx-auto w-20 h-20 bg-gray-100 rounded-2xl flex items-center justify-center text-5xl mb-4">
                            📸
                        </div>
                        <p class="text-gray-500 font-medium">Klik atau tarik foto ke sini</p>
                        <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG (maksimal 5 MB)</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama Produk -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Produk <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="name"
                            class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-[#00A651] focus:ring-1"
                            placeholder="Contoh: Lontong Kupang Pak Andre" required>
                    </div>

                    <!-- Harga -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Harga (Rp) <span
                                class="text-red-500">*</span></label>
                        <input type="number" name="price"
                            class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-[#00A651]"
                            placeholder="25000" required>
                    </div>

                    <!-- Stok -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Stok <span
                                class="text-red-500">*</span></label>
                        <input type="number" name="stock"
                            class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-[#00A651]"
                            placeholder="100" required>
                    </div>

                    <!-- Kategori -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori Produk</label>
                        <select name="category_id"
                            class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-[#00A651]">
                            <option value="">Pilih Kategori</option>
                            <option value="1">Makanan</option>
                            <option value="2">Minuman</option>
                            <option value="3">Fashion</option>
                            <option value="4">Kerajinan</option>
                            <option value="5">Kecantikan</option>
                            <option value="6">Lainnya</option>
                        </select>
                    </div>

                    <!-- Deskripsi -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Produk</label>
                        <textarea name="description" rows="6"
                            class="w-full px-5 py-4 border border-gray-300 rounded-3xl focus:outline-none focus:border-[#00A651]"
                            placeholder="Jelaskan detail produk, bahan, ukuran, dll..."></textarea>
                    </div>
                </div>

                <div class="flex gap-4 mt-10">
                    <button type="submit"
                        class="flex-1 bg-[#00A651] hover:bg-green-700 text-white py-4 rounded-2xl font-bold text-lg transition">
                        💾 Simpan Produk
                    </button>
                    <a href="{{ route('seller.dashboard') }}"
                        class="flex-1 border border-gray-300 text-gray-700 py-4 rounded-2xl font-medium text-center hover:bg-gray-50 transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
