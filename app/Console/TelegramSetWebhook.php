<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class TelegramSetWebhook extends Command
{
    protected $signature   = 'telegram:set-webhook';
    protected $description = 'Зарегистрировать webhook для Telegram-бота';

    public function handle(): void
    {
        $token  = config('services.telegram.token');
        $secret = config('services.telegram.bot_secret');

        if (!$token) {
            $this->error('TELEGRAM_BOT_TOKEN не задан в .env');
            return;
        }

        $webhookUrl = config('app.url') . '/auth/telegram/bot';

        $response = Http::post(
            "https://api.telegram.org/bot{$token}/setWebhook",
            [
                'url'          => $webhookUrl,
                'secret_token' => $secret,
                // Принимаем только message (чтобы не шумел лишний трафик)
                'allowed_updates' => ['message'],
            ]
        );

        if ($response->json('ok')) {
            $this->info('✓ Webhook установлен: ' . $webhookUrl);
        } else {
            $this->error('Ошибка: ' . $response->body());
        }
    }
}
