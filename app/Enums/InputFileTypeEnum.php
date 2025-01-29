<?php

declare(strict_types=1);

namespace App\Enums;

use App\Exceptions\FileTypeNotImplement;

enum InputFileTypeEnum: string
{
    case ZIP = 'zip';

    case XLSX = 'xlsx';
    case XLS = 'xls';
    case CSV = 'csv';

    public static function fromExtension(string $extension): self
    {
        return match ($extension) {
            'zip' => self::ZIP,

            'xlsx' => self::XLSX,
            'xls' => self::XLS,
            'csv' => self::CSV,

            default => throw new FileTypeNotImplement($extension)
        };
    }
}
