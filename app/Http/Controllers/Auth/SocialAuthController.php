<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    private const SOCIALITE_PROVIDERS = ['google', 'yandex', 'mailru'];

    // ── Socialite OAuth (Google, Яндекс, Mail.ru) ─────────────

    public function redirect(string $provider)
    {
        abort_unless(in_array($provider, self::SOCIALITE_PROVIDERS), 404);
        return Socialite::driver($provider)->redirect();
    }

    public function callback(string $provider, Request $request)
    {
        abort_unless(in_array($provider, self::SOCIALITE_PROVIDERS), 404);

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Exception $e) {
            return redirect('/login')->with('error',
                'Не удалось авторизоваться через ' . $this->providerLabel($provider) . '. Попробуйте ещё раз.');
        }

        $user = $this->findOrCreateUser([
            'provider'    => $provider,
            'provider_id' => $socialUser->getId(),
            'name'        => $socialUser->getName() ?: $socialUser->getNickname() ?: 'Пользователь',
            'email'       => $socialUser->getEmail(),
            'avatar'      => $socialUser->getAvatar(),
        ]);

        Auth::login($user, true);
        return $this->redirectAfterLogin($user);
    }

    // ── Telegram Login Widget (fallback для десктопа) ──────────

    public function telegramCallback(Request $request)
    {
        // Если нет параметров — это редирект через deep link, ждём бота
        if (!$request->has('hash') && !$request->has('id')) {
            return $this->telegramDeepLinkInit($request);
        }

        // Классический виджет — проверяем hash
        $data = $request->only(['id','first_name','last_name','username','photo_url','auth_date','hash']);

        if (empty($data['hash']) || empty($data['id'])) {
            return redirect('/login')->with('error', 'Неверные данные от Telegram.');
        }

        if (!$this->verifyTelegramHash($data)) {
            return redirect('/login')->with('error', 'Ошибка верификации Telegram. Попробуйте ещё раз.');
        }

        if (time() - (int)$data['auth_date'] > 600) {
            return redirect('/login')->with('error', 'Ссылка устарела. Попробуйте снова.');
        }

        return $this->loginViaTelegram($data);
    }

    // ── Telegram Deep Link (открывает приложение) ──────────────

    /**
     * Шаг 1: генерируем state-токен, редиректим в Telegram-приложение
     */
    public function telegramDeepLinkInit(Request $request)
    {
        $botUsername = config('services.telegram.bot_username');

        if (!$botUsername) {
            return redirect('/login')->with('error', 'Telegram-авторизация временно недоступна.');
        }

        // Генерируем уникальный токен
        $token = Str::random(32);

        // Сохраняем в кеш на 10 минут
        Cache::put('tg_auth_' . $token, [
            'status'      => 'pending',
            'redirect_to' => $request->get('redirect', '/'),
            'created_at'  => now()->timestamp,
        ], 600);

        // Сохраняем токен в сессии — для последующей проверки
        session(['tg_auth_token' => $token]);

        // Ссылка открывает Telegram-приложение
        $deepLink = "https://t.me/{$botUsername}?start=auth_{$token}";

        return view('auth.telegram_waiting', compact('deepLink', 'token'));
    }

    /**
     * Шаг 2: страница ожидания — JS периодически опрашивает статус
     */
    public function telegramWaitStatus(Request $request)
    {
        $token = $request->get('token');

        if (!$token) {
            return response()->json(['status' => 'error']);
        }

        $data = Cache::get('tg_auth_' . $token);

        if (!$data) {
            return response()->json(['status' => 'expired']);
        }

        if ($data['status'] === 'confirmed') {
            // Авторизуем пользователя
            $user = User::find($data['user_id']);
            if ($user) {
                Auth::login($user, true);
                Cache::forget('tg_auth_' . $token);
                return response()->json([
                    'status'   => 'ok',
                    'redirect' => $data['redirect_to'] ?? '/',
                ]);
            }
        }

        return response()->json(['status' => $data['status']]);
    }

    /**
     * Шаг 3: Telegram-бот присылает данные сюда (webhook от бота)
     * POST /auth/telegram/bot  — вызывается нашим ботом
     */
    public function telegramBotWebhook(Request $request)
    {
        // Telegram шлёт секрет в заголовке X-Telegram-Bot-Api-Secret-Token
        $secret = $request->header('X-Telegram-Bot-Api-Secret-Token');
        if ($secret !== config('services.telegram.bot_secret')) {
            return response()->json(['ok' => false], 403);
        }

        $update = $request->json()->all();

        // Обрабатываем только /start auth_ТОКЕН
        $text     = $update['message']['text'] ?? '';
        $tgUser   = $update['message']['from'] ?? null;
        $chatId   = $update['message']['chat']['id'] ?? null;

        if (!$tgUser || !str_starts_with($text, '/start auth_')) {
            return response()->json(['ok' => true]);
        }

        $token = substr($text, strlen('/start auth_'));
        $data  = Cache::get('tg_auth_' . $token);

        if (!$data || $data['status'] !== 'pending') {
            $this->sendTelegramMessage($chatId, '❌ Ссылка устарела или недействительна. Попробуйте снова.');
            return response()->json(['ok' => true]);
        }

        $name = trim(($tgUser['first_name'] ?? '') . ' ' . ($tgUser['last_name'] ?? ''));
        if (!$name) $name = $tgUser['username'] ?? 'Telegram пользователь';

        $user = $this->findOrCreateUser([
            'provider'    => 'telegram',
            'provider_id' => (string) $tgUser['id'],
            'name'        => $name,
            'email'       => null,
            'avatar'      => null,
        ]);

        // Обновляем кеш — помечаем как подтверждённый
        Cache::put('tg_auth_' . $token, [
            'status'      => 'confirmed',
            'user_id'     => $user->id,
            'redirect_to' => $data['redirect_to'],
        ], 300);

        $this->sendTelegramMessage($chatId,
            "✅ Вы успешно вошли на сайт Барыш Online!\n\nВернитесь в браузер — страница обновится автоматически.");

        return response()->json(['ok' => true]);
    }

    private function sendTelegramMessage(int $chatId, string $text): void
    {
        $token = config('services.telegram.token');
        if (!$token) return;

        try {
            \Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text'    => $text,
            ]);
        } catch (\Exception $e) {
            // silent fail
        }
    }

    // ── Общие методы ───────────────────────────────────────────

    private function loginViaTelegram(array $data): \Illuminate\Http\RedirectResponse
    {
        $name = trim(($data['first_name'] ?? '') . ' ' . ($data['last_name'] ?? ''));
        if (!$name) $name = $data['username'] ?? 'Telegram пользователь';

        $user = $this->findOrCreateUser([
            'provider'    => 'telegram',
            'provider_id' => (string) $data['id'],
            'name'        => $name,
            'email'       => null,
            'avatar'      => $data['photo_url'] ?? null,
        ]);

        Auth::login($user, true);
        return $this->redirectAfterLogin($user);
    }

    private function findOrCreateUser(array $data): User
    {
        $user = User::where('provider', $data['provider'])
                    ->where('provider_id', $data['provider_id'])
                    ->first();

        if ($user) {
            $updates = ['name' => $data['name'] ?: $user->name];
            if ($data['avatar']) $updates['avatar'] = $data['avatar'];
            $user->update($updates);
            return $user;
        }

        if ($data['email']) {
            $user = User::where('email', $data['email'])->first();
            if ($user) {
                $user->update([
                    'provider'    => $data['provider'],
                    'provider_id' => $data['provider_id'],
                    'avatar'      => $data['avatar'] ?? $user->avatar,
                ]);
                return $user;
            }
        }

        return User::create([
            'name'        => $data['name'],
            'email'       => $data['email'],
            'provider'    => $data['provider'],
            'provider_id' => $data['provider_id'],
            'avatar'      => $data['avatar'],
            'role'        => 'user',
            'is_active'   => true,
            'password'    => Hash::make(Str::random(32)),
        ]);
    }

    private function redirectAfterLogin(User $user): \Illuminate\Http\RedirectResponse
    {
        if (in_array($user->role, ['admin', 'editor', 'moderator'])) {
            return redirect()->intended('/admin');
        }
        return redirect()->intended('/');
    }

    private function verifyTelegramHash(array $data): bool
    {
        $botToken = config('services.telegram.token');
        if (!$botToken) return false;

        $hash = $data['hash'];
        unset($data['hash']);

        $data = array_filter($data, fn($v) => $v !== null && $v !== '');

        ksort($data);
        $checkString = implode("\n", array_map(
            fn($k, $v) => "$k=$v",
            array_keys($data),
            array_values($data)
        ));

        $secretKey    = hash('sha256', $botToken, true);
        $expectedHash = hash_hmac('sha256', $checkString, $secretKey);

        return hash_equals($expectedHash, $hash);
    }

    private function providerLabel(string $provider): string
    {
        return match($provider) {
            'google'   => 'Google',
            'yandex'   => 'Яндекс',
            'mailru'   => 'Mail.ru',
            'telegram' => 'Telegram',
            default    => $provider,
        };
    }
}
