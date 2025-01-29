<?php

declare(strict_types=1);

use App\DTO\FileUploadData;
use App\DTO\SpreadsheetConfig;
use App\Exceptions\FileTypeNotImplement;
use App\Jobs\ProcessPriceListJob;
use App\Services\FileService;
use App\Services\NotifierService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

beforeEach(function (): void {
    Storage::fake(FileService::STORAGE_DISK);
    Mail::fake();
});

test('it processes file and sends email', function (): void {
    $data = generateFileUploadData();

    Storage::disk(FileService::STORAGE_DISK)->put($data->filePath, generateSpreadsheetContent());

    $fileService = mock(FileService::class)
        ->shouldReceive('process')
        ->andReturn(storage_path($data->filePath));

    $notifier = mock(NotifierService::class);

    (new ProcessPriceListJob($data))
        ->handle($fileService, $notifier);

    Mail::assertSent(static fn ($mail) => $mail->hasTo($data->targetEmail));
});

test('it notifies about errors', function (): void {
    $data = generateFileUploadData(filePath: 'test/file.txt');

    $fileService = mock(FileService::class)
        ->shouldReceive('process')
        ->andThrow(new FileTypeNotImplement('txt'));

    $notifier = mock(NotifierService::class)
        ->shouldReceive('notify')
        ->andReturn(true);

    (new ProcessPriceListJob($data))
        ->handle($fileService, $notifier);
})
    ->throws(FileTypeNotImplement::class);

function generateSpreadsheetContent(): string
{
    $spreadsheet = new Spreadsheet;
    $sheet = $spreadsheet->getActiveSheet();

    $sheet->setCellValue('A1', 'Артикул');
    $sheet->setCellValue('B1', 'Наименование');
    $sheet->setCellValue('C1', 'Цена');

    $sheet->setCellValue('A2', 'ABC123');
    $sheet->setCellValue('B2', 'Тестовый товар 1');
    $sheet->setCellValue('C2', '100.50');

    $tempFile = tempnam(sys_get_temp_dir(), 'test_');
    $writer = new Xlsx($spreadsheet);
    $writer->save($tempFile);

    $content = file_get_contents($tempFile);
    unlink($tempFile);

    return $content;
}

function generateFileUploadData(string $filePath = 'test/file.xlsx'): FileUploadData
{
    return new FileUploadData(
        filePath: $filePath,
        targetEmail: fake()->email,
        config: SpreadsheetConfig::default(),
    );
}
