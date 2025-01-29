<?php

declare(strict_types=1);

namespace App\Exceptions;

final class FileTypeNotImplement extends Exception
{
    public function __construct(string $type)
    {
        parent::__construct("Неподдерживаемый формат файла:  {$type}");
    }
}
