@extends('layouts.seller')

@section('title', 'Daftar Produk Saya')

@section('content')
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Produk Saya</h1>
            <a href="{{ route('seller.products.create') }}"
                class="bg-[#00A651] text-white px-6 py-3 rounded-2xl font-medium hover:bg-green-700 transition flex items-center gap-2">
                <i class="fas fa-plus"></i> Tambah Produk Baru
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-2xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if ($products->isEmpty())
            <div class="bg-white rounded-3xl p-16 text-center">
                <div class="text-6xl mb-6">📦</div>
                <h3 class="text-xl font-semibold text-gray-600">Belum ada produk</h3>
                <p class="text-gray-500 mt-2">Mulai tambahkan produk pertama Anda</p>
                <a href="{{ route('seller.products.create') }}"
                    class="mt-6 inline-block bg-[#00A651] text-white px-8 py-3 rounded-2xl font-medium">
                    + Tambah Produk
                </a>
            </div>
        @else
            <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Produk</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Harga</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Stok</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Status</th>
                            <th class="px-6 py-4 text-center text-sm font-medium text-gray-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach ($products as $product)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        @if ($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}"
                                                class="w-12 h-12 object-cover rounded-xl">
                                        @else
                                            <div class="w-12 h-12 bg-gray-200 rounded-xl flex items-center justify-center text-2xl">
                                                📦
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-medium">{{ $product->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $product->slug }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-medium">Rp {{ number_format($product->price) }}</td>
                                <td class="px-6 py-4">{{ $product->stock }} pcs</td>
                                <td class="px-6 py-4">
                                    @if ($product->is_active)
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-medium">Aktif</span>
                                    @else
                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-medium">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <!-- Edit -->
                                    <a href="{{ route('seller.products.edit', $product->id) }}" 
                                       class="text-blue-600 hover:text-blue-700 font-medium mr-5">
                                        Edit
                                    </a>
                                    
                                    <!-- Hapus -->
                                    <form action="{{ route('seller.products.destroy', $product->id) }}" 
                                          method="POST" class="inline" 
                                          onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-700 font-medium">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection