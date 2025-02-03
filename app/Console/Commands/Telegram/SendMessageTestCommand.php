<?php

declare(strict_types=1);

namespace App\Console\Commands\Telegram;

use App\Services\NotifierService;
use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputOption;
use Throwable;

final class SendMessageTestCommand extends Command
{
    protected $name = 'telegram:test:send';

    protected $description = 'Отправка нового сообщение в телеграм';

    public function __construct(
        private readonly NotifierService $notificationService,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->info('Отправка сообщения...');

        $message = $this->option('message');
        empty($message) && $message = 'Тестовое сообщение';

        try {
            $this->notificationService->notify($message);

            $this->info('Отправка завершена успешно');

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->info($e->getTraceAsString());
            $this->error("Ошибка при отправке в Telegram: {$e->getMessage()}");

            return self::FAILURE;
        }
    }

    protected function getOptions(): array
    {
        return [
            ['message', null, InputOption::VALUE_OPTIONAL, 'Сообщение', false],
        ];
    }
}
