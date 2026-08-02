<?php

namespace Tests\Feature\Api;

use App\Models\District;
use App\Models\Pharmacy;
use App\Models\User;
use App\Models\ViolationType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class PharmacyApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_with_permission_can_list_pharmacies(): void
    {
        $user = User::factory()->create();
        $permission = Permission::firstOrCreate(['name' => 'view pharmacies', 'guard_name' => 'web']);
        $user->givePermissionTo($permission);

        $district = District::create(['name' => 'Central']);

        Pharmacy::create([
            'name' => 'Alpha Pharmacy',
            'address' => 'Main street',
            'district_id' => $district->id,
            'owner_name' => 'Owner One',
            'owner_phone' => '777777777',
            'license_status' => 'active',
        ]);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/pharmacies?status=active');

        $response
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Alpha Pharmacy')
            ->assertJsonPath('data.0.license.status', 'active')
            ->assertJsonPath('meta.status_counts.active', 1);
    }

    public function test_user_without_permission_cannot_list_pharmacies(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/pharmacies');

        $response->assertForbidden();
    }

    public function test_user_with_permission_can_create_pharmacy(): void
    {
        $user = User::factory()->create();
        $permission = Permission::firstOrCreate(['name' => 'add pharmacies', 'guard_name' => 'web']);
        $user->givePermissionTo($permission);

        $district = District::create(['name' => 'North']);

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/pharmacies', [
            'name' => 'Beta Pharmacy',
            'address' => 'North road',
            'district_id' => $district->id,
            'owner_name' => 'Owner Two',
            'owner_phone' => '711111111',
            'owner_qualification' => 'بكالوريوس',
            'practice_status' => 'exist',
            'license_status' => 'مرخص',
            'license_number' => 'LIC-123',
            'issue_date' => '2026-03-28',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.name', 'Beta Pharmacy')
            ->assertJsonPath('data.license.status', 'active')
            ->assertJsonPath('data.license.status_label', 'مرخص');

        $this->assertDatabaseHas('pharmacies', [
            'name' => 'Beta Pharmacy',
            'license_status' => 'active',
        ]);
    }

    public function test_authenticated_user_can_fetch_metadata_lists(): void
    {
        $user = User::factory()->create();

        District::create(['name' => 'South']);
        ViolationType::create(['name' => 'Storage issue']);

        $districtsResponse = $this->actingAs($user, 'sanctum')->getJson('/api/v1/meta/districts');
        $typesResponse = $this->actingAs($user, 'sanctum')->getJson('/api/v1/meta/violation-types');

        $districtsResponse
            ->assertOk()
            ->assertJsonPath('data.0.name', 'South');

        $typesResponse
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Storage issue');
    }

    public function test_user_with_permission_can_update_pharmacy(): void
    {
        $user = User::factory()->create();
        $permission = Permission::firstOrCreate(['name' => 'edit pharmacies', 'guard_name' => 'web']);
        $user->givePermissionTo($permission);

        $district = District::create(['name' => 'Updated District']);
        $pharmacy = Pharmacy::create([
            'name' => 'Old Pharmacy',
            'address' => 'Old address',
            'owner_name' => 'Old Owner',
            'owner_phone' => '700000000',
            'license_status' => 'pending',
        ]);

        $response = $this->actingAs($user, 'sanctum')->putJson("/api/v1/pharmacies/{$pharmacy->id}", [
            'name' => 'Updated Pharmacy',
            'address' => 'Updated address',
            'district_id' => $district->id,
            'owner_name' => 'Updated Owner',
            'owner_phone' => '799999999',
            'owner_qualification' => 'PharmD',
            'practice_status' => 'none',
            'license_status' => 'expired',
            'license_number' => 'UPD-123',
            'issue_date' => '2026-03-20',
            'expiry_date' => '2026-04-20',
            'notes' => 'Updated from API test',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('data.name', 'Updated Pharmacy')
            ->assertJsonPath('data.district.name', 'Updated District')
            ->assertJsonPath('data.license.status', 'expired')
            ->assertJsonPath('data.owner.name', 'Updated Owner');

        $this->assertDatabaseHas('pharmacies', [
            'id' => $pharmacy->id,
            'name' => 'Updated Pharmacy',
            'license_status' => 'expired',
            'district_id' => $district->id,
        ]);
    }
}
