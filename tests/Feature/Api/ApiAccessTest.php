<?php

namespace Tests\Feature\Api;

use App\Enums\UserRole;
use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_returns_a_token_that_can_be_revoked(): void
    {
        $user = User::factory()->create(['email' => 'api@example.test', 'password' => 'password', 'role' => UserRole::Admin]);

        $login = $this->postJson('/api/v1/auth/login', ['email' => $user->email, 'password' => 'password']);
        $login->assertOk()->assertJsonPath('user.role', 'admin');
        $token = $login->json('token');

        $this->withToken($token)->getJson('/api/v1/user')->assertOk()->assertJsonPath('id', $user->id);
        $this->withToken($token)->postJson('/api/v1/auth/logout')->assertOk();
        $this->assertDatabaseCount('personal_access_tokens', 0);
        auth()->forgetGuards();
        $this->flushHeaders()->withToken($token)->getJson('/api/v1/user')->assertUnauthorized();
    }

    public function test_catalog_api_is_paginated_and_scoped_to_the_authenticated_company(): void
    {
        $user = User::factory()->create(['role' => UserRole::Manager]);
        $ownProduct = Product::factory()->create(['company_id' => $user->company_id, 'name' => 'Visible product']);
        Product::factory()->create(['name' => 'Other company product']);

        $this->actingAs($user, 'sanctum')->getJson('/api/v1/products')
            ->assertOk()->assertJsonPath('data.0.name', 'Visible product')->assertJsonCount(1, 'data')->assertJsonStructure(['data', 'links', 'meta']);
        $this->actingAs($user, 'sanctum')->getJson('/api/v1/products/'.$ownProduct->id)->assertOk();
    }

    public function test_api_hides_foreign_company_records_and_requires_authentication(): void
    {
        $user = User::factory()->create(['role' => UserRole::Admin]);
        $foreignProduct = Product::factory()->create();
        $foreignCustomer = Customer::factory()->create();

        $this->getJson('/api/v1/products')->assertUnauthorized();
        $this->actingAs($user, 'sanctum')->getJson('/api/v1/products/'.$foreignProduct->id)->assertNotFound();
        $this->actingAs($user, 'sanctum')->getJson('/api/v1/customers/'.$foreignCustomer->id)->assertNotFound();
    }

    public function test_api_uses_shared_sales_validation_and_sale_service(): void
    {
        $user = User::factory()->create(['role' => UserRole::Staff]);
        $customer = Customer::factory()->create(['company_id' => $user->company_id]);
        $product = Product::factory()->create(['company_id' => $user->company_id, 'price_minor' => 325, 'stock_quantity' => 5]);

        $foreignProduct = Product::factory()->create(['stock_quantity' => 5]);
        $this->actingAs($user, 'sanctum')->postJson('/api/v1/sales', [
            'customer_id' => $customer->id,
            'items' => [['product_id' => $product->id, 'quantity' => 2]],
            'total_minor' => 1,
        ])->assertCreated()->assertJsonPath('data.subtotal_minor', 650)->assertJsonPath('data.total_minor', 650);

        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock_quantity' => 3]);

        $this->actingAs($user, 'sanctum')->postJson('/api/v1/sales', [
            'items' => [['product_id' => $foreignProduct->id, 'quantity' => 1]],
        ])->assertUnprocessable()->assertJsonValidationErrors('items.0.product_id');
    }

    public function test_staff_cannot_access_product_api_but_can_access_customers(): void
    {
        $staff = User::factory()->create(['role' => UserRole::Staff]);

        $this->actingAs($staff, 'sanctum')->getJson('/api/v1/products')->assertForbidden();
        $this->actingAs($staff, 'sanctum')->getJson('/api/v1/customers')->assertOk();
    }
}
