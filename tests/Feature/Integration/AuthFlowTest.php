<?php

namespace Tests\Feature\Integration;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Modules\IdentityAccess\Domain\Entities\Permission;
use Modules\IdentityAccess\Domain\Entities\Role;
use Modules\Tenancy\Domain\Entities\Tenant;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_authentication_flow(): void
    {
        // 1. Criar tenant
        $tenant = Tenant::create([
            'name' => 'Integration Test Tenant',
            'slug' => 'integration-test',
            'domain' => 'integration.local',
            'is_active' => true,
        ]);

        // 2. Criar role e permissions
        $role = Role::create([
            'name' => 'Integration Role',
            'slug' => 'integration-role',
            'is_system' => false,
        ]);

        $permission1 = Permission::create([
            'name' => 'View Cases',
            'slug' => 'cases.view',
            'module' => 'Cases',
        ]);

        $permission2 = Permission::create([
            'name' => 'Create Cases',
            'slug' => 'cases.create',
            'module' => 'Cases',
        ]);

        $role->permissions()->attach([$permission1->id, $permission2->id]);

        // 3. Criar usuário
        $user = User::create([
            'name' => 'Integration User',
            'email' => 'integration@test.com',
            'password' => Hash::make('password123'),
            'tenant_id' => $tenant->id,
        ]);

        $user->roles()->attach($role->id);

        // 4. Testar login
        $loginResponse = $this->postJson('/api/auth/login', [
            'email' => 'integration@test.com',
            'password' => 'password123',
        ]);

        $loginResponse->assertStatus(200);
        $token = $loginResponse->json('data.token');
        $this->assertNotEmpty($token);

        // 5. Verificar dados do usuário logado
        $userData = $loginResponse->json('data.user');
        $this->assertEquals('Integration User', $userData['name']);
        $this->assertEquals('integration@test.com', $userData['email']);
        $this->assertArrayHasKey('roles', $userData);
        $this->assertCount(1, $userData['roles']);
        $this->assertEquals('integration-role', $userData['roles'][0]['slug']);

        // 6. Testar endpoint /me com token
        $meResponse = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/auth/me');

        $meResponse->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $user->id,
                    'email' => 'integration@test.com',
                ],
            ]);

        // 7. Verificar permissões do usuário
        $user->refresh();
        $this->assertTrue($user->hasPermission('cases.view'));
        $this->assertTrue($user->hasPermission('cases.create'));
        $this->assertFalse($user->hasPermission('cases.delete'));

        // 8. Verificar que token existe no banco antes do logout
        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $user->id,
            'tokenable_type' => User::class,
            'name' => 'auth-token',
        ]);

        // 9. Testar logout
        $logoutResponse = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/auth/logout');

        $logoutResponse->assertStatus(200)
            ->assertJson([
                'message' => 'Logout realizado com sucesso',
            ]);

        // 10. Verificar que token foi deletado do banco
        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $user->id,
            'tokenable_type' => User::class,
            'name' => 'auth-token',
        ]);
    }

    public function test_user_creation_with_roles_and_permissions(): void
    {
        $tenant = Tenant::create([
            'name' => 'Test Tenant',
            'slug' => 'test',
            'is_active' => true,
        ]);

        $lawyerRole = Role::create([
            'name' => 'Advogado',
            'slug' => 'lawyer',
            'is_system' => false,
        ]);

        $casesView = Permission::create([
            'name' => 'Ver Processos',
            'slug' => 'cases.view',
            'module' => 'Cases',
        ]);

        $casesCreate = Permission::create([
            'name' => 'Criar Processos',
            'slug' => 'cases.create',
            'module' => 'Cases',
        ]);

        $lawyerRole->permissions()->attach([$casesView->id, $casesCreate->id]);

        $user = User::create([
            'name' => 'John Lawyer',
            'email' => 'john@lawyer.com',
            'password' => Hash::make('password'),
            'tenant_id' => $tenant->id,
        ]);

        $user->roles()->attach($lawyerRole->id);

        // Verificar relacionamentos
        $this->assertEquals(1, $user->roles()->count());
        $this->assertTrue($user->hasRole('lawyer'));
        $this->assertTrue($user->hasPermission('cases.view'));
        $this->assertTrue($user->hasPermission('cases.create'));

        $permissions = $user->permissions();
        $this->assertTrue($permissions->contains('slug', 'cases.view'));
        $this->assertTrue($permissions->contains('slug', 'cases.create'));
    }
}
