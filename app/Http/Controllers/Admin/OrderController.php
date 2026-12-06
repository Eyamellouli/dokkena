<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        // filtre facultatif par statut : /admin/orders?status=received
        $status = $request->query('status');

        $orders = Order::with('user')
            ->withCount('items')
            ->when(array_key_exists($status, Order::STATUSES), fn ($query) => $query->where('status', $status))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'status'));
    }

    public function show(Order $order)
    {
        $order->load('user', 'items');

        return view('admin.orders.show', compact('order'));
    }

    public function update(UpdateOrderStatusRequest $request, Order $order)
    {
        $newStatus = $request->validated('status');

        DB::transaction(function () use ($order, $newStatus) {
            // annuler une commande remet les plats en stock (une seule fois)
            if ($newStatus === 'cancelled' && $order->status !== 'cancelled') {
                foreach ($order->items()->with('dish')->get() as $item) {
                    $item->dish?->increment('stock', $item->quantity);
                }
            }

            // status n'est pas dans #[Fillable] : on l'affecte directement
            $order->status = $newStatus;
            $order->save();
        });

        return to_route('admin.order.show', $order)
            ->with('success', 'Statut mis à jour : ' . $order->statusLabel() . '.');
    }
}
