<?php

namespace App\Http\Controllers;

use App\Models\Dish;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'latestDishes' => Dish::with('category')->latest('id')->take(3)->get(),
        ]);
    }

    public function about()
    {
        return view('pages.about');
    }
}
