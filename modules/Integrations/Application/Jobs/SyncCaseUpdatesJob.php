<?php

declare(strict_types=1);

namespace Modules\Integrations\Application\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Modules\Cases\Domain\Entities\LegalCase;

class SyncCaseUpdatesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public readonly int $tenantId,
        public readonly int $caseId,
    ) {}

    public function handle(): void
    {
        $case = LegalCase::query()
            ->where('tenant_id', $this->tenantId)
            ->whereKey($this->caseId)
            ->first();

        if (! $case) {
            Log::warning('Integration sync skipped: case not found', [
                'tenant_id' => $this->tenantId,
                'case_id' => $this->caseId,
            ]);

            return;
        }

        $case->forceFill([
            'external_synced_at' => now(),
        ])->save();

        Log::info('Integration sync completed', [
            'tenant_id' => $this->tenantId,
            'case_id' => $this->caseId,
        ]);
    }
}
