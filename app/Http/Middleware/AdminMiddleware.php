<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next, string $role = 'editor')
    {
        $user = auth()->user();

        if (!$user || !$user->is_active) {
            return redirect()->route('login');
        }

        // Обычные пользователи (role=user) — не имеют доступа в админку
        if ($user->isRegularUser()) {
            abort(403, 'Недостаточно прав для доступа в панель управления');
        }

        $allowed = match($role) {
            'admin'     => $user->isAdmin(),
            'editor'    => $user->isEditor(),
            'moderator' => $user->isModerator(),
            default     => false,
        };

        if (!$allowed) {
            abort(403, 'Недостаточно прав');
        }

        // Проверяем доступ к конкретному разделу
        if (!$user->isAdmin()) {
            $section = $request->segment(2); // admin/news → news
            $method  = $request->method();

            if ($section && $section !== 'dashboard') {
                $action = match(true) {
                    in_array($method, ['POST'])          => 'can_create',
                    in_array($method, ['PUT', 'PATCH'])  => 'can_edit',
                    in_array($method, ['DELETE'])        => 'can_delete',
                    default                              => 'can_view',
                };

                if (!$user->canAccess($section, $action)) {
                    abort(403, 'У вас нет доступа к этому разделу');
                }
            }
        }

        return $next($request);
    }
}
