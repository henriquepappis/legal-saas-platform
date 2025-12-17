<?php

declare(strict_types=1);

namespace Modules\Cases\Application\Actions;

use Modules\Cases\Domain\Entities\LegalCase;

class DeleteCaseAction
{
    public function execute(LegalCase $case): void
    {
        $case->delete();
    }
}
