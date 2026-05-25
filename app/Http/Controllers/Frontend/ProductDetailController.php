<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductDetailController extends Controller
{
    public function show($id)
    {
        $product = Product::with('umkm')->findOrFail($id);
        return view('frontend.product-detail', compact('product'));
    }
}