<?php

declare(strict_types=1);

use App\Jobs\ProcessPriceListJob;
use App\Models\User;
use App\Services\FileService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    Storage::fake(FileService::STORAGE_DISK);
    Mail::fake();
    Queue::fake();
});

test('it shows upload form', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->get(route('file.upload'));

    $response->assertOk()
        ->assertViewIs('file-processing.upload-form');
});

test('it processes uploaded file', function (): void {
    $user = User::factory()->create();
    $file = UploadedFile::fake()->create('test.xlsx', 100);

    $response = $this->actingAs($user)
        ->post(route('file.process'), [
            'file' => $file,
            'coefficient' => 1.5,
            'target_email' => 'test@example.com',
        ]);

    $response->assertOk();

    Storage::disk(FileService::STORAGE_DISK)
        ->assertExists('uploads/'.$file->hashName());

    Queue::assertPushed(ProcessPriceListJob::class);
});

test('it validates input', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->post(route('file.process'), [
            'file' => 'not-a-file',
            'coefficient' => 'not-a-number',
            'target_email' => 'not-an-email',
        ]);

    $response->assertInvalid(['file', 'coefficient', 'target_email']);
});

test('it requires authentication', function (): void {
    $response = $this->get(route('file.upload'));

    $response->assertRedirect(route('login'));
});

test('it handles file processing errors', function (): void {
    $user = User::factory()->create();
    $file = UploadedFile::fake()->create('test.txt', 100);

    $response = $this->actingAs($user)
        ->post(route('file.process'), [
            'file' => $file,
            'coefficient' => 1.5,
            'target_email' => 'test@example.com',
        ]);

    $response->assertUnprocessable();
});
