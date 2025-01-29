<?php

declare(strict_types=1);

namespace App\Console\Commands\File;

final class FileZipTestCommand extends FileTestCommand
{
    public string $filePath = 'app/priceList.zip';

    protected $signature = 'file:test:zip';

    protected $description = 'Проверка обработки прайс-листа в формате zip';
}
