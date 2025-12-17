<?php

declare(strict_types=1);

namespace Modules\Audit\Interfaces\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Modules\Audit\Domain\Entities\AuditLog;
use Symfony\Component\HttpFoundation\Response;

class AuditMiddleware
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $path = ltrim($request->path(), '/');
        if (! Str::startsWith($path, 'api/')) {
            return $response;
        }

        $user = $request->user();
        $tenantId = $user instanceof User ? $user->tenant_id : null;
        $userId = $user instanceof User ? $user->id : null;

        AuditLog::create([
            'tenant_id' => $tenantId,
            'user_id' => $userId,
            'method' => $request->getMethod(),
            'path' => '/'.$path,
            'status_code' => $response->getStatusCode(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'request_id' => $request->header('X-Request-Id'),
            'action' => $request->route()?->getName(),
            'meta' => [
                'route' => $request->route()?->uri(),
                'query' => $request->query(),
            ],
        ]);

        return $response;
    }
}
