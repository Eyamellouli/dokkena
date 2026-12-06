<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateUserRoleRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');

        $users = User::with('roles')
            ->when($search, fn ($query) => $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();
        $roles = Role::orderBy('id')->get();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function update(UpdateUserRoleRequest $request, User $user)
    {
        // séparation des tâches : personne ne change son propre rôle
        abort_if($user->is($request->user()), 403, 'Vous ne pouvez pas modifier votre propre rôle.');

        // un seul rôle par compte : syncRoles remplace l'ancien
        $user->syncRoles([$request->validated('role')]);

        return back()->with('success', 'Rôle de ' . $user->name . ' mis à jour.');
    }

    public function destroy(Request $request, User $user)
    {
        // 1. personne ne supprime son propre compte
        if ($user->is($request->user())) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        // 2. on garde toujours au moins un administrateur
        if ($user->hasRole('admin')) {
            return back()->with('error', 'Un compte administrateur ne peut pas être supprimé.');
        }

        // 3. les commandes partiraient avec le compte (cascade) : on protège l'historique des ventes
        if ($user->orders()->exists()) {
            return back()->with('error', "Le compte de {$user->name} a des commandes : il ne peut pas être supprimé, pour garder l'historique des ventes.");
        }

        $name = $user->name;
        $user->delete(); // ses avis sont supprimés avec lui (cascadeOnDelete)

        return to_route('admin.user.index')->with('success', "Le compte de {$name} a été supprimé.");
    }
}
