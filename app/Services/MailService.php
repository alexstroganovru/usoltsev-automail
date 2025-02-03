<?php

declare(strict_types=1);

namespace App\Services;

use App\DTO\ProviderData;
use App\Models\Provider;
use Carbon\Carbon;
use Illuminate\Mail\Message as BaseMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;
use Webklex\IMAP\Facades\Client;
use Webklex\PHPIMAP\Message;
use Webklex\PHPIMAP\Support\AttachmentCollection;
use Webklex\PHPIMAP\Support\MessageCollection;

final readonly class MailService
{
    private const PATTERN_EMAIL_SUBJECT = 'Прайс-лист от %s';

    private const PRIVATE_TEMP_PATH = 'app/private/temp/';

    private const DATE_FORMAT = 'd.m.Y H:i';

    private const PATTERN_ERROR = 'Ошибка при проверке почты: %s';

    private const PATTERN_NOTY_ABOUT_PROVIDER_HAS_NOT_FILES = 'Вложений не было от %s';

    private const PATTERN_NOTY_ABOUT_NEW_FILE = 'Получен новый файл %s от %s';

    private const PATTERN_NOTY_ABOUT_PRICE_LIST_CREATED = 'Сгенерирован новый прайс-лист: /storage/public/%s';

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

    public function checkNewEmailList(): void
    {
        try {
            foreach ($this->getEmailListInProvider() as $message) {
                $this->processEmail($message);
            }
        } catch (Throwable $e) {
            $textError = sprintf(self::PATTERN_ERROR, $e->getMessage());

            Log::error($textError);
            $this->notifier->notify($textError);

            throw $e;
        }
    }

    private function getEmailListInProvider(): ?MessageCollection
    {
        $client = Client::account();
        $client->connect();

        $folder = $client->getFolder('INBOX');

        return $folder?->messages()->unseen()->get();
    }

    private function processEmail(Message $message): void
    {
        $provider = Provider::query()->where(Provider::FIELD_EMAIL, $message->from[0]->mail)->first();

        if ($provider === null || $provider->emailList()->where('uid', $message->getUid())->exists()) {
            return;
        }

        if ($this->processEmailAttachmentList(ProviderData::fromModel($provider), $message->getAttachments())) {
            $provider->emailList()->create([
                'uid' => $message->getUid(),
                'subject' => $message->getSubject()[0],
                'sending_at' => Carbon::parse($message->getDate()[0])->format(self::DATE_FORMAT),
            ]);

            $message->peek();
        }
    }

    private function processEmailAttachmentList(ProviderData $provider, AttachmentCollection $attachments): bool
    {
        if (count($attachments) === 0) {
            $this->notifier->notify(sprintf(self::PATTERN_NOTY_ABOUT_PROVIDER_HAS_NOT_FILES, $provider->email));
            return false;
        }

        foreach ($attachments as $attachment) {
            $this->notifier->notify(sprintf(self::PATTERN_NOTY_ABOUT_NEW_FILE, $attachment->getName(), $provider->email));

            $dirFile = storage_path(self::PRIVATE_TEMP_PATH);
            $pathFile = $dirFile.$attachment->getName();

            $attachment->save($dirFile);

            $processedFile = $this->fileService->process($pathFile, $provider->config);

            $this->notifier->notify(sprintf(self::PATTERN_NOTY_ABOUT_PRICE_LIST_CREATED, basename($processedFile)));

            self::sendEmail($provider->targetEmail, $processedFile);
        }

        return true;
    }
}
