<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    public function edit()
    {
        $user = Auth::user();

        // Ambil data UMKM milik user
        $umkm = $user->umkm;

        // Jika belum punya UMKM
        if (!$umkm) {
            return redirect()->route('umkm.create')
                ->with('error', 'Silakan daftar UMKM terlebih dahulu.');
        }

        return view('seller.profil', compact('umkm'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_umkm'    => 'required|string|max:255',
            'kategori'     => 'required|string|max:255',
            'kecamatan'    => 'required|string|max:255',
            'nama_pemilik' => 'required|string|max:255',
            'no_hp'        => 'required|string|max:20',
            'deskripsi'    => 'nullable|string',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = Auth::user();

        // Ambil UMKM user
        $umkm = $user->umkm;

        // Jika belum punya UMKM
        if (!$umkm) {
            return redirect()->route('umkm.create')
                ->with('error', 'Silakan daftar UMKM terlebih dahulu.');
        }

        // Update data UMKM
        $umkm->update([
            'nama_umkm'    => $request->nama_umkm,
            'kategori'     => $request->kategori,
            'kecamatan'    => $request->kecamatan,
            'nama_pemilik' => $request->nama_pemilik,
            'no_hp'        => $request->no_hp,
            'deskripsi'    => $request->deskripsi,
        ]);

        // Upload foto
        if ($request->hasFile('foto')) {

            $foto = $request->file('foto');

            $namaFoto = time() . '.' . $foto->getClientOriginalExtension();

            $foto->move(public_path('storage/umkm'), $namaFoto);

            $umkm->update([
                'foto' => 'umkm/' . $namaFoto
            ]);
        }

        return redirect()->route('profil.edit')
            ->with('success', '✅ Profil UMKM berhasil diperbarui!');
    }
}