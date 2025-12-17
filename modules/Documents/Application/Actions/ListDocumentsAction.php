<?php

declare(strict_types=1);

namespace Modules\Documents\Application\Actions;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Documents\Domain\Entities\Document;

class ListDocumentsAction
{
    /**
     * @return LengthAwarePaginator<int, Document>
     */
    public function execute(int $tenantId, ?int $caseId = null, int $perPage = 15): LengthAwarePaginator
    {
        $query = Document::query()
            ->where('tenant_id', $tenantId)
            ->latest('id');

        if ($caseId !== null) {
            $query->where('case_id', $caseId);
        }

        return $query->paginate($perPage);
    }
}
