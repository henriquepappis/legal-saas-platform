<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Cases\Interfaces\Http\Controllers\CasesController;

Route::prefix('api/cases')
    ->middleware(['auth:sanctum', 'throttle:api'])
    ->group(function () {
        Route::get('/', [CasesController::class, 'index'])->middleware('permission:cases.view');
        Route::post('/', [CasesController::class, 'store'])->middleware('permission:cases.create');
        Route::get('{caseId}', [CasesController::class, 'show'])->middleware('permission:cases.view');
        Route::put('{caseId}', [CasesController::class, 'update'])->middleware('permission:cases.update');
        Route::delete('{caseId}', [CasesController::class, 'destroy'])->middleware('permission:cases.delete');
    });
