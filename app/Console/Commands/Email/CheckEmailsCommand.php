<?php

declare(strict_types=1);

namespace App\Console\Commands\Email;

use App\Services\MailService;
use Illuminate\Console\Command;
use Throwable;

final class CheckEmailsCommand extends Command
{
    protected $signature = 'mail:check';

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
            $this->mailService->checkNewEmailList();

            $this->info('Проверка завершена успешно');

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->info($e->getTraceAsString());
            $this->error("Ошибка при проверке почты: {$e->getMessage()}");

            return self::FAILURE;
        }
    }
}
