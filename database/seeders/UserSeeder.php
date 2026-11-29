<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Comptes de démonstration, un par rôle.
     * À supprimer ou modifier avant toute mise en production.
     */
    public function run(): void
    {
        $accounts = [
            'admin' => ['Amel (admin)', 'admin@dokkena.test'],
            'manager' => ['Hédi (gérant)', 'manager@dokkena.test'],
            'support' => ['Sana (service client)', 'support@dokkena.test'],
            'customer' => ['Yasmine (cliente)', 'client@dokkena.test'],
        ];

        foreach ($accounts as $role => [$name, $email]) {
            User::create([
                'name' => $name,
                'email' => $email,
                'password' => 'Dokkena2026!', // haché par le cast 'hashed'
            ])->assignRole($role);
        }
    }
}
