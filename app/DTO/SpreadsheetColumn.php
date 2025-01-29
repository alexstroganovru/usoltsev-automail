<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class SpreadsheetColumn
{
    public function __construct(
        public string $column,
        public ?string $header = null,

        public ?float $coefficient = null
    ) {}

    public function processValue(mixed $value): string
    {
        if (is_numeric($value) && $this->coefficient !== null) {
            return (string) ((float) $value * $this->coefficient);
        }

        return (string) $value;
    }
}
