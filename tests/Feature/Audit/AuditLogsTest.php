<?php

namespace Tests\Feature\Audit;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Modules\IdentityAccess\Domain\Entities\Permission;
use Modules\IdentityAccess\Domain\Entities\Role;
use Modules\Tenancy\Domain\Entities\Tenant;
use Tests\TestCase;

class AuditLogsTest extends TestCase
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

    private function grantPermission(User $user, string $slug): void
    {
        $role = Role::create([
            'name' => 'Role',
            'slug' => 'role',
            'is_system' => false,
        ]);

        $permission = Permission::firstOrCreate(
            ['slug' => $slug],
            ['name' => $slug, 'module' => 'Audit']
        );

        $role->permissions()->sync([$permission->id]);
        $user->roles()->sync([$role->id]);
    }

    public function test_api_requests_generate_audit_log_and_can_be_listed(): void
    {
        $this->grantPermission($this->user, 'audit.view');
        Sanctum::actingAs($this->user);

        $this->withHeader('X-Request-Id', 'req-123')
            ->getJson('/api/auth/me')
            ->assertStatus(200);

        $response = $this->getJson('/api/audit/logs');
        $response->assertStatus(200)
            ->assertJsonStructure([
                'data',
                'meta' => [
                    'current_page',
                    'per_page',
                    'total',
                    'last_page',
                ],
            ]);

        $logs = $response->json('data');
        $this->assertNotEmpty($logs);

        $this->assertDatabaseHas('audit_logs', [
            'tenant_id' => $this->tenant->id,
            'user_id' => $this->user->id,
            'path' => '/api/auth/me',
            'request_id' => 'req-123',
        ]);
    }

    public function test_user_without_audit_permission_cannot_list_logs(): void
    {
        Sanctum::actingAs($this->user);

        $response = $this->getJson('/api/audit/logs');

        $response->assertStatus(403)
            ->assertJson([
                'message' => 'Forbidden',
            ]);
    }
}
