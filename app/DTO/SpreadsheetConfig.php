<?php

declare(strict_types=1);

namespace App\DTO;

use App\Enums\OutputFileTypeEnum;
use Illuminate\Support\Arr;

final readonly class SpreadsheetConfig
{
    /**
     * @param  array<SpreadsheetColumn>  $columns
     */
    public function __construct(
        public array $columns,

        public int $startRow = 1,

        public OutputFileTypeEnum $fileType = OutputFileTypeEnum::CSV,
        public string $filePrefix = 'output',
    ) {}

    public static function default(): self
    {
        return new self(
            columns: [
                new SpreadsheetColumn(column: 'A', header: 'Артикул'),
                new SpreadsheetColumn(column: 'B', header: 'Наименование'),
                new SpreadsheetColumn(column: 'C', header: 'Цена', coefficient: 1.15),
            ]
        );
    }

    public static function from(array $data): self
    {
        return new self(
            columns: array_map(static fn (array $column) => new SpreadsheetColumn(
                column: Arr::get($column, 'column'),
                header: Arr::get($column, 'header'),
                coefficient: Arr::get($column, 'coefficient'),
            ), Arr::get($data, 'columns', [])),

            startRow: Arr::get($data, 'startRow', 1),

            fileType: Arr::get($data, 'fileType', OutputFileTypeEnum::CSV),
            filePrefix: Arr::get($data, 'filePrefix', 'output'),
        );
    }
}
