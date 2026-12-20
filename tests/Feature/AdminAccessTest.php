<?php

namespace Tests\Feature;

use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    public function test_guest_cannot_use_admin_routes(): void
    {
        $this->postJson('/api/products', [])->assertUnauthorized();
        $this->deleteJson('/api/products/1')->assertUnauthorized();
        $this->getJson('/api/orders')->assertUnauthorized();
        $this->getJson('/api/users')->assertUnauthorized();
    }

    public function test_customer_token_cannot_use_admin_routes(): void
    {
        Sanctum::actingAs((new User)->forceFill(['role' => 'customer']));

        $this->postJson('/api/products', [])->assertForbidden();
        $this->deleteJson('/api/products/1')->assertForbidden();
        $this->getJson('/api/orders')->assertForbidden();
        $this->getJson('/api/users')->assertForbidden();
    }

    public function test_admin_passes_the_admin_middleware(): void
    {
        Sanctum::actingAs((new User)->forceFill(['role' => 'admin']));

        // Validation runs after the middleware, so 422 proves the request got through
        $this->postJson('/api/products', [])->assertStatus(422);
    }

    public function test_catalog_reads_do_not_require_login(): void
    {
        $routes = collect(app('router')->getRoutes())->filter(
            fn ($route) => in_array('GET', $route->methods()) && in_array($route->uri(), [
                'api/products', 'api/products/{id}', 'api/categories', 'api/brands', 'api/sizes', 'api/product-variants',
            ])
        );

        $this->assertCount(6, $routes);
        foreach ($routes as $route) {
            $this->assertNotContains('auth:sanctum', $route->gatherMiddleware(), $route->uri());
        }
    }
}
