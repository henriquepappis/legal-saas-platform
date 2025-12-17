<?php

declare(strict_types=1);

namespace Modules\Integrations\Application\Actions;

use Modules\Integrations\Application\Jobs\SyncCaseUpdatesJob;

class DispatchCaseSyncAction
{
    public function execute(int $tenantId, int $caseId): void
    {
        SyncCaseUpdatesJob::dispatch($tenantId, $caseId);
    }
}
