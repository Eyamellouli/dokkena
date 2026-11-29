<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use Illuminate\Http\Request;

/**
 * Panier en session : un tableau [id du plat => quantité].
 * On n'y stocke jamais les prix : ils sont relus en base à chaque affichage.
 */
class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $dishes = Dish::with('category')->whereIn('id', array_keys($cart))->get();

        // une ligne par plat : quantité et sous-total calculés ici, pas dans la vue
        $lines = $dishes->map(fn (Dish $dish) => [
            'dish' => $dish,
            'quantity' => $cart[$dish->id],
            'subtotal' => $dish->price * $cart[$dish->id],
        ]);

        $total = $lines->sum('subtotal');

        return view('cart.index', compact('lines', 'total'));
    }

    public function add(Request $request, Dish $dish)
    {
        if ($dish->stock === 0) {
            return back()->with('error', $dish->name . ' est épuisé pour aujourd\'hui.');
        }

        $cart = $request->session()->get('cart', []);
        $cart[$dish->id] = ($cart[$dish->id] ?? 0) + 1;
        $request->session()->put('cart', $cart);

        return back()->with('success', $dish->name . ' ajouté au panier.');
    }

    public function remove(Request $request, Dish $dish)
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$dish->id]);
        $request->session()->put('cart', $cart);

        return to_route('cart.index')->with('success', $dish->name . ' retiré du panier.');
    }

    public function clear(Request $request)
    {
        $request->session()->forget('cart');

        return to_route('cart.index')->with('success', 'Panier vidé.');
    }
}
