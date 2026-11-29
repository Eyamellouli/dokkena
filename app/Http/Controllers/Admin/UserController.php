<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateUserRoleRequest;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->orderBy('name')->paginate(15);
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
}
