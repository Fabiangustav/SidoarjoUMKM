<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UmkmController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | FORM CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('admin.umkm.create');
    }

    /*
    |--------------------------------------------------------------------------
    | STORE UMKM
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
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

        $foto = null;

        // Upload foto
        if ($request->hasFile('foto')) {

            $foto = $request->file('foto')
                ->store('umkm', 'public');
        }

        // Simpan database
        Umkm::create([
            'user_id'      => Auth::id(),
            'nama_umkm'    => $request->nama_umkm,
            'kategori'     => $request->kategori,
            'kecamatan'    => $request->kecamatan,
            'nama_pemilik' => $request->nama_pemilik,
            'no_hp'        => $request->no_hp,
            'deskripsi'    => $request->deskripsi,
            'foto'         => $foto,
            'is_verified'  => false,
        ]);

        return redirect()
            ->route('seller.products.index')
            ->with('success', 'UMKM berhasil didaftarkan');
    }
}