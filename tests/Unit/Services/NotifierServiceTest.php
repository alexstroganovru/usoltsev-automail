<?php

declare(strict_types=1);

use App\Exceptions\NotifierNotSendNotify;
use App\Services\NotifierService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

beforeEach(function (): void {
    Http::fake();

    $this->botToken = now()->timestamp.':'.Str::random();
    $this->chatId = 'chatId';

    $this->notifier = new NotifierService(botToken: $this->botToken, chatId: $this->chatId);
});

test('it sends notification to telegram', function (): void {
    Http::fake([NotifierService::BASE_URL.'*' => Http::response(['ok' => true])]);

    $message = 'Test message';
    $this->notifier->notify($message);

    Http::assertSent(function ($request) use ($message) {
        return $request->url() === NotifierService::BASE_URL.$this->botToken.'/sendMessage' &&
            $request['chat_id'] === $this->chatId && $request['text'] === $message;
    });
});

test('it throws exception on telegram api error', function (): void {
    Http::fake([NotifierService::BASE_URL.'*' => Http::response(['ok' => false], Response::HTTP_BAD_REQUEST)]);

    $message = 'Test message';
    $this->notifier->notify($message);
})
    ->throws(NotifierNotSendNotify::class);
