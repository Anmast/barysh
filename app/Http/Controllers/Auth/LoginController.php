<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/admin';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    protected function authenticated(Request $request, $user)
    {
        // Если передан redirect-параметр — идём туда
        if ($request->has('redirect') && $this->isValidRedirect($request->redirect)) {
            return redirect($request->redirect);
        }

        // Иначе по роли
        if (in_array($user->role, ['admin', 'editor', 'moderator'])) {
            return redirect('/admin');
        }

        return redirect()->intended('/');
    }

    protected function showLoginForm()
    {
        // Сохраняем intended если передан redirect
        if (request('redirect') && $this->isValidRedirect(request('redirect'))) {
            session()->put('url.intended', request('redirect'));
        }
        return view('auth.login');
    }

    private function isValidRedirect(string $url): bool
    {
        // Только локальные URL
        return str_starts_with($url, '/') || str_starts_with($url, config('app.url'));
    }
}
