<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\DTO\FileUploadData;
use App\Http\Requests\ProcessFileRequest;
use App\Jobs\ProcessPriceListJob;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

final class FileProcessingWebController extends WebController
{
    public function show(): View
    {
        return view('file-processing.upload-form');
    }

    public function process(ProcessFileRequest $request): Response
    {
        try {
            ProcessPriceListJob::dispatch(FileUploadData::fromRequest($request));

            return response()->json([], Response::HTTP_NO_CONTENT);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], Response::HTTP_UNPROCESSABLE_ENTITY);
        }
    }
}
