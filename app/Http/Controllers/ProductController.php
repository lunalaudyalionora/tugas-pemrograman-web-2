<?php

namespace App\Http\Controllers;

use Illuminate\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('product.index', 
        [
            'title' => 'Product',
            'products' => Product::latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('product.create', [
        'title' => 'Create Product',
        'categories' => Category::all()
        ]);  
    }

    /**
     * Product a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'name' => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'sku' => 'required|string|unique:products,sku',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'description' => 'required|string',
        'status' => 'required|in:ready,habis',
    ], [
        'name.required' => 'Nama produk wajib di input',
        'category_id.required' => 'Category wajib dipilih!',
        'sku.required' => 'SKU wajib di input',
        'sku.unique' => 'SKU sudah dipakai, pakai SKU lain!',
        'price.required' => 'Harga wajib di input',
        'price.numeric' => 'Harga harus berupa angka!',
        'stock.required' => 'Stok wajib di input',
        'stock.integer' => 'Stok harus berupa angka!',
        'description.required' => 'Deskripsi wajib di input',
        'status.required' => 'Status wajib dipilih!',
    ]);

    Product::create($request->all());

    return redirect()->route('products.index')->with('success', 'Product berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        $title = 'Detail Produk';
        return view('product.show', compact('product', 'title'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        $title = 'Edit Produk';
        return view('product.edit', compact('product', 'categories', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);
        $request->validate([

        'name' => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'sku' => 'required|string|unique:products,sku,' . $product->id,
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'description' => 'required|string',
        'status' => 'required|in:ready,habis',
    ], [
        'name.required' => 'Nama produk wajib di input',
        'category_id.required' => 'Kategori wajib di pilih',
        'sku.required' => 'SKU wajib di input',
        'sku.unique' => 'SKU sudah digunakan',
        'price.required' => 'Harga wajib di input',
        'stock.required' => 'Stok wajib di input',
        'description.required' => 'Deskripsi wajib di input',
        'status.required' => 'Status wajib di pilih',
    ]);

    $product->update($request->all());
    return redirect()->route('products.index')->with('success', 'Produk berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

    return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus!'); 
    }
}
