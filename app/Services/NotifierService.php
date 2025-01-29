<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\NotifierNotSendNotify;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

final class NotifierService
{
    public const BASE_URL = 'https://api.telegram.org/bot';

    private const PATTERN_URL = '%s%s/%s';

    private const PATTERN_ERROR = 'Ошибка отправки уведомления в Telegram: %s';

    public function __construct(
        private readonly string $botToken,
        private readonly string $chatId
    ) {}

    public function notify(string $message): void
    {
        $response = $this->sendMessageRequest($message);

        if (! $response->successful()) {
            throw new NotifierNotSendNotify(sprintf(self::PATTERN_ERROR, $response->body()));
        }
    }

    private function sendMessageRequest(string $message): Response
    {
        return Http::post($this->generateUrlRequest(uri: 'sendMessage'), [
            'chat_id' => $this->chatId,
            'parse_mode' => 'HTML',
            'text' => $message,
        ]);
    }

    private function generateUrlRequest(string $uri): string
    {
        return sprintf(self::PATTERN_URL, self::BASE_URL, $this->botToken, $uri);
    }
}
