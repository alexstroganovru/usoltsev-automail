<?php

declare(strict_types=1);

namespace App\Console\Commands\Email;

use App\Services\MailService;
use Illuminate\Console\Command;
use Throwable;

final class SendEmailTestCommand extends Command
{
    protected $signature = 'mail:test:send';

    protected $description = 'Отправка нового тест письма с прайс-листом';

    public function handle(): int
    {
        $this->info('Отправка почты...');

        try {
            MailService::sendEmail('sano45russia@gmail.com', storage_path('app/priceList.small.xlsx'));

            $this->info('Отправка завершена успешно');

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->info($e->getTraceAsString());
            $this->error("Ошибка при отправке почты: {$e->getMessage()}");

            return self::FAILURE;
        }
    }
}
