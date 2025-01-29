<?php

declare(strict_types=1);

namespace App\Jobs;

use App\DTO\FileUploadData;
use App\Services\FileService;
use App\Services\MailService;
use App\Services\NotifierService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Throwable;

final class ProcessPriceListJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    private const PATTERN_ERROR = 'Ошибка обработки файла %s: %s';

    public function __construct(
        private readonly FileUploadData $data,
    ) {}

    public function handle(FileService $fileService, NotifierService $notifier): void
    {
        try {
            $filePath = Storage::disk(FileService::STORAGE_DISK)->path($this->data->filePath);

            $processedFile = $fileService->process($filePath, $this->data->config);

            MailService::sendEmail($this->data->targetEmail, $processedFile);

            Storage::disk(FileService::STORAGE_DISK)->delete($this->data->filePath);
        } catch (Throwable $e) {
            $notifier->notify(sprintf(self::PATTERN_ERROR, $this->data->filePath, $e->getMessage()));

            throw $e;
        }
    }
}
