<?php

declare(strict_types=1);

namespace Modules\Audit\Domain\Entities;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int|null $tenant_id
 * @property int|null $user_id
 * @property string $method
 * @property string $path
 * @property int|null $status_code
 * @property string|null $ip
 * @property string|null $user_agent
 * @property string|null $request_id
 * @property string|null $action
 * @property array<string, mixed>|null $meta
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class AuditLog extends Model
{
    protected $table = 'audit_logs';

    protected $fillable = [
        'tenant_id',
        'user_id',
        'method',
        'path',
        'status_code',
        'ip',
        'user_agent',
        'request_id',
        'action',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
        'status_code' => 'integer',
        'tenant_id' => 'integer',
        'user_id' => 'integer',
    ];
}
