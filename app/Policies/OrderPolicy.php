<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /**
     * Voir une commande : le client qui l'a passée, ou l'équipe (permission order.manage).
     * L'admin passe déjà grâce à Gate::before (AppServiceProvider).
     */
    public function view(User $user, Order $order): bool
    {
        return $user->id === $order->user_id
            || $user->can('order.manage');
    }
}
