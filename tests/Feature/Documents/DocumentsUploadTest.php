<?php

namespace Tests\Feature\Documents;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Modules\Cases\Domain\Entities\LegalCase;
use Modules\Documents\Domain\Entities\Document;
use Modules\IdentityAccess\Domain\Entities\Permission;
use Modules\IdentityAccess\Domain\Entities\Role;
use Modules\Tenancy\Domain\Entities\Tenant;
use Tests\TestCase;

class DocumentsUploadTest extends TestCase
{
    use RefreshDatabase;

    private Tenant $tenant;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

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
                ['name' => $slug, 'module' => 'Documents']
            );
        }

        $role->permissions()->sync(Permission::whereIn('slug', $slugs)->pluck('id'));
        $user->roles()->sync([$role->id]);
    }

    public function test_user_can_upload_and_list_documents(): void
    {
        $this->grantPermissions($this->user, [
            'documents.view',
            'documents.create',
            'documents.delete',
        ]);

        Sanctum::actingAs($this->user);

        $file = UploadedFile::fake()->create('contract.pdf', 120, 'application/pdf');

        $createResponse = $this->postJson('/api/documents', [
            'file' => $file,
            'title' => 'Contrato',
            'description' => 'Contrato de prestação de serviços',
        ]);

        $createResponse->assertStatus(201);
        $documentId = $createResponse->json('data.id');
        $this->assertNotEmpty($documentId);

        $document = Document::find($documentId);
        $this->assertNotNull($document);

        Storage::disk('local')->assertExists($document->path);

        $indexResponse = $this->getJson('/api/documents');
        $indexResponse->assertStatus(200);
        $this->assertCount(1, $indexResponse->json('data'));

        $showResponse = $this->getJson("/api/documents/{$documentId}");
        $showResponse->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $documentId,
                    'title' => 'Contrato',
                    'original_name' => 'contract.pdf',
                ],
            ]);

        $deleteResponse = $this->deleteJson("/api/documents/{$documentId}");
        $deleteResponse->assertStatus(204);

        $this->assertDatabaseMissing('documents', [
            'id' => $documentId,
        ]);
    }

    public function test_user_without_permission_cannot_upload_documents(): void
    {
        Sanctum::actingAs($this->user);

        $file = UploadedFile::fake()->create('contract.pdf', 120, 'application/pdf');

        $response = $this->postJson('/api/documents', [
            'file' => $file,
        ]);

        $response->assertStatus(403)
            ->assertJson([
                'message' => 'Forbidden',
            ]);
    }

    public function test_user_can_upload_document_associated_to_case_in_same_tenant(): void
    {
        $this->grantPermissions($this->user, [
            'documents.create',
            'documents.view',
        ]);

        $case = LegalCase::create([
            'tenant_id' => $this->tenant->id,
            'title' => 'Case A',
            'status' => 'open',
        ]);

        Sanctum::actingAs($this->user);

        $file = UploadedFile::fake()->create('evidence.txt', 10, 'text/plain');

        $response = $this->postJson('/api/documents', [
            'file' => $file,
            'case_id' => $case->id,
        ]);

        $response->assertStatus(201);
        $documentId = $response->json('data.id');

        $this->assertDatabaseHas('documents', [
            'id' => $documentId,
            'tenant_id' => $this->tenant->id,
            'case_id' => $case->id,
        ]);
    }

    public function test_user_cannot_associate_document_to_case_from_other_tenant(): void
    {
        $this->grantPermissions($this->user, [
            'documents.create',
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

        $file = UploadedFile::fake()->create('evidence.txt', 10, 'text/plain');

        $response = $this->postJson('/api/documents', [
            'file' => $file,
            'case_id' => $otherCase->id,
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'message' => 'Invalid case_id',
            ]);
    }
}
