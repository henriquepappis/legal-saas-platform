<?php

declare(strict_types=1);

namespace Modules\Cases\Interfaces\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Cases\Application\Actions\CreateCaseAction;
use Modules\Cases\Application\Actions\DeleteCaseAction;
use Modules\Cases\Application\Actions\FindCaseAction;
use Modules\Cases\Application\Actions\ListCasesAction;
use Modules\Cases\Application\Actions\UpdateCaseAction;
use Modules\Cases\Interfaces\Http\Requests\StoreCaseRequest;
use Modules\Cases\Interfaces\Http\Requests\UpdateCaseRequest;
use Modules\Cases\Interfaces\Http\Resources\CaseResource;

class CasesController extends Controller
{
    public function __construct(
        private readonly ListCasesAction $listCases,
        private readonly FindCaseAction $findCase,
        private readonly CreateCaseAction $createCase,
        private readonly UpdateCaseAction $updateCase,
        private readonly DeleteCaseAction $deleteCase,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $tenantId = (int) $user->tenant_id;
        $perPage = $request->integer('per_page', 15);

        $paginator = $this->listCases->execute($tenantId, $perPage);

        return response()->json([
            'data' => CaseResource::collection($paginator->items())->toArray($request),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        ]);
    }

    public function show(Request $request, int $caseId): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $tenantId = (int) $user->tenant_id;
        $case = $this->findCase->execute($tenantId, $caseId);

        if (! $case) {
            return response()->json(['message' => 'Not found'], 404);
        }

        return response()->json([
            'data' => new CaseResource($case),
        ]);
    }

    public function store(StoreCaseRequest $request): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $tenantId = (int) $user->tenant_id;
        $case = $this->createCase->execute($tenantId, $request->validated());

        return response()->json([
            'data' => new CaseResource($case),
        ], 201);
    }

    public function update(UpdateCaseRequest $request, int $caseId): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $tenantId = (int) $user->tenant_id;
        $case = $this->findCase->execute($tenantId, $caseId);

        if (! $case) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $case = $this->updateCase->execute($case, $request->validated());

        return response()->json([
            'data' => new CaseResource($case),
        ]);
    }

    public function destroy(Request $request, int $caseId): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $tenantId = (int) $user->tenant_id;
        $case = $this->findCase->execute($tenantId, $caseId);

        if (! $case) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $this->deleteCase->execute($case);

        return response()->json([], 204);
    }
}
