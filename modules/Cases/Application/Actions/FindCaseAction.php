<?php

declare(strict_types=1);

namespace Modules\Cases\Application\Actions;

use Modules\Cases\Domain\Entities\LegalCase;

class FindCaseAction
{
    public function execute(int $tenantId, int $caseId): ?LegalCase
    {
        return LegalCase::query()
            ->where('tenant_id', $tenantId)
            ->whereKey($caseId)
            ->first();
    }
}
