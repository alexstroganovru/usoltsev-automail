<?php

declare(strict_types=1);

use App\DTO\SpreadsheetColumn;
use App\DTO\SpreadsheetConfig;
use App\Services\FileService;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

use function PHPUnit\Framework\assertFileExists;
use function PHPUnit\Framework\assertStringContainsString;
use function PHPUnit\Framework\assertStringEndsWith;

beforeEach(function (): void {
    $this->service = new FileService;
});

test('it throws exception for unsupported file', function (): void {
    expect(fn () => $this->service->process('test.txt', SpreadsheetConfig::default()))
        ->toThrow(InvalidArgumentException::class, 'Неподдерживаемый формат файла');
});

test('it processes xlsx file with default config', function (): void {
    $filePath = __DIR__.'/stubs/test.xlsx';
    createTestXlsxFile($filePath, [
        ['A1' => 'SKU', 'B1' => 'Name', 'C1' => 'Price'],
        ['A2' => '12345', 'B2' => 'Test Product', 'C2' => '100'],
    ]);

    $result = $this->service->process($filePath, SpreadsheetConfig::default());

    assertFileExists($result);
    assertStringEndsWith('.csv', $result);

    $content = file_get_contents($result);
    assertStringContainsString('115', $content); // 100 * 1.15 (default coefficient)

    unlink($filePath);
    unlink($result);
});

test('it processes xlsx file with custom config', function (): void {
    $filePath = __DIR__.'/stubs/test.xlsx';
    createTestXlsxFile($filePath, [
        ['A1' => 'Header', 'B1' => 'Skip', 'C1' => 'Price'],
        ['A2' => 'Value 1', 'B2' => 'Skip', 'C2' => '100'],
    ]);

    $config = new SpreadsheetConfig(
        columns: [
            new SpreadsheetColumn(column: 'A', header: 'New Header', coefficient: null),
            new SpreadsheetColumn(column: 'C', header: 'New Price', coefficient: 2.0),
        ],
        startRow: 1
    );

    $result = $this->service->process($filePath, $config);

    $content = file_get_contents($result);
    assertStringContainsString('New Header', $content);
    assertStringContainsString('New Price', $content);
    assertStringContainsString('200', $content); // 100 * 2.0

    unlink($filePath);
    unlink($result);
});

function createTestXlsxFile(string $path, array $data): void
{
    $spreadsheet = new Spreadsheet;
    $sheet = $spreadsheet->getActiveSheet();

    foreach ($data as $row) {
        foreach ($row as $cell => $value) {
            $sheet->setCellValue($cell, $value);
        }
    }

    (new Xlsx($spreadsheet))->save($path);
}
