<?php

namespace Tests\Feature\Integrations;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Modules\Cases\Domain\Entities\LegalCase;
use Modules\IdentityAccess\Domain\Entities\Permission;
use Modules\IdentityAccess\Domain\Entities\Role;
use Modules\Integrations\Application\Jobs\SyncCaseUpdatesJob;
use Modules\Tenancy\Domain\Entities\Tenant;
use Tests\TestCase;

class CaseSyncTest extends TestCase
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
            ['name' => $slug, 'module' => 'Integrations']
        );

        $role->permissions()->sync([$permission->id]);
        $user->roles()->sync([$role->id]);
    }

    public function test_user_with_permission_can_dispatch_case_sync_job(): void
    {
        Queue::fake();

        $this->grantPermission($this->user, 'integrations.sync');
        Sanctum::actingAs($this->user);

        $case = LegalCase::create([
            'tenant_id' => $this->tenant->id,
            'title' => 'Case A',
            'status' => 'open',
        ]);

        $response = $this->postJson("/api/integrations/cases/{$case->id}/sync");

        $response->assertStatus(202)
            ->assertJson([
                'message' => 'Sync enfileirado com sucesso',
            ]);

        Queue::assertPushed(SyncCaseUpdatesJob::class, function (SyncCaseUpdatesJob $job) use ($case) {
            return $job->tenantId === $this->tenant->id && $job->caseId === $case->id;
        });
    }

    public function test_user_without_permission_cannot_dispatch_case_sync(): void
    {
        Queue::fake();

        Sanctum::actingAs($this->user);

        $case = LegalCase::create([
            'tenant_id' => $this->tenant->id,
            'title' => 'Case A',
            'status' => 'open',
        ]);

        $response = $this->postJson("/api/integrations/cases/{$case->id}/sync");

        $response->assertStatus(403)
            ->assertJson([
                'message' => 'Forbidden',
            ]);

        Queue::assertNothingPushed();
    }

    public function test_sync_job_updates_external_synced_at_for_case_in_same_tenant(): void
    {
        $case = LegalCase::create([
            'tenant_id' => $this->tenant->id,
            'title' => 'Case A',
            'status' => 'open',
        ]);

        $this->assertNull($case->external_synced_at);

        $job = new SyncCaseUpdatesJob($this->tenant->id, $case->id);
        $job->handle();

        $case->refresh();
        $this->assertNotNull($case->external_synced_at);
    }
}
