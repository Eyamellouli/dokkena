<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // on vide le cache des droits avant de les modifier
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ressource.action, en anglais
        foreach (['category.manage', 'dish.manage', 'order.manage', 'review.moderate', 'contact.view', 'role.manage'] as $name) {
            Permission::findOrCreate($name);
        }

        // les permissions viennent d'être créées : on recharge le cache avant de les attribuer
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        Role::findOrCreate('admin');    // tous les droits grâce à Gate::before
        Role::findOrCreate('customer'); // aucun droit d'administration

        Role::findOrCreate('manager')->syncPermissions([
            'category.manage', 'dish.manage', 'order.manage',
        ]);

        Role::findOrCreate('support')->syncPermissions([
            'review.moderate', 'contact.view',
        ]);
    }
}
