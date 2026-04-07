<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Контроллер для файловых ответов.
 * Проверяет что Scramble корректно обрабатывает stream/binary.
 */
class FileController
{
    /** Скачать файл. Возвращает BinaryFileResponse. */
    public function download(string $filename): BinaryFileResponse
    {
        return response()->download(
            storage_path("app/{$filename}"),
            $filename,
        );
    }

    /** Стримить CSV. Возвращает StreamedResponse. */
    public function exportCsv(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            echo "id,name,email\n";
            echo "1,John,john@example.com\n";
        }, 'export.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    /** Получить текстовый контент. Обычный Response. */
    public function raw(): Response
    {
        return response('Hello, World!', 200, [
            'Content-Type' => 'text/plain',
        ]);
    }
}
