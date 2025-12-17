<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Documents\Interfaces\Http\Controllers\DocumentsController;

Route::prefix('api/documents')
    ->middleware(['auth:sanctum', 'throttle:api'])
    ->group(function () {
        Route::get('/', [DocumentsController::class, 'index'])->middleware('permission:documents.view');
        Route::post('/', [DocumentsController::class, 'store'])->middleware('permission:documents.create');
        Route::get('{documentId}', [DocumentsController::class, 'show'])->middleware('permission:documents.view');
        Route::delete('{documentId}', [DocumentsController::class, 'destroy'])->middleware('permission:documents.delete');
        Route::get('{documentId}/download', [DocumentsController::class, 'download'])->middleware('permission:documents.view');
    });
