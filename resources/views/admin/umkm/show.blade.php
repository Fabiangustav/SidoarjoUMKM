@extends('admin.layouts.app')
@section('title', 'Detail UMKM')
@section('page-title', 'Detail UMKM')

@section('content')
    <div class="max-w-3xl">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="bg-[#00A651] p-6 text-white">
                <div class="flex items-center gap-4">
                    @if ($umkm->foto)
                        <img src="{{ asset('storage/' . $umkm->foto) }}"
                            class="w-16 h-16 rounded-2xl object-cover border-2 border-white">
                    @else
                        <div class="w-16 h-16 rounded-2xl bg-white/20 flex items-center justify-center font-black text-2xl">
                            {{ strtoupper(substr($umkm->nama_umkm, 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <h2 class="text-2xl font-black">{{ $umkm->nama_umkm }}</h2>
                        <p class="text-green-100 text-sm capitalize">{{ $umkm->kategori }} — {{ $umkm->kecamatan }}</p>
                    </div>
                </div>
            </div>

            <div class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wider">Nama Pemilik</p>
                        <p class="font-semibold text-gray-800 mt-1">{{ $umkm->nama_pemilik }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wider">No. HP</p>
                        <p class="font-semibold text-gray-800 mt-1">{{ $umkm->no_hp }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wider">Email Akun</p>
                        <p class="font-semibold text-gray-800 mt-1">{{ $umkm->user->email ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wider">Status</p>
                        <p class="font-semibold mt-1">
                            @if ($umkm->is_verified)
                                <span class="text-green-600">Terverifikasi</span>
                            @else
                                <span class="text-yellow-600">Menunggu Verifikasi</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wider">Tanggal Daftar</p>
                        <p class="font-semibold text-gray-800 mt-1">{{ $umkm->created_at->format('d M Y') }}</p>
                    </div>
                </div>

                @if ($umkm->deskripsi)
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wider">Deskripsi</p>
                        <p class="text-gray-600 mt-1 text-sm leading-relaxed">{{ $umkm->deskripsi }}</p>
                    </div>
                @endif
            </div>

            <div class="px-6 pb-6 flex gap-3">
                @if (!$umkm->is_verified)
                    <form action="{{ route('admin.umkm.verify', $umkm->id) }}" method="POST">
                        @csrf
                        <button
                            class="px-6 py-3 bg-[#00A651] hover:bg-green-700 text-white font-bold rounded-xl transition">
                            Verifikasi UMKM
                        </button>
                    </form>
                    <form action="{{ route('admin.umkm.reject', $umkm->id) }}" method="POST"
                        onsubmit="return confirm('Tolak dan hapus UMKM ini?')">
                        @csrf
                        <button class="px-6 py-3 bg-red-500 hover:bg-red-600 text-white font-bold rounded-xl transition">
                            Tolak
                        </button>
                    </form>
                @endif
                <a href="{{ route('admin.umkm.index') }}"
                    class="px-6 py-3 border border-gray-200 text-gray-600 font-bold rounded-xl hover:bg-gray-50 transition">
                    Kembali
                </a>
            </div>

        </div>
    </div>
@endsection
