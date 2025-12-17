<?php

declare(strict_types=1);

namespace Modules\Cases\Application\Actions;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Cases\Domain\Entities\LegalCase;

class ListCasesAction
{
    /**
     * @return LengthAwarePaginator<int, LegalCase>
     */
    public function execute(int $tenantId, int $perPage = 15): LengthAwarePaginator
    {
        return LegalCase::query()
            ->where('tenant_id', $tenantId)
            ->latest('id')
            ->paginate($perPage);
    }
}
