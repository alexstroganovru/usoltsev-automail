<?php

declare(strict_types=1);

namespace App\Services;

use App\DTO\SpreadsheetColumn;
use App\DTO\SpreadsheetConfig;
use App\Enums\InputFileTypeEnum;
use App\Enums\OutputFileTypeEnum;
use App\Exceptions\FilePriceListNotFound;
use App\Exceptions\FileTypeNotImplement;
use App\Exceptions\FileZipNotOpened;
use Box\Spout\Common\Entity\Row;
use Box\Spout\Reader\Common\Creator\ReaderEntityFactory;
use Box\Spout\Reader\ReaderInterface;
use Box\Spout\Reader\SheetInterface;
use Box\Spout\Writer\Common\Creator\WriterEntityFactory;
use Box\Spout\Writer\WriterAbstract;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use ZipArchive;

final readonly class FileService
{
    public const STORAGE_DISK = 'private';

    private const CHUNK_SIZE = 1000;

    private const TEMP_PATH = 'app/private/temp/extracted/';

    private const PATTERN_OUTPUT_PATH = 'app/public/%s_%d_%s.%s';

    public function __construct(private bool $removeSourceFile = true) {}

    public function process(string $filePath, SpreadsheetConfig $config): string
    {
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);

        $fileType = InputFileTypeEnum::fromExtension($extension);

        return match ($fileType) {
            InputFileTypeEnum::ZIP => $this->processZip($filePath, $config),

            InputFileTypeEnum::XLSX => $this->processXlsx($filePath, $config),
            InputFileTypeEnum::CSV => $this->processCsv($filePath, $config),

            default => throw new FileTypeNotImplement($extension)
        };
    }

    public function processZip(string $filePath, SpreadsheetConfig $config): string
    {
        $zip = new ZipArchive;
        $extractPath = storage_path(self::TEMP_PATH);

        if ($zip->open($filePath) !== true) {
            throw new FileZipNotOpened;
        }

        $zip->extractTo($extractPath);
        $zip->close();

        if (defined('GLOB_BRACE')) {
            $files = glob($extractPath.'*.{xlsx,csv}', GLOB_BRACE);
        } else {
            $files = array_merge(glob($extractPath.'*.xlsx'), glob($extractPath.'*.csv'));
        }

        if (empty($files)) {
            $this->clearExtractedFolder();
            $this->removeSourceFile && unlink($filePath);
            throw new FilePriceListNotFound;
        }

        $processedFile = $this->process($files[0], $config);

        $this->clearExtractedFolder();
        $this->removeSourceFile && unlink($filePath);

        return $processedFile;
    }

    public function processXlsx(string $filePath, SpreadsheetConfig $config): string
    {
        $reader = ReaderEntityFactory::createXLSXReader();
        $reader->open($filePath);

        $outputPath = $this->processSpreadsheet($reader, $config);
        $this->removeSourceFile && unlink($filePath);

        return $outputPath;
    }

    public function processCsv(string $filePath, SpreadsheetConfig $config): string
    {
        $reader = ReaderEntityFactory::createCSVReader();
        $reader->open($filePath);

        $outputPath = $this->processSpreadsheet($reader, $config);
        $this->removeSourceFile && unlink($filePath);

        return $outputPath;
    }

    private function processSpreadsheet(ReaderInterface $reader, SpreadsheetConfig $config): string
    {
        $outputPath = $this->generateOutputPath($config->fileType->value, $config->filePrefix);

        $writer = $this->generateWriter($config->fileType, $outputPath);

        $headers = array_map(static fn (SpreadsheetColumn $column) => $column->header, $config->columns);
        if (! empty(array_filter($headers))) {
            $writer->addRow(WriterEntityFactory::createRowFromArray($headers));
        }

        foreach ($reader->getSheetIterator() as $sheet) {
            /** @var SheetInterface $sheet */
            foreach ($sheet->getRowIterator() as $key => $row) {
                if ($key < $config->startRow) {
                    continue;
                }

                $writer->addRow(WriterEntityFactory::createRowFromArray($this->processSpreadsheetRow($row, $config)));

                if (($key + 1) % self::CHUNK_SIZE === 0) {
                    gc_collect_cycles();
                }
            }
            break; // Обрабатываем только первый лист
        }

        $reader->close();
        $writer->close();

        return $outputPath;
    }

    private function processSpreadsheetRow(Row $row, SpreadsheetConfig $config): array
    {
        $processedData = [];
        $cells = $row->getCells();

        foreach ($config->columns as $columnConfig) {
            $columnIndex = Coordinate::columnIndexFromString($columnConfig->column) - 1;
            $value = isset($cells[$columnIndex]) ? $cells[$columnIndex]->getValue() : null;

            $processedData[] = $columnConfig->processValue($value);
        }

        return $processedData;
    }

    private function generateWriter(OutputFileTypeEnum $fileType, string $inputPath): WriterAbstract
    {
        return match ($fileType) {
            OutputFileTypeEnum::CSV => WriterEntityFactory::createCSVWriter()->openToFile($inputPath)
                ->setFieldDelimiter(','),
            OutputFileTypeEnum::XLSX => WriterEntityFactory::createXLSXWriter()->openToFile($inputPath),

            default => throw new FileTypeNotImplement($fileType->value)
        };
    }

    private function generateOutputPath(string $extension, string $prefixFile): string
    {
        return storage_path(sprintf(self::PATTERN_OUTPUT_PATH, $prefixFile, time(), uniqid('', false), $extension));
    }

    private function clearExtractedFolder(): void
    {
        $extractPath = storage_path(self::TEMP_PATH);
        $files = glob($extractPath.'*');

        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
    }
}
