<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Modules\IdentityAccess\Domain\Entities\Permission;
use Modules\IdentityAccess\Domain\Entities\Role;
use Modules\Tenancy\Domain\Entities\Tenant;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Tenant $tenant;

    private Role $role;

    private Permission $permission;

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

        // Criar role
        $this->role = Role::create([
            'name' => 'Test Role',
            'slug' => 'test-role',
            'is_system' => false,
        ]);

        // Criar permission
        $this->permission = Permission::create([
            'name' => 'Test Permission',
            'slug' => 'test.permission',
            'module' => 'Test',
        ]);

        // Associar permission à role
        $this->role->permissions()->attach($this->permission->id);

        // Criar usuário
        $this->user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'tenant_id' => $this->tenant->id,
        ]);

        // Associar role ao usuário
        $this->user->roles()->attach($this->role->id);
    }

    public function test_user_has_role(): void
    {
        $this->assertTrue($this->user->hasRole('test-role'));
        $this->assertFalse($this->user->hasRole('non-existent-role'));
    }

    public function test_user_has_permission_via_role(): void
    {
        $this->assertTrue($this->user->hasPermission('test.permission'));
        $this->assertFalse($this->user->hasPermission('non.existent.permission'));
    }

    public function test_user_has_any_role(): void
    {
        $this->assertTrue($this->user->hasAnyRole(['test-role', 'other-role']));
        $this->assertFalse($this->user->hasAnyRole(['other-role', 'another-role']));
    }

    public function test_role_has_permission(): void
    {
        $this->assertTrue($this->role->hasPermission('test.permission'));
        $this->assertFalse($this->role->hasPermission('non.existent.permission'));
    }

    public function test_user_permissions_collection(): void
    {
        $permissions = $this->user->permissions();

        $this->assertInstanceOf(\Illuminate\Support\Collection::class, $permissions);
        $this->assertGreaterThan(0, $permissions->count());
        $this->assertTrue($permissions->contains('slug', 'test.permission'));
    }

    public function test_multiple_roles_with_permissions(): void
    {
        // Criar segunda role com outra permission
        $role2 = Role::create([
            'name' => 'Second Role',
            'slug' => 'second-role',
            'is_system' => false,
        ]);

        $permission2 = Permission::create([
            'name' => 'Second Permission',
            'slug' => 'second.permission',
            'module' => 'Test',
        ]);

        $role2->permissions()->attach($permission2->id);
        $this->user->roles()->attach($role2->id);

        // Usuário deve ter ambas as permissões
        $this->assertTrue($this->user->hasPermission('test.permission'));
        $this->assertTrue($this->user->hasPermission('second.permission'));

        $permissions = $this->user->permissions();
        $this->assertTrue($permissions->contains('slug', 'test.permission'));
        $this->assertTrue($permissions->contains('slug', 'second.permission'));
    }
}
