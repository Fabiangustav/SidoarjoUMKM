<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Umkm;
use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;

class UmkmController extends Controller
{
    public function verifikasi()
    {
        $umkms = Umkm::with('user')
                    ->where('is_verified', false)
                    ->latest()
                    ->get();
        return view('admin.umkm.verifikasi', compact('umkms'));
    }

    public function verify($id)
    {
        $umkm = Umkm::findOrFail($id);
        $umkm->update(['is_verified' => true]);
        return redirect()->route('admin.umkm.verifikasi')
                         ->with('success', 'UMKM berhasil diverifikasi!');
    }

    public function reject($id)
    {
        $umkm = Umkm::findOrFail($id);
        $umkm->delete();
        return redirect()->route('admin.umkm.verifikasi')
                         ->with('success', 'UMKM berhasil ditolak dan dihapus.');
    }

    public function index()
    {
        $umkms = Umkm::with('user')->latest()->paginate(15);
        return view('admin.umkm.index', compact('umkms'));
    }

    public function show($id)
    {
        $umkm = Umkm::with('user')->findOrFail($id);
        return view('admin.umkm.show', compact('umkm'));
    }

    public function destroy($id)
    {
        Umkm::findOrFail($id)->delete();
        return back()->with('success', 'Data UMKM berhasil dihapus.');
    }

    public function semuaData()
    {
        $totalUser    = User::where('role', '!=', 'admin')->count();
        $totalUmkm    = Umkm::count();
        $totalVerified = Umkm::where('is_verified', true)->count();
        $totalPending  = Umkm::where('is_verified', false)->count();
        $totalProduk   = Product::count();
        $umkms         = Umkm::with('user')->latest()->get();
        $users         = User::where('role', '!=', 'admin')->latest()->get();

        return view('admin.semua-data', compact(
            'totalUser', 'totalUmkm', 'totalVerified',
            'totalPending', 'totalProduk', 'umkms', 'users'
        ));
    }
}