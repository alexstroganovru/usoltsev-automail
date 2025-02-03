<?php

declare(strict_types=1);

namespace App\Console\Commands\Email;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Throwable;
use Webklex\IMAP\Facades\Client;
use Webklex\PHPIMAP\Message;
use Webklex\PHPIMAP\Support\MessageCollection;

final class CheckEmailsTestCommand extends Command
{
    protected $signature = 'mail:test:check';

    protected $description = 'Проверка тестовых новых писем';

    public function handle(): int
    {
        $this->info('Начало проверки почты...');

        try {
            $this->checkNewEmailList();

            $this->info('Проверка завершена успешно');

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->info($e->getTraceAsString());
            $this->error("Ошибка при проверке почты: {$e->getMessage()}");

            return self::FAILURE;
        }
    }

    private function checkNewEmailList(): void
    {
        foreach ($this->getEmailListInProvider() as $message) {
            $this->processEmail($message);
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
        dump([
            'uid' => $message->getUid(),

            'sender' => $message->getFrom()[0],
            'date' => Carbon::parse($message->date[0])->format('d.m.Y H:i:s'),

            'subject' => $message->subject[0],
            'text' => $message->getTextBody(),
        ]);
    }
}
