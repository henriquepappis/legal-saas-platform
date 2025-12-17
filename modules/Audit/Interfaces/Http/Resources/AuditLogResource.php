<?php

declare(strict_types=1);

namespace Modules\Audit\Interfaces\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \Modules\Audit\Domain\Entities\AuditLog
 */
class AuditLogResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tenant_id' => $this->tenant_id,
            'user_id' => $this->user_id,
            'method' => $this->method,
            'path' => $this->path,
            'status_code' => $this->status_code,
            'ip' => $this->ip,
            'user_agent' => $this->user_agent,
            'request_id' => $this->request_id,
            'action' => $this->action,
            'meta' => $this->meta,
            'created_at' => optional($this->created_at)->toISOString(),
        ];
    }
}
