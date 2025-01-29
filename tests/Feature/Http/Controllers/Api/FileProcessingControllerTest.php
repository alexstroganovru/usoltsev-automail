<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Jobs\ProcessPriceListJob;
use App\Models\User;
use App\Services\FileService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

beforeEach(function (): void {
    Storage::fake(FileService::STORAGE_DISK);
    Queue::fake();
});

test('it processes file through api', function (): void {
    Sanctum::actingAs(User::factory()->create(), ['process-files']);

    $file = UploadedFile::fake()->create('test.xlsx', 100);

    $response = $this->postJson(route('api.files.process'), [
        'file' => $file,
        'coefficient' => 1.5,
        'target_email' => 'test@example.com',
    ]);

    $response->assertOk()
        ->assertJson([
            'message' => 'Файл принят в обработку',
            'status' => 'processing',
        ]);

    Storage::disk(FileService::STORAGE_DISK)
        ->assertExists('uploads/'.$file->hashName());

    Queue::assertPushed(ProcessPriceListJob::class);
});

test('it requires authentication', function (): void {
    $response = $this->postJson(route('api.files.process'), []);

    $response->assertUnauthorized();
});

test('it validates api input', function (): void {
    Sanctum::actingAs(User::factory()->create(), ['process-files']);

    $response = $this->postJson(route('api.files.process'), [
        'file' => 'not-a-file',
        'coefficient' => 'not-a-number',
        'target_email' => 'not-an-email',
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['file', 'coefficient', 'target_email']);
});
