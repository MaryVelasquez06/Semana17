<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->get();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string'
        ]);
        Category::create($data);
        return redirect()->route('categories.index')->with('success','Categoría creada');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string'
        ]);
        $category->update($data);
        return redirect()->route('categories.index')->with('success','Categoría actualizada');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return back()->with('success','Categoría eliminada');
    }
}
