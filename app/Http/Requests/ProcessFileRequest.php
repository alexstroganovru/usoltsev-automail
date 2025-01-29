<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class ProcessFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv,zip', 'max:10240'],
            'target_email' => ['required', 'email'],
            'config' => ['required', 'array'],
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'Необходимо выбрать файл',
            'file.mimes' => 'Поддерживаются только файлы форматов: XLSX, XLS, CSV, ZIP',
            'file.max' => 'Размер файла не должен превышать 10 МБ',

            'target_email.required' => 'Необходимо указать email получателя',
            'target_email.email' => 'Указан некорректный email',

            'config.required' => 'Необходимо указать настройки таблицы',
            'config.array' => 'Настройки таблицы должен массивом',
        ];
    }
}
