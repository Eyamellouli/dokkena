<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Dish;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'categoryCount' => Category::count(),
            'dishCount' => Dish::count(),
            'outOfStockCount' => Dish::where('stock', 0)->count(),
            'latestDishes' => Dish::with('category')->latest('id')->take(5)->get(),
        ]);
    }
}
