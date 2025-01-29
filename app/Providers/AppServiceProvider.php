<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\NotifierService;
use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            NotifierService::class,
            fn () => new NotifierService(
                botToken: config('services.telegram.bot_token'),
                chatId: config('services.telegram.chat_id')
            )
        );
    }

    public function boot(): void {}
}
