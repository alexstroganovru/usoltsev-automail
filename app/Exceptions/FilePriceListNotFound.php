<?php

declare(strict_types=1);

namespace App\Exceptions;

final class FilePriceListNotFound extends Exception
{
    public $message = 'В архиве не найдены файлы XLSX/CSV';
}
