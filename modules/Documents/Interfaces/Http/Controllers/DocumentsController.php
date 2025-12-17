<?php

declare(strict_types=1);

namespace Modules\Documents\Interfaces\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Modules\Cases\Domain\Entities\LegalCase;
use Modules\Documents\Application\Actions\CreateDocumentAction;
use Modules\Documents\Application\Actions\DeleteDocumentAction;
use Modules\Documents\Application\Actions\FindDocumentAction;
use Modules\Documents\Application\Actions\ListDocumentsAction;
use Modules\Documents\Interfaces\Http\Requests\StoreDocumentRequest;
use Modules\Documents\Interfaces\Http\Resources\DocumentResource;

class DocumentsController extends Controller
{
    public function __construct(
        private readonly ListDocumentsAction $listDocuments,
        private readonly FindDocumentAction $findDocument,
        private readonly CreateDocumentAction $createDocument,
        private readonly DeleteDocumentAction $deleteDocument,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $tenantId = (int) $user->tenant_id;
        $caseId = $request->has('case_id') ? $request->integer('case_id') : null;
        $perPage = $request->integer('per_page', 15);

        $paginator = $this->listDocuments->execute($tenantId, $caseId, $perPage);

        return response()->json([
            'data' => DocumentResource::collection($paginator->items())->toArray($request),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        ]);
    }

    public function show(Request $request, int $documentId): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $tenantId = (int) $user->tenant_id;
        $document = $this->findDocument->execute($tenantId, $documentId);

        if (! $document) {
            return response()->json(['message' => 'Not found'], 404);
        }

        return response()->json([
            'data' => new DocumentResource($document),
        ]);
    }

    public function store(StoreDocumentRequest $request): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $tenantId = (int) $user->tenant_id;

        $attributes = $request->validated();
        $file = $request->file('file');

        if (! $file) {
            return response()->json(['message' => 'File is required'], 422);
        }

        $caseId = $attributes['case_id'] ?? null;
        if ($caseId !== null) {
            $caseExistsForTenant = LegalCase::query()
                ->where('tenant_id', $tenantId)
                ->whereKey((int) $caseId)
                ->exists();

            if (! $caseExistsForTenant) {
                return response()->json(['message' => 'Invalid case_id'], 422);
            }
        }

        $document = $this->createDocument->execute($tenantId, $file, $attributes, 'local');

        return response()->json([
            'data' => new DocumentResource($document),
        ], 201);
    }

    public function destroy(Request $request, int $documentId): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $tenantId = (int) $user->tenant_id;
        $document = $this->findDocument->execute($tenantId, $documentId);

        if (! $document) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $this->deleteDocument->execute($document);

        return response()->json([], 204);
    }

    public function download(Request $request, int $documentId): \Symfony\Component\HttpFoundation\StreamedResponse|JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $tenantId = (int) $user->tenant_id;
        $document = $this->findDocument->execute($tenantId, $documentId);

        if (! $document) {
            return response()->json(['message' => 'Not found'], 404);
        }

        if (! Storage::disk($document->disk)->exists($document->path)) {
            return response()->json(['message' => 'File missing'], 410);
        }

        return Storage::disk($document->disk)->download($document->path, $document->original_name);
    }
}
