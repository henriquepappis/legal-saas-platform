<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/docs');
});

Route::get('/health', function () {
    $dbStatus = 'ok';

    try {
        DB::connection()->getPdo();
    } catch (\Throwable $e) {
        $dbStatus = 'error';
    }

    return response()->json([
        'status' => 'ok',
        'app' => config('app.name'),
        'env' => config('app.env'),
        'time' => now()->toISOString(),
        'db' => $dbStatus,
    ], 200, [], JSON_PRETTY_PRINT);
});

Route::get('/openapi.yaml', function () {
    $path = base_path('docs/openapi.yaml');

    if (! file_exists($path)) {
        abort(404);
    }

    return response()->file($path, [
        'Content-Type' => 'application/yaml',
    ]);
});

Route::get('/docs', function () {
    return view('swagger', [
        'openapiUrl' => url('/openapi.yaml'),
    ]);
});
