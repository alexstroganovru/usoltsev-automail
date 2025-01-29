<?php

declare(strict_types=1);

namespace App\Console\Commands\File;

use App\DTO\SpreadsheetColumn;
use App\DTO\SpreadsheetConfig;
use App\Services\FileService;
use Illuminate\Console\Command;
use Throwable;

abstract class FileTestCommand extends Command
{
    public function __construct(
        private readonly FileService $fileService
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->info('Начало проверки FileService...');

        $sourceFilePath = storage_path($this->filePath);
        $config = new SpreadsheetConfig(
            columns: [
                new SpreadsheetColumn(column: 'C', header: 'Код'),
                new SpreadsheetColumn(column: 'B', header: 'Бренд'),
                new SpreadsheetColumn(column: 'D', header: 'Название'),
                new SpreadsheetColumn(column: 'G', header: 'Цена', coefficient: 2),
                new SpreadsheetColumn(column: 'I', header: 'Наличие'),
            ],
            startRow: 2,
        );

        try {
            $filePath = $this->fileService->process($sourceFilePath, $config);

            $this->info('Создан новый прайс-лист: '.$filePath);

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error("Ошибка создание прайс-листа: {$e->getMessage()}");

            return self::FAILURE;
        }
    }
}
