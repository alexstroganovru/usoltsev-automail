<?php

declare(strict_types=1);

use App\Http\Controllers\Api\FileProcessingApiController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function (): void {
    Route::post('/files/process', [FileProcessingApiController::class, 'process'])
        ->name('api.files.process');
});
