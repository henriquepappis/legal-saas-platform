<?php

declare(strict_types=1);

namespace Modules\Cases\Application\Actions;

use Modules\Cases\Domain\Entities\LegalCase;

class UpdateCaseAction
{
    /**
     * @param  array<string, mixed>  $attributes
     */
    public function execute(LegalCase $case, array $attributes): LegalCase
    {
        $case->fill($attributes);
        $case->save();

        return $case->refresh();
    }
}
