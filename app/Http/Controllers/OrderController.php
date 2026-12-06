<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Routing\Attributes\Controllers\Middleware;

/**
 * « Mes commandes » : chaque client ne voit que les siennes.
 */
#[Middleware('auth')]
class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()->orders()->withCount('items')->latest('id')->paginate(10);

        return view('orders.index', compact('orders'));
    }

    // OrderPolicy::view() est vérifiée avant d'entrer dans la méthode (sinon 403)
    #[Authorize('view', 'order')]
    public function show(Order $order)
    {
        $order->load('items.dish');

        return view('orders.show', compact('order'));
    }
}
