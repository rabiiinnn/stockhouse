<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Route::middleware(['web', 'auth', 'role:manager'])->get('/__test/manager', fn () => 'allowed');
    }

    public function test_manager_can_access_manager_routes(): void
    {
        $user = User::factory()->create(['role' => UserRole::Manager]);

        $this->actingAs($user)->get('/__test/manager')->assertOk()->assertSeeText('allowed');
    }

    public function test_staff_cannot_access_manager_routes(): void
    {
        $user = User::factory()->create(['role' => UserRole::Staff]);

        $this->actingAs($user)->get('/__test/manager')->assertForbidden();
    }

    public function test_admin_can_access_all_role_routes(): void
    {
        $user = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($user)->get('/__test/manager')->assertOk();
    }
}
