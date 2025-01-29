<?php

declare(strict_types=1);

namespace App\DTO;

use App\Http\Requests\ProcessFileRequest;
use App\Services\FileService;

final readonly class FileUploadData
{
    public function __construct(
        public string $filePath,

        public string $targetEmail,
        public SpreadsheetConfig $config,
    ) {}

    public static function fromRequest(ProcessFileRequest $request): self
    {
        return new self(
            filePath: $request->file('file')?->store('uploads', FileService::STORAGE_DISK),

            targetEmail: $request->get('target_email'),
            config: SpreadsheetConfig::from($request->get('config', [])),
        );
    }
}
