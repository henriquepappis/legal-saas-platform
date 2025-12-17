<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Integrations\Interfaces\Http\Controllers\CaseSyncController;

Route::prefix('api/integrations')
    ->middleware(['auth:sanctum', 'throttle:api'])
    ->group(function () {
        Route::post('cases/{caseId}/sync', [CaseSyncController::class, 'sync'])
            ->middleware('permission:integrations.sync');
    });
