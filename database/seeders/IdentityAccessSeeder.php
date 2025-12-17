<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\IdentityAccess\Domain\Entities\Permission;
use Modules\IdentityAccess\Domain\Entities\Role;
use Modules\Tenancy\Domain\Entities\Tenant;

class IdentityAccessSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tenant = Tenant::firstOrCreate(
            ['slug' => 'demo'],
            [
                'name' => 'Escritório Demo',
                'domain' => 'demo.local',
                'is_active' => true,
            ]
        );

        // Criar roles
        $systemAdmin = Role::firstOrCreate(
            ['slug' => 'system-admin'],
            [
                'name' => 'Administrador do Sistema',
                'description' => 'Acesso total ao sistema',
                'is_system' => true,
            ]
        );

        $tenantAdmin = Role::firstOrCreate(
            ['slug' => 'tenant-admin'],
            [
                'name' => 'Administrador do Escritório',
                'description' => 'Acesso administrativo ao escritório',
                'is_system' => false,
            ]
        );

        $lawyer = Role::firstOrCreate(
            ['slug' => 'lawyer'],
            [
                'name' => 'Advogado',
                'description' => 'Acesso como advogado',
                'is_system' => false,
            ]
        );

        $assistant = Role::firstOrCreate(
            ['slug' => 'assistant'],
            [
                'name' => 'Assistente',
                'description' => 'Acesso como assistente',
                'is_system' => false,
            ]
        );

        // Criar permissões básicas
        $permissions = [
            ['name' => 'Ver Processos', 'slug' => 'cases.view', 'module' => 'Cases'],
            ['name' => 'Criar Processos', 'slug' => 'cases.create', 'module' => 'Cases'],
            ['name' => 'Editar Processos', 'slug' => 'cases.update', 'module' => 'Cases'],
            ['name' => 'Deletar Processos', 'slug' => 'cases.delete', 'module' => 'Cases'],
            ['name' => 'Ver Documentos', 'slug' => 'documents.view', 'module' => 'Documents'],
            ['name' => 'Criar Documentos', 'slug' => 'documents.create', 'module' => 'Documents'],
            ['name' => 'Deletar Documentos', 'slug' => 'documents.delete', 'module' => 'Documents'],
            ['name' => 'Sincronizar Integrações', 'slug' => 'integrations.sync', 'module' => 'Integrations'],
            ['name' => 'Ver Auditoria', 'slug' => 'audit.view', 'module' => 'Audit'],
            ['name' => 'Gerenciar Usuários', 'slug' => 'users.manage', 'module' => 'IdentityAccess'],
        ];

        foreach ($permissions as $permissionData) {
            Permission::firstOrCreate(
                ['slug' => $permissionData['slug']],
                $permissionData
            );
        }

        // Atribuir permissões às roles
        $systemAdmin->permissions()->sync(Permission::pluck('id'));
        $tenantAdmin->permissions()->sync(Permission::pluck('id'));
        $lawyer->permissions()->sync(Permission::whereIn('slug', ['cases.view', 'cases.create', 'cases.update', 'documents.view', 'documents.create'])->pluck('id'));
        $assistant->permissions()->sync(Permission::whereIn('slug', ['cases.view', 'documents.view'])->pluck('id'));

        // Criar usuário admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@legal-saas.local'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password'),
                'tenant_id' => $tenant->id,
            ]
        );

        $admin->roles()->sync([$systemAdmin->id]);
    }
}
