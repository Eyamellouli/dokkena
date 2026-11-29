<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateRolePermissionsRequest;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        // matrice des droits : rôles × permissions
        $roles = Role::with('permissions')->withCount('users')->orderBy('id')->get();
        $permissions = Permission::orderBy('name')->get();

        return view('admin.roles.index', compact('roles', 'permissions'));
    }

    public function edit(Role $role)
    {
        abort_if($role->name === 'admin', 403, 'Le rôle admin a tous les droits : il n\'est pas modifiable.');

        $permissions = Permission::orderBy('name')->get();

        return view('admin.roles.edit', compact('role', 'permissions'));
    }

    public function update(UpdateRolePermissionsRequest $request, Role $role)
    {
        abort_if($role->name === 'admin', 403, 'Le rôle admin a tous les droits : il n\'est pas modifiable.');

        // cases cochées ajoutées, cases décochées retirées
        $role->syncPermissions($request->validated('permissions', []));

        return to_route('admin.role.index')
            ->with('success', 'Droits du rôle « ' . $role->name . ' » enregistrés.');
    }
}
