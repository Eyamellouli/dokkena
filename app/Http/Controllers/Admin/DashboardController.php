<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Dish;
use App\Models\Order;
use App\Models\Review;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'categoryCount' => Category::count(),
            'dishCount' => Dish::count(),
            'outOfStockCount' => Dish::where('stock', 0)->count(),
            'newOrderCount' => Order::where('status', 'received')->count(),
            'reviewCount' => Review::count(),
            'messageCount' => ContactMessage::count(),
            'latestDishes' => Dish::with('category')->latest('id')->take(5)->get(),
        ]);
    }
}
