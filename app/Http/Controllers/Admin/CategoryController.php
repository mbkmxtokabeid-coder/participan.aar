<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:categories,name',
            'color' => 'required|string'
        ]);

        Category::create($request->only('name', 'color'));

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * [FIX] Method update untuk menyimpan perubahan dari halaman Edit.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:categories,name,'.$category->id,
            'color' => 'required|string'
        ]);

        $category->update($request->only('name', 'color'));

        return redirect()->route('categories.index')
                         ->with('success', 'Kategori berhasil diperbarui.');
    }


    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        
        // Opsional: Cek apakah kategori sedang dipakai peserta sebelum hapus
        // if($category->participants()->count() > 0) { return back()->with('error', 'Kategori sedang digunakan.'); }

        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }
}