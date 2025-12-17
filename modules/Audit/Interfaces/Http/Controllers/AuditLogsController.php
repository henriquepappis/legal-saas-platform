<?php

declare(strict_types=1);

namespace Modules\Audit\Interfaces\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Audit\Domain\Entities\AuditLog;
use Modules\Audit\Interfaces\Http\Resources\AuditLogResource;

class AuditLogsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $tenantId = (int) $user->tenant_id;
        $perPage = $request->integer('per_page', 25);

        $query = AuditLog::query()
            ->where('tenant_id', $tenantId)
            ->latest('id');

        if ($action = $request->query('action')) {
            $query->where('action', $action);
        }

        if ($path = $request->query('path')) {
            $query->where('path', 'like', "%{$path}%");
        }

        if (($userId = $request->query('user_id')) !== null) {
            $query->where('user_id', (int) $userId);
        }

        $paginator = $query->paginate($perPage);

        return response()->json([
            'data' => AuditLogResource::collection($paginator->items())->toArray($request),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        ]);
    }
}
