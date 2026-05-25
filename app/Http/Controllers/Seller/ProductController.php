<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
{
    // Ambil UMKM milik user login
    $umkm = \App\Models\Umkm::where('user_id', Auth::id())->first();

    if (!$umkm) {
        $products = collect(); // kosong
    } else {
        $products = Product::where('umkm_id', $umkm->id)
                           ->latest()
                           ->paginate(10);
    }

    return view('seller.products.index', compact('products'));
}

    public function create()
    {
        return view('seller.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        // Ambil UMKM milik user yang sedang login
        $umkm = Umkm::where('user_id', Auth::id())->first();

        if (!$umkm) {
            return redirect()->back()
                ->with('error', 'Anda belum memiliki UMKM. Silakan daftarkan UMKM terlebih dahulu.');
        }

        $product = Product::create([
            'umkm_id'     => $umkm->id,
            'name'        => $request->name,
            'slug'        => Str::slug($request->name . '-' . time()),
            'price'       => $request->price,
            'stock'       => $request->stock,
            'description' => $request->description,
            'is_active'   => true,
        ]);

        // Upload gambar jika ada
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('storage/products'), $filename);
            $product->update(['image' => 'products/' . $filename]);
        }

        return redirect()->route('seller.dashboard')
                         ->with('success', '✅ Produk berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        return view('seller.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        // Logic update nanti
        return back()->with('success', 'Produk berhasil diupdate');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Produk berhasil dihapus');
    }
}