<?php

declare(strict_types=1);

namespace App\Exceptions;

final class FileZipNotOpened extends Exception
{
    public $message = 'Не удалось открыть ZIP архив';
}
