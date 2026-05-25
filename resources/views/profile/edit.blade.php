@extends('layouts.seller')

@section('title', 'Edit Profil Toko')

@section('content')
    <div class="max-w-4xl mx-auto">

        <div class="bg-white rounded-3xl shadow-sm p-8">

            {{-- TITLE --}}
            <div class="mb-8">
                <h1 class="text-3xl font-black text-gray-800">
                    Edit Profil Toko
                </h1>

                <p class="text-gray-500 mt-2">
                    Kelola informasi profil toko UMKM Anda
                </p>
            </div>

            {{-- SUCCESS --}}
            @if (session('success'))
                <div class="mb-6 bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-2xl">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ERROR --}}
            @if ($errors->any())
                <div class="mb-6 bg-red-100 border border-red-300 text-red-700 px-5 py-4 rounded-2xl">
                    <ul class="list-disc pl-5 text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- FORM --}}
            <form action="{{ route('seller.profil.update') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    {{-- FOTO --}}
                    <div class="md:col-span-2 flex flex-col items-center mb-4">

                        @if (isset($umkm) && $umkm->foto)
                            <img src="{{ asset('storage/' . $umkm->foto) }}"
                                class="w-32 h-32 rounded-full object-cover border-4 border-green-100 shadow">
                        @else
                            <div
                                class="w-32 h-32 rounded-full bg-green-100 flex items-center justify-center text-5xl text-[#00A651]">
                                <i class="fas fa-store"></i>
                            </div>
                        @endif

                        <label class="mt-5 text-sm font-semibold text-gray-700">
                            Upload Logo / Foto Toko
                        </label>

                        <input type="file" name="foto" accept="image/*"
                            class="mt-3 block w-full text-sm text-gray-500
                        file:mr-4 file:py-3 file:px-6
                        file:rounded-2xl file:border-0
                        file:bg-[#00A651] file:text-white
                        hover:file:bg-green-700">

                    </div>

                    {{-- NAMA TOKO --}}
                    <div class="md:col-span-2">

                        <label class="block text-sm font-semibold mb-2">
                            Nama Toko
                        </label>

                        <input type="text" name="nama_umkm" value="{{ old('nama_umkm', $umkm->nama_umkm ?? '') }}"
                            class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-[#00A651]"
                            placeholder="Masukkan nama toko">

                    </div>

                    {{-- KATEGORI --}}
                    <div>

                        <label class="block text-sm font-semibold mb-2">
                            Kategori
                        </label>

                        <input type="text" name="kategori" value="{{ old('kategori', $umkm->kategori ?? '') }}"
                            class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-[#00A651]"
                            placeholder="Contoh: Kuliner">

                    </div>

                    {{-- NO HP --}}
                    <div>

                        <label class="block text-sm font-semibold mb-2">
                            Nomor HP
                        </label>

                        <input type="text" name="no_hp" value="{{ old('no_hp', $umkm->no_hp ?? '') }}"
                            class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-[#00A651]"
                            placeholder="08xxxxxxxxxx">

                    </div>

                    {{-- KECAMATAN --}}
                    {{-- NAMA PEMILIK --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold mb-2">Nama Pemilik</label>
                        <input type="text" name="nama_pemilik"
                            value="{{ old('nama_pemilik', $umkm->nama_pemilik ?? '') }}"
                            class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-[#00A651]"
                            placeholder="Nama lengkap pemilik">
                    </div>
                    <div class="md:col-span-2">

                        <label class="block text-sm font-semibold mb-2">
                            Kecamatan
                        </label>

                        <input type="text" name="kecamatan" value="{{ old('kecamatan', $umkm->kecamatan ?? '') }}"
                            class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-[#00A651]"
                            placeholder="Masukkan kecamatan">

                    </div>

                    {{-- ALAMAT --}}
                    <div class="md:col-span-2">

                        <label class="block text-sm font-semibold mb-2">
                            Alamat Lengkap
                        </label>

                        <textarea name="alamat" rows="4"
                            class="w-full px-5 py-4 border border-gray-300 rounded-3xl focus:outline-none focus:border-[#00A651]"
                            placeholder="Masukkan alamat lengkap">{{ old('alamat', $umkm->alamat ?? '') }}</textarea>

                    </div>

                    {{-- DESKRIPSI --}}
                    <div class="md:col-span-2">

                        <label class="block text-sm font-semibold mb-2">
                            Deskripsi Toko
                        </label>

                        <textarea name="deskripsi" rows="5"
                            class="w-full px-5 py-4 border border-gray-300 rounded-3xl focus:outline-none focus:border-[#00A651]"
                            placeholder="Ceritakan tentang toko Anda">{{ old('deskripsi', $umkm->deskripsi ?? '') }}</textarea>

                    </div>

                </div>

                {{-- BUTTON --}}
                <div class="mt-10 flex gap-4">

                    <button type="submit"
                        class="flex-1 bg-[#00A651] hover:bg-green-700 text-white py-4 rounded-2xl font-bold transition">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('seller.dashboard') }}"
                        class="flex-1 border border-gray-300 py-4 rounded-2xl text-center hover:bg-gray-50 font-semibold">
                        Batal
                    </a>

                </div>

            </form>

        </div>

    </div>
@endsection
