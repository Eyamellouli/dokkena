<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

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

    public function store(StoreCategoryRequest $request)
    {
        Category::create($request->validated());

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

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category->update($request->validated());

        return to_route('admin.category.index')
            ->with('success', 'Catégorie modifiée.');
    }

    public function destroy(Category $category)
    {
        // cascadeOnDelete() supprime les plats en base, mais pas leurs photos :
        // on supprime d'abord les fichiers pour ne laisser aucune image orpheline
        $images = $category->dishes()->whereNotNull('image')->pluck('image')->all();
        Storage::disk('public')->delete($images);

        $category->delete();

        return to_route('admin.category.index')
            ->with('success', 'Catégorie supprimée.');
    }
}
