<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Audit\Interfaces\Http\Controllers\AuditLogsController;

Route::prefix('api/audit')
    ->middleware(['auth:sanctum', 'throttle:api'])
    ->group(function () {
        Route::get('logs', [AuditLogsController::class, 'index'])->middleware('permission:audit.view');
    });
