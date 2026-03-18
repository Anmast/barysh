<?php
// ============================================================
// app/Http/Controllers/Auth/RegisterController.php  (ЗАМЕНИТЬ)
// ============================================================

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100|min:2',
            'email'    => 'required|email|max:150|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required'      => 'Укажите ваше имя',
            'name.min'           => 'Имя должно быть не короче 2 символов',
            'email.required'     => 'Укажите email',
            'email.email'        => 'Некорректный email',
            'email.unique'       => 'Этот email уже зарегистрирован',
            'password.required'  => 'Придумайте пароль',
            'password.confirmed' => 'Пароли не совпадают',
            'password.min'       => 'Пароль должен быть не короче 8 символов',
        ]);

        $user = User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => 'user',
            'is_active' => true,
        ]);

        Auth::login($user);

        // Редирект после регистрации
        $redirect = request('redirect');
        if ($redirect && str_starts_with($redirect, '/')) {
            return redirect($redirect)->with('success', 'Добро пожаловать, ' . $user->name . '!');
        }

        return redirect('/')->with('success', 'Добро пожаловать, ' . $user->name . '! Регистрация прошла успешно.');
    }
}
