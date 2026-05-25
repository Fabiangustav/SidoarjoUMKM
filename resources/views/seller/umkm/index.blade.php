@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Daftar UMKM Saya</h1>
            <a href="{{ route('seller.umkm.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah UMKM Baru
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($umkms->isEmpty())
            <div class="alert alert-info text-center py-5">
                <h5>Belum ada UMKM yang terdaftar</h5>
                <a href="{{ route('seller.umkm.create') }}" class="btn btn-primary mt-3">
                    Tambahkan UMKM Pertama Anda
                </a>
            </div>
        @else
            <div class="card shadow">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama UMKM</th>
                                    <th>Kategori</th>
                                    <th>Kecamatan</th>
                                    <th>Pemilik</th>
                                    <th>No HP</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($umkms as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong>{{ $item->nama_umkm }}</strong></td>
                                        <td>{{ $item->kategori }}</td>
                                        <td>{{ $item->kecamatan }}</td>
                                        <td>{{ $item->nama_pemilik }}</td>
                                        <td>{{ $item->no_hp }}</td>
                                        <td>
                                            @if ($item->is_verified)
                                                <span class="badge bg-success">Terverifikasi</span>
                                            @else
                                                <span class="badge bg-warning">Menunggu Verifikasi</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="#" class="btn btn-sm btn-info">Detail</a>
                                            <!-- Edit & Delete bisa ditambahkan nanti -->
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
