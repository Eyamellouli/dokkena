<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    // Page publique d'une catégorie avec ses plats
    public function show(Category $category)
    {
        $dishes = $category->dishes()->orderBy('name')->paginate(12);
        $categories = Category::orderBy('id')->get();

        return view('categories.show', compact('category', 'dishes', 'categories'));
    }
}
