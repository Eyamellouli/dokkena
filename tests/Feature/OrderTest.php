<?php

namespace Tests\Feature;

use App\Models\Dish;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Commande : du panier jusqu'au suivi par le gérant (php artisan test).
 */
class OrderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed();
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->first();
    }

    public function test_guest_must_log_in_before_ordering(): void
    {
        $this->get('/checkout')->assertRedirect('/login');
    }

    public function test_client_can_place_an_order(): void
    {
        $lablabi = Dish::where('name', 'Lablabi')->first();
        $stock = $lablabi->stock;

        $response = $this->actingAs($this->user('client@dokkena.test'))
            ->withSession(['cart' => [$lablabi->id => 2]])
            ->post('/checkout', ['mode' => 'pickup', 'phone' => '22 123 456']);

        $order = Order::latest('id')->first();

        $response->assertRedirect(route('order.show', $order))->assertSessionMissing('cart');
        $this->assertEquals(14.00, (float) $order->total);         // 2 × 7 DT, calculé par Laravel
        $this->assertSame($stock - 2, $lablabi->fresh()->stock);   // le stock a diminué
    }

    public function test_delivery_requires_an_address(): void
    {
        $lablabi = Dish::where('name', 'Lablabi')->first();

        $this->actingAs($this->user('client@dokkena.test'))
            ->withSession(['cart' => [$lablabi->id => 1]])
            ->post('/checkout', ['mode' => 'delivery', 'phone' => '22 123 456'])
            ->assertSessionHasErrors('address');
    }

    public function test_dine_in_requires_a_table_number(): void
    {
        $lablabi = Dish::where('name', 'Lablabi')->first();

        $this->actingAs($this->user('client@dokkena.test'))
            ->withSession(['cart' => [$lablabi->id => 1]])
            ->post('/checkout', ['mode' => 'dine_in', 'phone' => '22 123 456'])
            ->assertSessionHasErrors('table_number');

        $this->actingAs($this->user('client@dokkena.test'))
            ->withSession(['cart' => [$lablabi->id => 1]])
            ->post('/checkout', ['mode' => 'dine_in', 'table_number' => 5, 'phone' => '22 123 456']);

        $this->assertSame(5, Order::latest('id')->first()->table_number);
    }

    public function test_order_is_refused_when_stock_is_too_low(): void
    {
        $couscous = Dish::where('name', "Couscous à l'agneau")->first();

        $this->actingAs($this->user('client@dokkena.test'))
            ->withSession(['cart' => [$couscous->id => $couscous->stock + 1]])
            ->post('/checkout', ['mode' => 'pickup', 'phone' => '22 123 456'])
            ->assertSessionHasErrors('cart');

        $this->assertSame(2, Order::count()); // seulement les 2 commandes de démonstration
    }

    public function test_client_cannot_see_another_customers_order(): void
    {
        $order = $this->user('client@dokkena.test')->orders()->first();
        $other = User::factory()->create()->assignRole('customer');

        $this->actingAs($other)->get(route('order.show', $order))->assertForbidden();
    }

    public function test_manager_cancels_an_order_and_restocks(): void
    {
        $lablabi = Dish::where('name', 'Lablabi')->first();
        $this->actingAs($this->user('client@dokkena.test'))
            ->withSession(['cart' => [$lablabi->id => 3]])
            ->post('/checkout', ['mode' => 'pickup', 'phone' => '22 123 456']);
        $order = Order::latest('id')->first();

        $this->actingAs($this->user('manager@dokkena.test'))
            ->put(route('admin.order.update', $order), ['status' => 'cancelled'])
            ->assertRedirect(route('admin.order.show', $order));

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(30, $lablabi->fresh()->stock); // stock de départ retrouvé
    }

    public function test_support_cannot_manage_orders(): void
    {
        $this->actingAs($this->user('support@dokkena.test'))
            ->get(route('admin.order.index'))
            ->assertForbidden();
    }
}
