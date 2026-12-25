<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Product;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class StockServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_stock_in_and_adjustments_update_stock_and_record_history(): void
    {
        $user = User::factory()->create(['role' => UserRole::Manager]);
        $product = Product::factory()->for($user->company)->create(['stock_quantity' => 6]);
        $this->actingAs($user);
        $service = app(StockService::class);

        $service->stockIn($product, 5, $user, 'Supplier delivery');
        $service->adjust($product, -2, $user, 'Damaged units');

        $this->assertSame(9, (int) $product->fresh()->stock_quantity);
        $this->assertDatabaseCount('stock_movements', 2);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'adjustment',
            'quantity_change' => -2,
            'stock_after' => 9,
        ]);
    }

    public function test_stock_adjustment_cannot_make_stock_negative(): void
    {
        $user = User::factory()->create(['role' => UserRole::Manager]);
        $product = Product::factory()->for($user->company)->create(['stock_quantity' => 2]);
        $this->actingAs($user);

        try {
            app(StockService::class)->adjust($product, -3, $user);
            $this->fail('An adjustment below zero should be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('quantity_change', $exception->errors());
        }

        $this->assertSame(2, (int) $product->fresh()->stock_quantity);
        $this->assertDatabaseCount('stock_movements', 0);
    }

    public function test_product_starting_stock_is_recorded_as_a_movement(): void
    {
        $user = User::factory()->create(['role' => UserRole::Manager]);

        $this->actingAs($user)->post(route('products.store'), [
            'name' => 'Notebook', 'sku' => 'NOTE-1', 'price_minor' => 475,
            'stock_quantity' => 10, 'low_stock_level' => 2,
        ])->assertRedirect(route('products.index'));

        $product = Product::query()->firstOrFail();
        $this->assertSame(10, (int) $product->stock_quantity);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'stock_in',
            'quantity_change' => 10,
            'stock_after' => 10,
        ]);
    }
}
