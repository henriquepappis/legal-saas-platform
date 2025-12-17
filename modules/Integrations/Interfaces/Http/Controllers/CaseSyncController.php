<?php

declare(strict_types=1);

namespace Modules\Integrations\Interfaces\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Integrations\Application\Actions\DispatchCaseSyncAction;

class CaseSyncController extends Controller
{
    public function __construct(
        private readonly DispatchCaseSyncAction $dispatchCaseSync
    ) {}

    public function sync(Request $request, int $caseId): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $tenantId = (int) $user->tenant_id;

        $this->dispatchCaseSync->execute($tenantId, $caseId);

        return response()->json([
            'message' => 'Sync enfileirado com sucesso',
        ], 202);
    }
}
