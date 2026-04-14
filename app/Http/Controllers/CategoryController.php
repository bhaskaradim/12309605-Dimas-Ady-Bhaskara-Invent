<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index ()
    {
        $categories = Category::withCount('items')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'division_pj' => 'required|string|max:255|not_in:Select Division PJ',
        ], [
            'name.unique' => 'Kategori dengan nama ini sudah ada.',
        ]);

        Category::create([
            'name' => $request->name,
            'division_pj' => $request->division_pj,
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Category added succesfully!');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

     public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'division_pj' => 'required|string|max:255|not_in:Select Division PJ',
        ], [
            'name.unique' => 'Kategori dengan nama ini sudah ada.',
        ]);

        $category->update([
            'name' => $request->name,
            'division_pj' => $request->division_pj,
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully!');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully!');
    }
}
