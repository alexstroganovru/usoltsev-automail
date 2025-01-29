<?php

declare(strict_types=1);

namespace App\Services;

use App\DTO\ProviderData;
use App\Models\Provider;
use Illuminate\Mail\Message as BaseMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;
use Webklex\IMAP\Facades\Client;
use Webklex\PHPIMAP\Message;

final readonly class MailService
{
    private const PATTERN_EMAIL_SUBJECT = 'Прайс-лист от %s';

    private const PATTERN_PATH = 'app/private/temp/%s';

    private const DATE_FORMAT = 'd.m.Y H:i';

    private const PATTERN_ERROR = 'Ошибка при проверке почты: %s';

    private const PATTERN_NOTY_ABOUT_NEW_FILE = 'Получен новый файл %s от %s';

    private const PATTERN_NOTY_ABOUT_PRICE_LIST_CREATED = 'Сгенерирован новый прайс-лист: /storage/%s';

    public function __construct(
        private FileService $fileService,
        private NotifierService $notifier,
    ) {}

    public static function sendEmail(array|string $targetEmail, string $filePath): void
    {
        Mail::send([], [], static function (BaseMessage $message) use ($filePath, $targetEmail): void {
            if (is_string($targetEmail)) {
                $targetEmail = explode(',', $targetEmail);
            }

            foreach ($targetEmail as $toEmail) {
                $message->to($toEmail)
                    ->subject(sprintf(self::PATTERN_EMAIL_SUBJECT, now()->format(self::DATE_FORMAT)))
                    ->attach($filePath);
            }
        });
    }

    public function checkNewEmails(): void
    {
        try {
            $client = Client::account();
            $client->connect();

            $folder = $client->getFolder('INBOX');
            $messages = $folder->messages()->unseen()->get();

            foreach ($messages as $message) {
                $result = $this->processEmail($message);
                $result && $message->peek();
            }
        } catch (Throwable $e) {
            $textError = sprintf(self::PATTERN_ERROR, $e->getMessage());

            Log::error($textError);
            $this->notifier->notify($textError);

            throw $e;
        }
    }

    private function processEmail(Message $message): bool
    {
        $email = $message->from[0]->mail;
        $provider = $this->provider($email);

        if (! $provider) {
            return false;
        }

        foreach ($message->getAttachments() as $attachment) {
            $filePath = storage_path(sprintf(self::PATTERN_PATH, $attachment->getName()));
            $attachment->save($filePath);

            $this->notifier->notify(sprintf(self::PATTERN_NOTY_ABOUT_NEW_FILE, $attachment->getName(), $email));

            $processedFile = $this->fileService->process($filePath, $provider->config);

            $this->notifier->notify(
                sprintf(self::PATTERN_NOTY_ABOUT_PRICE_LIST_CREATED, basename($processedFile))
            );

            self::sendEmail($provider->targetEmail, $processedFile);
        }

        return true;
    }

    private function provider(string $email): ?ProviderData
    {
        $provider = Provider::query()->where(Provider::FIELD_EMAIL, $email)->first();

        if ($provider === null) {
            return null;
        }

        return ProviderData::fromModel($provider);
    }
}
