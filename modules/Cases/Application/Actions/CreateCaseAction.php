<?php

declare(strict_types=1);

namespace Modules\Cases\Application\Actions;

use Modules\Cases\Domain\Entities\LegalCase;

class CreateCaseAction
{
    /**
     * @param  array<string, mixed>  $attributes
     */
    public function execute(int $tenantId, array $attributes): LegalCase
    {
        $attributes['tenant_id'] = $tenantId;

        return LegalCase::create($attributes);
    }
}
