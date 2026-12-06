<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Barre de recherche des listes de l'espace gestion (php artisan test).
 */
class AdminSearchTest extends TestCase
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

    public function test_manager_searches_dishes(): void
    {
        $this->actingAs($this->user('manager@dokkena.test'))
            ->get(route('admin.dish.index', ['q' => 'couscous']))
            ->assertOk()
            ->assertSee("Couscous à l'agneau")
            ->assertSee('Couscous au poisson')
            ->assertDontSee('Lablabi');
    }

    public function test_support_searches_messages(): void
    {
        $this->actingAs($this->user('support@dokkena.test'))
            ->get(route('admin.message.index', ['q' => 'mariage']))
            ->assertOk()
            ->assertSee('Commande pour un mariage')
            ->assertDontSee('Allergie au gluten');
    }

    public function test_order_number_search_is_exact(): void
    {
        $this->actingAs($this->user('manager@dokkena.test'))
            ->get(route('admin.order.index', ['q' => '1']))
            ->assertOk()
            ->assertSee('1 résultat(s)', false);
    }
}
