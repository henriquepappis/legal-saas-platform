<?php

namespace Tests\Feature\Cases;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Modules\Cases\Domain\Entities\LegalCase;
use Modules\IdentityAccess\Domain\Entities\Permission;
use Modules\IdentityAccess\Domain\Entities\Role;
use Modules\Tenancy\Domain\Entities\Tenant;
use Tests\TestCase;

class CasesCrudTest extends TestCase
{
    use RefreshDatabase;

    private Tenant $tenant;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::create([
            'name' => 'Test Tenant',
            'slug' => 'test',
            'domain' => 'test.local',
            'is_active' => true,
        ]);

        $this->user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'tenant_id' => $this->tenant->id,
        ]);
    }

    private function grantPermissions(User $user, array $slugs): void
    {
        $role = Role::create([
            'name' => 'Role',
            'slug' => 'role',
            'is_system' => false,
        ]);

        foreach ($slugs as $slug) {
            Permission::firstOrCreate(
                ['slug' => $slug],
                ['name' => $slug, 'module' => 'Cases']
            );
        }

        $role->permissions()->sync(Permission::whereIn('slug', $slugs)->pluck('id'));
        $user->roles()->sync([$role->id]);
    }

    public function test_user_with_permissions_can_crud_cases_scoped_to_tenant(): void
    {
        $this->grantPermissions($this->user, [
            'cases.view',
            'cases.create',
            'cases.update',
            'cases.delete',
        ]);

        Sanctum::actingAs($this->user);

        $createResponse = $this->postJson('/api/cases', [
            'title' => 'Case A',
            'description' => 'Desc',
            'status' => 'open',
        ]);

        $createResponse->assertStatus(201);
        $caseId = $createResponse->json('data.id');
        $this->assertNotEmpty($caseId);

        $this->assertDatabaseHas('cases', [
            'id' => $caseId,
            'tenant_id' => $this->tenant->id,
            'title' => 'Case A',
        ]);

        $indexResponse = $this->getJson('/api/cases');
        $indexResponse->assertStatus(200);
        $this->assertCount(1, $indexResponse->json('data'));

        $showResponse = $this->getJson("/api/cases/{$caseId}");
        $showResponse->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $caseId,
                    'title' => 'Case A',
                ],
            ]);

        $updateResponse = $this->putJson("/api/cases/{$caseId}", [
            'title' => 'Case A (updated)',
            'status' => 'closed',
        ]);

        $updateResponse->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $caseId,
                    'title' => 'Case A (updated)',
                    'status' => 'closed',
                ],
            ]);

        $deleteResponse = $this->deleteJson("/api/cases/{$caseId}");
        $deleteResponse->assertStatus(204);

        $this->assertDatabaseMissing('cases', [
            'id' => $caseId,
        ]);
    }

    public function test_user_without_permission_cannot_view_cases(): void
    {
        Sanctum::actingAs($this->user);

        $response = $this->getJson('/api/cases');

        $response->assertStatus(403)
            ->assertJson([
                'message' => 'Forbidden',
            ]);
    }

    public function test_user_cannot_access_case_from_other_tenant(): void
    {
        $this->grantPermissions($this->user, [
            'cases.view',
        ]);

        $otherTenant = Tenant::create([
            'name' => 'Other Tenant',
            'slug' => 'other',
            'domain' => 'other.local',
            'is_active' => true,
        ]);

        $otherCase = LegalCase::create([
            'tenant_id' => $otherTenant->id,
            'title' => 'Other case',
            'status' => 'open',
        ]);

        Sanctum::actingAs($this->user);

        $response = $this->getJson("/api/cases/{$otherCase->id}");
        $response->assertStatus(404);
    }
}
