<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_and_receive_a_token(): void
    {
        $user = User::factory()->create([
            'password' => 'password123',
        ]);

        $role = Role::firstOrCreate(['name' => 'pharmacist', 'guard_name' => 'web']);
        $user->assignRole($role);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $response
            ->assertOk()
            ->assertJsonStructure([
                'message',
                'token_type',
                'token',
                'user' => ['id', 'name', 'email', 'roles', 'permissions'],
            ]);
    }

    public function test_authenticated_user_can_fetch_profile_from_me_endpoint(): void
    {
        $user = User::factory()->create();

        $role = Role::firstOrCreate(['name' => 'pharmacist', 'guard_name' => 'web']);
        $user->assignRole($role);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/me');

        $response
            ->assertOk()
            ->assertJsonPath('data.email', $user->email)
            ->assertJsonPath('data.roles.0', 'pharmacist');
    }
}
