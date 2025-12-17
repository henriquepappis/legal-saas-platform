<?php

declare(strict_types=1);

namespace Modules\Cases\Domain\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Tenancy\Domain\Entities\Tenant;

/**
 * @property int $id
 * @property int $tenant_id
 * @property string $title
 * @property string|null $description
 * @property string $status
 * @property string|null $reference_number
 * @property \Illuminate\Support\Carbon|null $opened_at
 * @property \Illuminate\Support\Carbon|null $closed_at
 * @property \Illuminate\Support\Carbon|null $external_synced_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class LegalCase extends Model
{
    protected $table = 'cases';

    protected $fillable = [
        'tenant_id',
        'title',
        'description',
        'status',
        'reference_number',
        'opened_at',
        'closed_at',
        'external_synced_at',
    ];

    protected $casts = [
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
        'external_synced_at' => 'datetime',
    ];

    /**
     * @return BelongsTo<Tenant, $this>
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
