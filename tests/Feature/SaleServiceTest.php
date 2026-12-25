<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use App\Services\SaleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SaleServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_sale_totals_use_server_prices_and_reduce_stock_in_one_transaction(): void
    {
        $user = User::factory()->create(['role' => UserRole::Staff]);
        $customer = Customer::factory()->for($user->company)->create();
        $notebook = Product::factory()->for($user->company)->create(['price_minor' => 125, 'stock_quantity' => 10]);
        $pen = Product::factory()->for($user->company)->create(['price_minor' => 250, 'stock_quantity' => 4]);
        $this->actingAs($user);

        $sale = app(SaleService::class)->create($user, $customer->id, [
            ['product_id' => $notebook->id, 'quantity' => 3],
            ['product_id' => $pen->id, 'quantity' => 2],
        ]);

        $this->assertSame(875, (int) $sale->subtotal_minor);
        $this->assertSame(875, (int) $sale->total_minor);
        $this->assertStringStartsWith('INV-'.now()->format('Ymd').'-', $sale->invoice_number);
        $this->assertSame(7, (int) $notebook->fresh()->stock_quantity);
        $this->assertSame(2, (int) $pen->fresh()->stock_quantity);
        $this->assertSame(125, (int) $sale->items->firstWhere('product_id', $notebook->id)->unit_price_minor);
        $this->assertDatabaseCount('stock_movements', 2);
    }

    public function test_sale_rejects_insufficient_stock_without_persisting_any_changes(): void
    {
        $user = User::factory()->create(['role' => UserRole::Staff]);
        $product = Product::factory()->for($user->company)->create(['stock_quantity' => 2, 'price_minor' => 100]);
        $this->actingAs($user);

        try {
            app(SaleService::class)->create($user, null, [['product_id' => $product->id, 'quantity' => 3]]);
            $this->fail('The sale should reject insufficient stock.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('items', $exception->errors());
        }

        $this->assertSame(2, (int) $product->fresh()->stock_quantity);
        $this->assertDatabaseCount('sales', 0);
        $this->assertDatabaseCount('sale_items', 0);
        $this->assertDatabaseCount('stock_movements', 0);
    }

    public function test_sale_api_request_rejects_another_companys_product_and_customer(): void
    {
        $user = User::factory()->create(['role' => UserRole::Staff]);
        $foreignUser = User::factory()->create(['role' => UserRole::Admin]);
        $foreignProduct = Product::factory()->for($foreignUser->company)->create();
        $foreignCustomer = Customer::factory()->for($foreignUser->company)->create();

        $this->actingAs($user)->post(route('sales.store'), [
            'customer_id' => $foreignCustomer->id,
            'items' => [['product_id' => $foreignProduct->id, 'quantity' => 1]],
        ])->assertSessionHasErrors(['customer_id', 'items.0.product_id']);

        $this->assertDatabaseCount('sales', 0);
    }

    public function test_invoice_numbers_are_unique_within_a_company(): void
    {
        $user = User::factory()->create(['role' => UserRole::Staff]);
        $product = Product::factory()->for($user->company)->create(['stock_quantity' => 10]);
        $this->actingAs($user);
        $service = app(SaleService::class);

        $firstSale = $service->create($user, null, [['product_id' => $product->id, 'quantity' => 1]]);
        $secondSale = $service->create($user, null, [['product_id' => $product->id, 'quantity' => 1]]);

        $this->assertNotSame($firstSale->invoice_number, $secondSale->invoice_number);
        $this->assertSame(2, Sale::query()->where('company_id', $user->company_id)->count());
    }
}
