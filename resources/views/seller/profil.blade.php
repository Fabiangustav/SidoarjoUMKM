@extends('layouts.app')
@section('content')
<div class="min-h-screen bg-gray-100">
<nav class="bg-[#00A651] text-white sticky top-0 z-50 shadow-lg">
<div class="max-w-7xl mx-auto px-6">
<div class="flex items-center justify-between h-20">
<a href="/" class="flex items-center gap-3">
<div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center shadow">
<span class="text-[#00A651] text-xl font-black">SU</span>
</div>
<h1 class="text-2xl font-black">Sidoarjo.UMKM</h1>
</a>
<div class="flex items-center gap-3">
<a href="{{ route('seller.dashboard') }}" class="px-5 py-2.5 rounded-xl bg-white text-[#00A651] text-sm font-bold">Dashboard</a>
<form action="{{ route('logout') }}" method="POST">@csrf<button class="px-5 py-2.5 rounded-xl bg-red-500 text-white text-sm font-bold">Logout</button></form>
</div>
</div>
</div>
</nav>
<section class="py-16">
<div class="max-w-3xl mx-auto px-6">
@if(session('success'))<div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-2xl">{{ session('success') }}</div>@endif
@if($errors->any())<div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-2xl">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
<form action="{{ route('seller.profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
@csrf
<div><label class="block text-sm font-bold text-gray-700 mb-2">Nama UMKM</label>
<input type="text" name="nama_umkm" value="{{ old('nama_umkm', $umkm->nama_umkm) }}" class="w-full px-5 py-3 border border-gray-200 rounded-2xl text-sm" required></div>
<div><label class="block text-sm font-bold text-gray-700 mb-2">Kategori</label>
<select name="kategori" class="w-full px-5 py-3 border border-gray-200 rounded-2xl text-sm" required>
<option value="">-- Pilih --</option>
<option value="makanan" @if(old('kategori',$umkm->kategori)=='makanan') selected @endif>Makanan</option>
<option value="minuman" @if(old('kategori',$umkm->kategori)=='minuman') selected @endif>Minuman</option>
<option value="fashion" @if(old('kategori',$umkm->kategori)=='fashion') selected @endif>Fashion</option>
<option value="kerajinan" @if(old('kategori',$umkm->kategori)=='kerajinan') selected @endif>Kerajinan</option>
<option value="kecantikan" @if(old('kategori',$umkm->kategori)=='kecantikan') selected @endif>Kecantikan</option>
<option value="jasa" @if(old('kategori',$umkm->kategori)=='jasa') selected @endif>Jasa</option>
<option value="lainnya" @if(old('kategori',$umkm->kategori)=='lainnya') selected @endif>Lainnya</option>
</select></div>
<div><label class="block text-sm font-bold text-gray-700 mb-2">Kecamatan</label>
<input type="text" name="kecamatan" value="{{ old('kecamatan',$umkm->kecamatan) }}" class="w-full px-5 py-3 border border-gray-200 rounded-2xl text-sm" required></div>
<div><label class="block text-sm font-bold text-gray-700 mb-2">Nama Pemilik</label>
<input type="text" name="nama_pemilik" value="{{ old('nama_pemilik',$umkm->nama_pemilik) }}" class="w-full px-5 py-3 border border-gray-200 rounded-2xl text-sm" required></div>
<div><label class="block text-sm font-bold text-gray-700 mb-2">No. HP</label>
<input type="tel" name="no_hp" value="{{ old('no_hp',$umkm->no_hp) }}" class="w-full px-5 py-3 border border-gray-200 rounded-2xl text-sm" required></div>
<div><label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi</label>
<textarea name="deskripsi" rows="4" class="w-full px-5 py-3 border border-gray-200 rounded-2xl text-sm">{{ old('deskripsi',$umkm->deskripsi) }}</textarea></div>
<div><label class="block text-sm font-bold text-gray-700 mb-2">Foto UMKM</label>
<input type="file" name="foto" accept="image/*" class="w-full px-5 py-3 border border-gray-200 rounded-2xl text-sm"></div>
<div class="flex gap-4">
<button type="submit" class="flex-1 bg-[#00A651] hover:bg-green-700 text-white font-black py-4 rounded-2xl text-lg shadow-lg">Simpan Perubahan</button>
<a href="{{ route('seller.dashboard') }}" class="px-8 py-4 border-2 border-gray-200 text-gray-600 font-bold rounded-2xl text-center">Batal</a>
</div>
</form>
</div>
</div>
</section>
</div>
@endsection