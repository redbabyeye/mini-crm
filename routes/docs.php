<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/docs');
Route::get('/docs', fn () => response()->file(public_path('docs.html')));
Route::get('/openapi.json', fn () => response()->json(json_decode(file_get_contents(__DIR__.'/openapi.json'), true, flags: JSON_THROW_ON_ERROR)));
Route::get('/docs/{asset}', function (string $asset) {
    $type = match ($asset) {
        'swagger-ui.css' => 'text/css',
        'swagger-ui-bundle.js' => 'application/javascript',
        default => abort(404),
    };

    return response()->file(base_path('vendor/swagger-api/swagger-ui/dist/'.$asset), ['Content-Type' => $type]);
});
