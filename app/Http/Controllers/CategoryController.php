<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('books')->orderBy('name')->get();

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|max:100|unique:categories,name',
            'description' => 'nullable|max:255',
        ]);

        Category::create($request->only('name', 'description'));

        session()->flash('success', 'Kategori berhasil ditambahkan.');

        return redirect()->route('categories.index');
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name'        => 'required|max:100|unique:categories,name,' . $category->id,
            'description' => 'nullable|max:255',
        ]);

        $category->update($request->only('name', 'description'));

        session()->flash('success', 'Kategori berhasil diperbarui.');

        return redirect()->route('categories.index');
    }

    public function destroy(Category $category)
    {
        if ($category->books()->count() > 0) {
            return redirect()->back()->with('error', 'Kategori masih memiliki buku dan tidak dapat dihapus.');
        }

        $category->delete();

        session()->flash('success', 'Kategori berhasil dihapus.');

        return redirect()->route('categories.index');
    }
}
