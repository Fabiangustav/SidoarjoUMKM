@extends('layouts.admin')

@section('title', 'Melihat Semua Data UMKM')

@section('content')
    <div class="p-8">
        <h1 class="text-3xl font-bold mb-6">Melihat Semua Data UMKM</h1>

        <div class="bg-white rounded-3xl shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left">Nama UMKM</th>
                        <th class="px-6 py-4 text-left">Pemilik</th>
                        <th class="px-6 py-4 text-left">Kategori</th>
                        <th class="px-6 py-4 text-left">Kecamatan</th>
                        <th class="px-6 py-4 text-left">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($umkms as $umkm)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium">{{ $umkm->nama_umkm }}</td>
                            <td class="px-6 py-4">{{ $umkm->nama_pemilik }}</td>
                            <td class="px-6 py-4">{{ $umkm->kategori }}</td>
                            <td class="px-6 py-4">{{ $umkm->kecamatan }}</td>
                            <td class="px-6 py-4">
                                @if ($umkm->is_verified)
                                    <span
                                        class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">Terverifikasi</span>
                                @else
                                    <span
                                        class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">Pending</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="#" class="text-blue-600 hover:text-blue-800">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                                Belum ada data UMKM
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
