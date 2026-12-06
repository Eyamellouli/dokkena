<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Suppression d'un compte par l'admin, avec ses 3 protections (php artisan test).
 */
class UserDeletionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed();
    }

    private function admin(): User
    {
        return User::where('email', 'admin@dokkena.test')->first();
    }

    public function test_admin_can_delete_a_customer_without_orders(): void
    {
        $ayman = User::factory()->create(['name' => 'Ayman'])->assignRole('customer');

        $this->actingAs($this->admin())
            ->delete(route('admin.user.destroy', $ayman))
            ->assertRedirect(route('admin.user.index'))
            ->assertSessionHas('success');

        $this->assertModelMissing($ayman);
    }

    public function test_a_customer_with_orders_is_kept(): void
    {
        $yasmine = User::where('email', 'client@dokkena.test')->first(); // 2 commandes de démonstration

        $this->actingAs($this->admin())
            ->delete(route('admin.user.destroy', $yasmine))
            ->assertSessionHas('error');

        $this->assertModelExists($yasmine);
    }

    public function test_admin_cannot_delete_own_account(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->delete(route('admin.user.destroy', $admin))
            ->assertSessionHas('error');

        $this->assertModelExists($admin);
    }

    public function test_manager_cannot_delete_accounts(): void
    {
        $ayman = User::factory()->create()->assignRole('customer');
        $manager = User::where('email', 'manager@dokkena.test')->first();

        $this->actingAs($manager)
            ->delete(route('admin.user.destroy', $ayman))
            ->assertForbidden();

        $this->assertModelExists($ayman);
    }
}
