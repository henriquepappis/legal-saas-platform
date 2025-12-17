<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Modules\IdentityAccess\Domain\Entities\Role;
use Modules\Tenancy\Domain\Entities\Tenant;
use Tests\TestCase;

class MeTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Tenant $tenant;

    protected function setUp(): void
    {
        parent::setUp();

        // Criar tenant
        $this->tenant = Tenant::create([
            'name' => 'Test Tenant',
            'slug' => 'test',
            'domain' => 'test.local',
            'is_active' => true,
        ]);

        // Criar usuário
        $this->user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'tenant_id' => $this->tenant->id,
        ]);
    }

    public function test_authenticated_user_can_get_own_data(): void
    {
        Sanctum::actingAs($this->user);

        $response = $this->getJson('/api/auth/me');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'email',
                    'roles',
                    'tenant',
                ],
            ])
            ->assertJson([
                'data' => [
                    'id' => $this->user->id,
                    'name' => 'Test User',
                    'email' => 'test@example.com',
                ],
            ]);
    }

    public function test_unauthenticated_user_cannot_get_data(): void
    {
        $response = $this->getJson('/api/auth/me');

        $response->assertStatus(401);
    }

    public function test_me_endpoint_returns_user_with_roles(): void
    {
        // Criar role e associar
        $role = Role::create([
            'name' => 'Test Role',
            'slug' => 'test-role',
            'is_system' => false,
        ]);

        $this->user->roles()->attach($role->id);

        Sanctum::actingAs($this->user);

        $response = $this->getJson('/api/auth/me');

        $response->assertStatus(200);
        $userData = $response->json('data');

        $this->assertArrayHasKey('roles', $userData);
        $this->assertCount(1, $userData['roles']);
        $this->assertEquals('test-role', $userData['roles'][0]['slug']);
    }

    public function test_me_endpoint_returns_user_with_tenant(): void
    {
        Sanctum::actingAs($this->user);

        $response = $this->getJson('/api/auth/me');

        $response->assertStatus(200);
        $userData = $response->json('data');

        $this->assertArrayHasKey('tenant', $userData);
        $this->assertEquals($this->tenant->id, $userData['tenant']['id']);
        $this->assertEquals('Test Tenant', $userData['tenant']['name']);
    }
}
