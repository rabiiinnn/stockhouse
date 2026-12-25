<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_filters_sales_by_date_and_calculates_totals(): void
    {
        $manager = User::factory()->create(['role' => UserRole::Manager]);
        Sale::factory()->create([
            'company_id' => $manager->company_id, 'user_id' => $manager->id,
            'invoice_number' => 'IN-RANGE', 'total_minor' => 500, 'subtotal_minor' => 500,
            'sold_at' => '2026-12-10 12:00:00',
        ]);
        Sale::factory()->create([
            'company_id' => $manager->company_id, 'user_id' => $manager->id,
            'invoice_number' => 'OUT-OF-RANGE', 'total_minor' => 800, 'subtotal_minor' => 800,
            'sold_at' => '2026-12-11 12:00:00',
        ]);

        $this->actingAs($manager)->get(route('reports.sales', [
            'start_date' => '2026-12-10',
            'end_date' => '2026-12-10',
        ]))->assertOk()->assertSeeText('500')->assertDontSeeText('800');
    }

    public function test_staff_cannot_open_sales_reports(): void
    {
        $staff = User::factory()->create(['role' => UserRole::Staff]);

        $this->actingAs($staff)->get(route('reports.sales'))->assertForbidden();
    }
}
