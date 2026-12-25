<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_company_and_its_admin(): void
    {
        $response = $this->post(route('register.store'), [
            'company_name' => 'Northwind Supply',
            'name' => 'Avery Admin',
            'email' => 'avery@example.com',
            'password' => 'Correct-Horse-Battery-9',
            'password_confirmation' => 'Correct-Horse-Battery-9',
            'role' => 'staff',
            'company_id' => 999,
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseCount('companies', 1);
        $this->assertDatabaseHas('companies', ['name' => 'Northwind Supply']);

        $user = User::query()->where('email', 'avery@example.com')->firstOrFail();
        $this->assertSame(UserRole::Admin, $user->role);
        $this->assertSame('Northwind Supply', $user->company->name);
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_requires_valid_company_and_account_details(): void
    {
        $this->from(route('register'))->post(route('register.store'), [
            'company_name' => '',
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'short',
            'password_confirmation' => 'different',
        ])->assertRedirect(route('register'))
            ->assertSessionHasErrors(['company_name', 'name', 'email', 'password']);

        $this->assertDatabaseCount('companies', 0);
        $this->assertDatabaseCount('users', 0);
    }
}
