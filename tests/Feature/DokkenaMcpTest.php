<?php

namespace Tests\Feature;

use App\Mcp\Prompts\PlanMealPrompt;
use App\Mcp\Resources\MenuResource;
use App\Mcp\Servers\DokkenaServer;
use App\Mcp\Tools\GetDishTool;
use App\Mcp\Tools\SearchDishesTool;
use App\Models\Dish;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Bonus MCP : tests du serveur Dokkena (php artisan test).
 */
class DokkenaMcpTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public'); // les photos de démo ne touchent pas au vrai disque
        $this->seed();
    }

    public function test_search_excludes_spicy_dishes(): void
    {
        DokkenaServer::tool(SearchDishesTool::class, ['not_spicy' => true])
            ->assertOk()
            ->assertSee('Chorba frik')
            ->assertDontSee('Lablabi');
    }

    public function test_search_hides_out_of_stock_dishes(): void
    {
        DokkenaServer::tool(SearchDishesTool::class, ['category' => 'Plats mijotés'])
            ->assertOk()
            ->assertSee('Ojja merguez')
            ->assertDontSee('Kammounia');
    }

    public function test_search_validates_the_price(): void
    {
        DokkenaServer::tool(SearchDishesTool::class, ['max_price' => 'abc'])
            ->assertHasErrors(['Le prix maximum doit être un nombre.']);
    }

    public function test_get_dish_returns_details_and_reviews(): void
    {
        $couscous = Dish::where('name', "Couscous à l'agneau")->first();

        DokkenaServer::tool(GetDishTool::class, ['dish_id' => $couscous->id])
            ->assertOk()
            ->assertSee(["Couscous à l'agneau", 'Nabeul']);
    }

    public function test_get_dish_unknown_id_returns_an_error(): void
    {
        DokkenaServer::tool(GetDishTool::class, ['dish_id' => 999])
            ->assertHasErrors(['Aucun plat ne porte le numéro 999.']);
    }

    public function test_menu_resource_lists_the_whole_menu(): void
    {
        DokkenaServer::resource(MenuResource::class)
            ->assertOk()
            ->assertSee(['# Carte de Dokkena', 'Kammounia', 'épuisé']);
    }

    public function test_plan_meal_prompt_uses_the_arguments(): void
    {
        DokkenaServer::prompt(PlanMealPrompt::class, ['people' => 4, 'budget' => 60])
            ->assertOk()
            ->assertSee('4 personne(s), avec un budget de 60 DT');
    }
}
