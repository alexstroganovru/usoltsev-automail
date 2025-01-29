<?php

declare(strict_types=1);

use App\Http\Controllers\Web\FileProcessingWebController;
use Illuminate\Support\Facades\Route;

Route::get('/', static fn () => 'Welcome to '.config('app.name'));

Route::middleware('auth')->group(function (): void {
    Route::get('/file/upload', [FileProcessingWebController::class, 'show'])
        ->name('file.upload');

    Route::post('/file/process', [FileProcessingWebController::class, 'process'])
        ->name('file.process');
});
