<?php

declare(strict_types=1);

namespace App\Console\Commands\Email;

use App\Services\MailService;
use Illuminate\Console\Command;
use Throwable;
use Webklex\IMAP\Facades\Client;

final class CheckEmailsCommand extends Command
{
    protected $signature = 'mail:test:check';

    protected $description = 'Проверка новых писем';

    public function __construct(
        private readonly MailService $mailService
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->info('Начало проверки почты...');

        try {
            $client = Client::account();
            $client->connect();

            $folder = $client->getFolder('INBOX');
            $messages = $folder->messages()->unseen()->get();

            foreach ($messages as $message) {
                dump($message);
            }

            $this->info('Проверка завершена успешно');

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->info($e->getTraceAsString());
            $this->error("Ошибка при проверке почты: {$e->getMessage()}");

            return self::FAILURE;
        }
    }
}
