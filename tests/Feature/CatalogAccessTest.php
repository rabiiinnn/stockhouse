<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_manage_customers_but_not_products(): void
    {
        $staff = User::factory()->create(['role' => UserRole::Staff]);

        $this->actingAs($staff)->get(route('customers.index'))->assertOk();
        $this->actingAs($staff)->get(route('products.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('categories.index'))->assertForbidden();
    }

    public function test_manager_can_manage_products_and_categories_but_not_customers(): void
    {
        $manager = User::factory()->create(['role' => UserRole::Manager]);

        $this->actingAs($manager)->get(route('products.index'))->assertOk();
        $this->actingAs($manager)->get(route('categories.index'))->assertOk();
        $this->actingAs($manager)->get(route('customers.index'))->assertForbidden();
    }

    public function test_admin_can_access_every_catalog(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)->get(route('products.index'))->assertOk();
        $this->actingAs($admin)->get(route('categories.index'))->assertOk();
        $this->actingAs($admin)->get(route('customers.index'))->assertOk();
    }

    public function test_customers_with_sales_cannot_be_deleted_from_the_web_or_api(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $customer = Customer::factory()->for($admin->company)->create();
        Sale::factory()->create([
            'company_id' => $admin->company_id,
            'customer_id' => $customer->id,
            'user_id' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->get(route('customers.index'))
            ->assertOk()
            ->assertSeeText('Linked to sales');

        $this->actingAs($admin)
            ->delete(route('customers.destroy', $customer))
            ->assertForbidden();

        $this->actingAs($admin, 'sanctum')
            ->deleteJson('/api/v1/customers/'.$customer->id)
            ->assertForbidden();

        $this->assertDatabaseHas('customers', ['id' => $customer->id]);
        $this->assertDatabaseHas('sales', ['customer_id' => $customer->id]);
    }
}
