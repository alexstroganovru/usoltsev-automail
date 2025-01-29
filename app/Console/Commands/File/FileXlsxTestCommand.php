<?php

declare(strict_types=1);

namespace App\Console\Commands\File;

final class FileXlsxTestCommand extends FileTestCommand
{
    public string $filePath = 'app/priceList.xlsx';

    protected $signature = 'file:test:xlsx';

    protected $description = 'Проверка обработки прайс-листа в формате xlsx';
}
