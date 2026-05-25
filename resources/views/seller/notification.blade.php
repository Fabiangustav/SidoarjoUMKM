@extends('layouts.seller')

@section('title', 'Pengaturan Toko')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-3xl shadow-sm p-8">

            <div class="mb-8">
                <h1 class="text-3xl font-black text-gray-800">Pengaturan Toko</h1>
                <p class="text-gray-500 mt-2">Kelola notifikasi dan preferensi toko Anda</p>
            </div>

            @if (session('success'))
                <div class="mb-6 bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-2xl">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('seller.notification.update') }}" method="POST">
                @csrf

                <div class="mb-8">
                    <h2 class="text-lg font-bold text-gray-800 mb-4">Notifikasi Email</h2>

                    {{-- Pesanan --}}
                    <div class="flex items-center justify-between py-5 border-b border-gray-100">
                        <div>
                            <h3 class="font-semibold text-gray-800">Pesanan</h3>
                            <p class="text-sm text-gray-500 mt-1">Informasi terbaru dari status pesanan pembeli</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="notif_pesanan" class="sr-only peer"
                                {{ $setting->notif_pesanan ? 'checked' : '' }}>
                            <div
                                class="w-14 h-7 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-[#00A651]">
                            </div>
                        </label>
                    </div>

                    {{-- Produk --}}
                    <div class="flex items-center justify-between py-5 border-b border-gray-100">
                        <div>
                            <h3 class="font-semibold text-gray-800">Produk</h3>
                            <p class="text-sm text-gray-500 mt-1">Informasi tentang status terkini dari produk yang dijual
                            </p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="notif_produk" class="sr-only peer"
                                {{ $setting->notif_produk ? 'checked' : '' }}>
                            <div
                                class="w-14 h-7 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-[#00A651]">
                            </div>
                        </label>
                    </div>

                    {{-- Survei --}}
                    <div class="flex items-center justify-between py-5">
                        <div>
                            <h3 class="font-semibold text-gray-800">Survei Pembeli</h3>
                            <p class="text-sm text-gray-500 mt-1">Terima survei untuk memberi penilaian dan saran dari
                                pembeli</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="notif_survei" class="sr-only peer"
                                {{ $setting->notif_survei ? 'checked' : '' }}>
                            <div
                                class="w-14 h-7 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-[#00A651]">
                            </div>
                        </label>
                    </div>

                </div>

                <button type="submit"
                    class="bg-[#00A651] hover:bg-green-700 text-white px-8 py-3 rounded-2xl font-bold transition shadow-lg">
                    Simpan Pengaturan
                </button>

            </form>
        </div>
    </div>
@endsection
