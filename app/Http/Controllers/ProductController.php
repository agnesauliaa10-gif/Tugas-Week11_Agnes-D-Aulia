<?php

namespace App\Http\Controllers;

use App\Models\Product; // Panggil Model Product yang sudah kita buat
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // 1. INDEX: Tampilkan semua data produk
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    // 2. CREATE: Buka form tambah produk
    public function create()
    {
        return view('products.create');
    }

    // 3. STORE: Simpan data baru ke database (dengan Validasi)
    public function store(Request $request)
    {
        // Validasi sesuai soal: SKU harus unik, stok angka
        $request->validate([
            'sku' => 'required|unique:products',
            'name' => 'required',
            'stock' => 'required|integer'
        ]);

        // Simpan data
        Product::create($request->all());

        // Kembali ke halaman index
        return redirect()->route('products.index')
                         ->with('success', 'Product created successfully.');
    }

    // 4. EDIT: Buka form edit untuk produk tertentu
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // 5. UPDATE: Simpan perubahan data
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'sku' => 'required',
            'name' => 'required',
            'stock' => 'required|integer'
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')
                         ->with('success', 'Product updated successfully');
    }

    // 6. DESTROY: Hapus produk
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
                         ->with('success', 'Product deleted successfully');
    }
}
