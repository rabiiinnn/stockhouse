<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_and_customers_are_scoped_to_the_current_company(): void
    {
        $firstUser = User::factory()->create(['role' => UserRole::Admin]);
        $secondUser = User::factory()->create(['role' => UserRole::Admin]);
        $firstProduct = Product::factory()->for($firstUser->company)->create(['sku' => 'SHARED-1']);
        Product::factory()->for($secondUser->company)->create(['sku' => 'SHARED-1']);
        Customer::factory()->for($firstUser->company)->create(['name' => 'First customer']);
        Customer::factory()->for($secondUser->company)->create(['name' => 'Second customer']);

        $this->actingAs($firstUser);

        $this->get(route('products.index'))->assertOk()->assertSeeText($firstProduct->name)->assertDontSeeText('Second customer');
        $this->get(route('customers.index'))->assertOk()->assertSeeText('First customer')->assertDontSeeText('Second customer');
    }

    public function test_product_validation_rejects_a_category_from_another_company(): void
    {
        $user = User::factory()->create(['role' => UserRole::Manager]);
        $foreignUser = User::factory()->create(['role' => UserRole::Admin]);
        $foreignCategory = Category::factory()->for($foreignUser->company)->create();

        $this->actingAs($user)->post(route('products.store'), [
            'name' => 'Mug',
            'sku' => 'MUG-1',
            'category_id' => $foreignCategory->id,
            'price_minor' => 2500,
            'stock_quantity' => 3,
            'low_stock_level' => 1,
        ])->assertSessionHasErrors('category_id');

        $this->assertDatabaseCount('products', 0);
    }

    public function test_same_sku_can_be_used_by_two_companies(): void
    {
        $firstUser = User::factory()->create(['role' => UserRole::Admin]);
        $secondUser = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($firstUser)->post(route('products.store'), [
            'name' => 'First Mug', 'sku' => 'MUG-1', 'price_minor' => 2500,
            'stock_quantity' => 3, 'low_stock_level' => 1,
        ])->assertRedirect(route('products.index'));

        $this->actingAs($secondUser)->post(route('products.store'), [
            'name' => 'Second Mug', 'sku' => 'MUG-1', 'price_minor' => 2500,
            'stock_quantity' => 3, 'low_stock_level' => 1,
        ])->assertRedirect(route('products.index'));

        $this->assertDatabaseCount('products', 2);
    }
}
