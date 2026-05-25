@extends('layouts.admin')

@section('title', 'Admin Dashboard - Dinas Koperasi')

@section('content')
    <div class="p-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
            <div class="flex items-center gap-4">
                <span class="text-gray-600">Selamat datang, Admin Dinas Koperasi</span>
            </div>
        </div>

        <!-- Stat Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-blue-600 text-white p-6 rounded-3xl">
                <h3 class="text-lg">Total UMKM</h3>
                <p class="text-4xl font-bold mt-2">{{ $totalUmkm ?? 0 }}</p>
            </div>
            <div class="bg-yellow-500 text-white p-6 rounded-3xl">
                <h3 class="text-lg">Menunggu Verifikasi</h3>
                <p class="text-4xl font-bold mt-2">{{ $pendingUmkm ?? 0 }}</p>
            </div>
            <div class="bg-green-600 text-white p-6 rounded-3xl">
                <h3 class="text-lg">UMKM Terverifikasi</h3>
                <p class="text-4xl font-bold mt-2">{{ $verifiedUmkm ?? 0 }}</p>
            </div>
            <div class="bg-red-500 text-white p-6 rounded-3xl">
                <h3 class="text-lg">Total User</h3>
                <p class="text-4xl font-bold mt-2">{{ $totalUser ?? 0 }}</p>
            </div>
        </div>

        <!-- Charts & Table -->
        <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-3xl shadow">
                <h3 class="font-semibold mb-4">Grafik UMKM per Bulan</h3>
                <div class="h-64 bg-gray-100 rounded-2xl flex items-center justify-center text-gray-400">
                    Area Chart (bisa ditambah Chart.js nanti)
                </div>
            </div>
            <div class="bg-white p-6 rounded-3xl shadow">
                <h3 class="font-semibold mb-4">Data Terbaru</h3>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-3">Nama UMKM</th>
                            <th class="text-left py-3">Pemilik</th>
                            <th class="text-left py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600">
                        <tr class="border-b">
                            <td class="py-3">Lontong Kupang Pak Andre</td>
                            <td>Andre Willyanto</td>
                            <td><span
                                    class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">Terverifikasi</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
