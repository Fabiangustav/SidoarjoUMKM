<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'umkms';

    protected $fillable = [
        'user_id',
        'nama_umkm',
        'kategori',
        'kecamatan',
        'nama_pemilik',
        'no_hp',
        'deskripsi',
        'foto',
        'is_verified',     // penting untuk verifikasi
    ];

    /**
     * Relasi ke model User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}