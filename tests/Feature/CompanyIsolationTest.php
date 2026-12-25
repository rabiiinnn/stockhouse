<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Concerns\BelongsToCompany;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use LogicException;
use Tests\TestCase;

class CompanyIsolationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('tenant_test_records', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('label');
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('tenant_test_records');
        parent::tearDown();
    }

    public function test_scoped_models_only_return_the_authenticated_users_company_records(): void
    {
        $firstCompany = Company::factory()->create();
        $secondCompany = Company::factory()->create();
        $firstUser = User::factory()->for($firstCompany)->create();
        $secondUser = User::factory()->for($secondCompany)->create();

        $this->actingAs($firstUser);
        TenantTestRecord::query()->create(['label' => 'First company record']);

        $this->actingAs($secondUser);
        TenantTestRecord::query()->create(['label' => 'Second company record']);

        $this->assertSame(['Second company record'], TenantTestRecord::query()->pluck('label')->all());
        $this->assertSame((int) $secondCompany->id, (int) TenantTestRecord::query()->firstOrFail()->company_id);
    }

    public function test_company_scope_returns_no_records_without_an_authenticated_user(): void
    {
        $company = Company::factory()->create();
        TenantTestRecord::withoutGlobalScope('company')->create([
            'company_id' => $company->id,
            'label' => 'Private record',
        ]);

        $this->assertCount(0, TenantTestRecord::query()->get());
    }

    public function test_authenticated_user_cannot_create_a_record_for_another_company(): void
    {
        $firstCompany = Company::factory()->create();
        $secondCompany = Company::factory()->create();
        $user = User::factory()->for($firstCompany)->create();

        $this->actingAs($user);

        $this->expectException(LogicException::class);
        TenantTestRecord::query()->create([
            'company_id' => $secondCompany->id,
            'label' => 'Attempted cross-company write',
        ]);
    }

    public function test_company_policy_rejects_another_tenant(): void
    {
        $ownCompany = Company::factory()->create();
        $otherCompany = Company::factory()->create();
        $user = User::factory()->for($ownCompany)->create();

        $this->assertTrue($user->can('view', $ownCompany));
        $this->assertFalse($user->can('view', $otherCompany));
    }
}

class TenantTestRecord extends Model
{
    use BelongsToCompany;

    public $timestamps = false;

    protected $table = 'tenant_test_records';

    protected $guarded = [];
}
