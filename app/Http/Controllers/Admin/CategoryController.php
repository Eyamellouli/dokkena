<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        // withCount : le nombre de plats de chaque catégorie, sans requête N + 1
        $categories = Category::withCount('dishes')->latest('id')->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:100|unique:categories',
            'description' => 'nullable|max:500',
        ]);

        Category::create($data);

        return to_route('admin.category.index')
            ->with('success', 'Catégorie créée.');
    }

    public function show(Category $category)
    {
        $dishes = $category->dishes()->latest('id')->paginate(10);

        return view('admin.categories.show', compact('category', 'dishes'));
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => 'required|max:100|unique:categories,name,' . $category->id,
            'description' => 'nullable|max:500',
        ]);

        $category->update($data);

        return to_route('admin.category.index')
            ->with('success', 'Catégorie modifiée.');
    }

    public function destroy(Category $category)
    {
        // cascadeOnDelete() : les plats de la catégorie sont supprimés aussi
        $category->delete();

        return to_route('admin.category.index')
            ->with('success', 'Catégorie supprimée.');
    }
}
