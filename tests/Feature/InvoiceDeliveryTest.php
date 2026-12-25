<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Mail\InvoiceEmail;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use App\Services\SaleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class InvoiceDeliveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_sale_invoice_can_be_downloaded_as_a_pdf(): void
    {
        [$user, $sale] = $this->makeSale();

        $response = $this->actingAs($user)->get(route('sales.invoice.download', $sale));

        $response->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_invoice_email_is_queued_for_the_customer(): void
    {
        Mail::fake();
        [$user, $sale] = $this->makeSale('buyer@example.com');

        $this->actingAs($user)->from(route('sales.show', $sale))
            ->post(route('sales.invoice.email', $sale))
            ->assertRedirect(route('sales.show', $sale))
            ->assertSessionHas('status');

        Mail::assertQueued(InvoiceEmail::class, function (InvoiceEmail $mail) use ($sale): bool {
            return $mail->hasTo('buyer@example.com') && $mail->invoice['invoice_number'] === $sale->invoice_number;
        });
    }

    public function test_invoice_email_requires_a_customer_email_address(): void
    {
        [$user, $sale] = $this->makeSale();

        $this->actingAs($user)->from(route('sales.show', $sale))
            ->post(route('sales.invoice.email', $sale))
            ->assertRedirect(route('sales.show', $sale))
            ->assertSessionHasErrors('customer');
    }

    /** @return array{User, Sale} */
    private function makeSale(?string $email = null): array
    {
        $user = User::factory()->create(['role' => UserRole::Staff]);
        $customer = Customer::factory()->for($user->company)->create(['email' => $email]);
        $product = Product::factory()->for($user->company)->create(['stock_quantity' => 3, 'price_minor' => 399]);
        $this->actingAs($user);
        $sale = app(SaleService::class)->create($user, $customer->id, [['product_id' => $product->id, 'quantity' => 1]]);

        return [$user, $sale];
    }
}
