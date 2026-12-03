<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('category.index', [
            'title' => 'Category',
            'category' => Category::latest()->get(),
            ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('category.create', [
        'title' => 'Tambah Category'
    ]);
    }

    /**
     * Category a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $request->validate([
    'name' => 'required|min:3|unique:categories,name',
    'description' => 'required|min:5',
    ], [
    'name.required' => 'Nama category wajib di input',
    'name.unique' => 'Nama category ini sudah ada , silahkan masukkan category lain!',
    'name.min' => 'Nama minimal 3 huruf!',
    'description.required' => 'Deskripsi wajib di input',
]   );
    $name = strtolower($request->name);
    
    $map = [
        'kuliner' => '🍜', 'makanan' => '🍜',
        'minuman' => '🥤', 'drink' => '🥤',
        'fashion' => '👗', 'pakaian' => '👗', 'baju' => '👗',
        'jasa' => '🛠️', 'service' => '🛠️',
        'kerajinan' => '🎨', 'kriya' => '🎨',
        'elektronik' => '💻', 'hp' => '📱', 'komputer' => '💻',
        'pertanian' => '🌾', 'tani' => '🌾',
        'ternak' => '🐄',
        'cantik' => '💄',
    ];

    $icon = ''; // default
    foreach($map as $key => $emoji){
        if(str_contains($name, $key)){
            $icon = $emoji;
            break;
        }
    }

    Category::create([
        'name' => $request->name,
        'slug' => \Illuminate\Support\Str::slug($request->name),
        'description' => $request->description,
        'icon' => $icon,
        'status' => 'aktif'
    ]);

    return redirect('/category')->with('success', 'Data berhasil ditambahkan!');
}
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = \App\Models\Category::findOrFail($id);
        return view('category.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view('category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
        'name' => 'required|min:3',
        'description' => 'required',
    ]);

    $category = Category::findOrFail($id);
    $category->update([
        'name' => $request->name,
        'description' => $request->description,
    ]);

    return redirect('/category')->with('success','Berhasil di update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = \App\Models\Category::findOrFail($id);
        $category->delete();
        return redirect('/category')->with('success', 'Data Berhasil Dihapus!');
    }
}
