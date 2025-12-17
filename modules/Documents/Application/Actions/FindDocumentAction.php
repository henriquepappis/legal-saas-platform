<?php

declare(strict_types=1);

namespace Modules\Documents\Application\Actions;

use Modules\Documents\Domain\Entities\Document;

class FindDocumentAction
{
    public function execute(int $tenantId, int $documentId): ?Document
    {
        return Document::query()
            ->where('tenant_id', $tenantId)
            ->whereKey($documentId)
            ->first();
    }
}
