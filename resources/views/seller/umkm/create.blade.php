@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Tambah UMKM Baru</h4>
                    </div>
                    <div class="card-body">

                        <form action="{{ route('seller.umkm.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Nama UMKM</label>
                                    <input type="text" name="nama_umkm" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Kategori</label>
                                    <input type="text" name="kategori" class="form-control" required
                                        placeholder="contoh: Makanan, Kerajinan">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Kecamatan</label>
                                <input type="text" name="kecamatan" class="form-control" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Nama Pemilik</label>
                                    <input type="text" name="nama_pemilik" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">No. HP</label>
                                    <input type="text" name="no_hp" class="form-control" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control" rows="5" placeholder="Deskripsi singkat tentang UMKM Anda..."></textarea>
                            </div>

                            <div class="d-flex gap-3">
                                <button type="submit" class="btn btn-success btn-lg px-5">
                                    <i class="fas fa-save"></i> Simpan UMKM
                                </button>
                                <a href="{{ route('seller.dashboard') }}" class="btn btn-secondary btn-lg px-5">Batal</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
