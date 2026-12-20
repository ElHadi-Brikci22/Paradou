<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\GarmentItem;
use App\Models\GarmentTarget;
use App\Models\Order;
use App\Models\Service;
use App\Models\ServicePrice;
use App\Models\User;
use App\Services\CatalogCacheService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class PerformanceAndCacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_catalog_cache_populates_and_invalidates_on_model_changes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $target = GarmentTarget::create(['name' => 'Homme', 'sort_order' => 1]);
        $service = Service::create(['name' => 'Pressing', 'code' => 'pressing', 'sort_order' => 1]);
        $item = GarmentItem::create([
            'name' => 'Veste Cache Test',
            'garment_target_id' => $target->id,
        ]);
        ServicePrice::create([
            'garment_item_id' => $item->id,
            'service_id' => $service->id,
            'price' => 400,
        ]);

        CatalogCacheService::clear();
        $this->assertFalse(Cache::has(CatalogCacheService::CHECKOUT_CACHE_KEY));

        $response = $this->actingAs($admin)->get('/');
        $response->assertOk();
        $response->assertSee('Veste Cache Test');
        $this->assertTrue(Cache::has(CatalogCacheService::CHECKOUT_CACHE_KEY));

        // Updating ServicePrice automatically invalidates checkout & bootstrap caches
        $this->actingAs($admin)->postJson(route('admin.prices.update'), [
            'garment_item_id' => $item->id,
            'service_id' => $service->id,
            'price' => 550,
        ])->assertOk();

        $this->assertFalse(Cache::has(CatalogCacheService::CHECKOUT_CACHE_KEY));
        $this->assertFalse(Cache::has(CatalogCacheService::POS_BOOTSTRAP_CACHE_KEY));

        $freshCatalog = CatalogCacheService::getCheckoutCatalog();
        $cachedItem = collect($freshCatalog['items'])->firstWhere('id', $item->id);
        $this->assertNotNull($cachedItem);
        $this->assertEquals(550.0, floatval($cachedItem->service_prices[0]->price));
    }

    public function test_option_image_endpoint_includes_browser_cache_headers(): void
    {
        $response = $this->get('/option-image/colors/rouge');

        $response->assertOk();
        $cacheControl = (string) $response->headers->get('Cache-Control');
        $this->assertStringContainsString('public', $cacheControl);
        $this->assertStringContainsString('max-age=86400', $cacheControl);
    }

    public function test_prices_page_uses_lazy_tab_rendering_structure(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $target = GarmentTarget::create(['name' => 'Femme', 'sort_order' => 1]);
        $srv1 = Service::create(['name' => 'Pressing', 'code' => 'pressing', 'sort_order' => 1]);
        $srv2 = Service::create(['name' => 'Repassage', 'code' => 'repassage', 'sort_order' => 2]);
        $item = GarmentItem::create(['name' => 'Robe', 'garment_target_id' => $target->id]);
        ServicePrice::create(['garment_item_id' => $item->id, 'service_id' => $srv1->id, 'price' => 350]);

        $response = $this->actingAs($admin)->get(route('admin.prices.index'));
        $response->assertOk();
        $response->assertSee("id=\"prices-tbody-{$srv1->id}\" data-rendered=\"1\"", false);
        $response->assertSee("id=\"prices-tbody-{$srv2->id}\" data-rendered=\"0\"", false);
        $response->assertSee('pricesCatalogItems', false);
        $response->assertSee('ensureServiceRowsRendered', false);
    }

    public function test_all_core_admin_and_pos_endpoints_respond_properly_by_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $cashier = User::factory()->create(['role' => 'cashier']);
        $client = Client::create(['code' => 'CLI-100', 'name' => 'Test Client', 'phone' => '0550000001']);
        Order::create([
            'ticket_number' => '000001',
            'client_id' => $client->id,
            'user_id' => $cashier->id,
            'order_date' => now(),
            'target_delivery_date' => now()->addDays(2),
            'total_amount' => 300,
            'paid_amount' => 300,
            'balance_amount' => 0,
            'status' => 'pending',
            'payment_status' => 'paid',
        ]);

        // Public & shared POS routes
        $this->get('/login')->assertOk();
        $this->get('/tag-printer')->assertOk();
        $this->get('/api/pos/ping')->assertOk();
        $this->get('/api/pos/bootstrap')->assertOk();

        // Cashier routes & admin restriction
        $this->actingAs($cashier)->get('/')->assertOk();
        $this->actingAs($cashier)->get('/orders')->assertOk();
        $this->actingAs($cashier)->getJson('/orders?live=1&search=000001')
            ->assertOk()
            ->assertJsonFragment(['ticket_number' => '000001']);
        $this->actingAs($cashier)->get('/api/clients/search?q=Test')
            ->assertOk()
            ->assertJsonFragment(['name' => 'Test Client']);
        $this->actingAs($cashier)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($cashier)->get('/admin/prices')->assertForbidden();

        // Admin routes
        foreach (['/admin/dashboard', '/admin/prices', '/admin/catalog', '/admin/clients', '/admin/users', '/admin/rubrics', '/admin/backups'] as $route) {
            $this->actingAs($admin)->get($route)->assertOk();
        }
    }
}
