<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

// Controller untuk CRUD Kategori
class CategoryController extends Controller
{
    // ================== LIST DATA ==================
    public function index()
    {
        // Tampilkan semua kategori terbaru
        return view('back.category.index', [
            'categories' => Category::latest()->get()
        ]);
    }

    // ================== SIMPAN DATA BARU ==================
    public function store(Request $request)
    {
        // Validasi input
        $data = $request->validate([
            'name' => 'required|min:3'
        ]);

        // Buat slug dari nama kategori
        $data['slug'] = Str::slug($data['name']);

        // Simpan kategori baru
        Category::create($data);

        return back()->with('success', 'Category has been created');
    }

    // ================== UPDATE DATA ==================
    public function update(Request $request, string $id)
    {
        // Validasi input
        $data = $request->validate([
            'name' => 'required|min:3'
        ]);

        // Update slug juga
        $data['slug'] = Str::slug($data['name']);

        // Update kategori di database
        Category::find($id)->update($data);

        return back()->with('success', 'Category has been updated');
    }

    // ================== HAPUS DATA ==================
    public function destroy(string $id)
    {
        // Hapus kategori berdasarkan id
        Category::find($id)->delete();

        return back()->with('success', 'Category has been deleted');
    }
}
