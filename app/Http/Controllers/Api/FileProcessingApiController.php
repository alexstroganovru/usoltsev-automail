<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\DTO\FileUploadData;
use App\Http\Requests\ProcessFileRequest;
use App\Jobs\ProcessPriceListJob;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

final class FileProcessingApiController extends ApiController
{
    public function process(ProcessFileRequest $request): JsonResponse
    {
        try {
            ProcessPriceListJob::dispatch(FileUploadData::fromRequest($request));

            return response()->json([
                'message' => 'Файл принят в обработку',
                'status' => 'processing',
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'status' => 'error',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }
    }
}
