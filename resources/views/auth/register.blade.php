<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Регистрация — Барыш Online</title>
<link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@400;700;900&family=Raleway:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  :root {
    --ink: #1a1a2e; --paper: #f5f0e8; --accent: #d4622a;
    --muted: #8a8070; --border: #e0d8cc; --card: #fffdf8;
  }
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    background: var(--ink);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Raleway', sans-serif;
    padding: 24px 16px;
  }
  .auth-box {
    background: var(--card);
    border-radius: 12px;
    padding: 40px 48px;
    width: 100%;
    max-width: 460px;
    box-shadow: 0 24px 64px rgba(0,0,0,0.3);
  }
  .auth-logo {
    font-family: 'Unbounded', sans-serif; font-weight: 900; font-size: 1.3rem;
    letter-spacing: -0.02em; color: var(--ink); text-decoration: none;
    display: flex; align-items: baseline; gap: 6px; margin-bottom: 6px;
  }
  .auth-logo span { font-size: 0.5rem; font-weight: 400; color: var(--muted); letter-spacing: 0.15em; text-transform: uppercase; font-family: 'Raleway', sans-serif; }
  .auth-subtitle { font-size: 0.82rem; color: var(--muted); margin-bottom: 28px; }
  .form-group { margin-bottom: 18px; }
  .form-label { display: block; font-size: 0.73rem; font-weight: 500; color: var(--muted); letter-spacing: 0.08em; text-transform: uppercase; margin-bottom: 7px; }
  .form-input {
    width: 100%; padding: 11px 14px; border: 1.5px solid var(--border);
    border-radius: 6px; background: var(--paper); font-family: 'Raleway', sans-serif;
    font-size: 0.92rem; color: var(--ink); transition: border-color 0.2s;
  }
  .form-input:focus { outline: none; border-color: var(--accent); }
  .form-input.is-invalid { border-color: #dc3545; }
  .invalid-feedback { font-size: 0.72rem; color: #dc3545; margin-top: 5px; }
  .btn-submit {
    width: 100%; padding: 13px; background: var(--ink); color: var(--paper);
    border: none; border-radius: 6px; font-family: 'Raleway', sans-serif;
    font-size: 0.88rem; font-weight: 500; letter-spacing: 0.06em;
    cursor: pointer; transition: background 0.2s; margin-top: 6px;
  }
  .btn-submit:hover { background: var(--accent); }

  /* Разделитель */
  .divider {
    display: flex; align-items: center; gap: 12px;
    margin: 24px 0; font-size: 0.75rem; color: var(--muted);
  }
  .divider::before, .divider::after {
    content: ''; flex: 1; height: 1px; background: var(--border);
  }

  /* OAuth кнопки */
  .oauth-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 4px; }
  .oauth-btn {
    display: flex; align-items: center; justify-content: center; gap: 8px;
    padding: 10px 14px; border: 1.5px solid var(--border); border-radius: 6px;
    text-decoration: none; font-size: 0.8rem; font-weight: 500; color: var(--ink);
    transition: border-color 0.2s, background 0.2s; background: var(--paper);
  }
  .oauth-btn:hover { border-color: var(--accent); background: #fff; }
  .oauth-btn svg { width: 18px; height: 18px; flex-shrink: 0; }
  .oauth-tg { grid-column: span 2; background: #e8f4fd; border-color: #b3d9f5; color: #0088cc; }
  .oauth-tg:hover { background: #d0eaf8; border-color: #0088cc; }

  .auth-links { text-align: center; margin-top: 24px; font-size: 0.8rem; color: var(--muted); }
  .auth-links a { color: var(--accent); text-decoration: none; }
  .auth-links a:hover { text-decoration: underline; }

  @media (max-width: 480px) {
    .auth-box { padding: 32px 24px; }
    .oauth-grid { grid-template-columns: 1fr; }
    .oauth-tg { grid-column: span 1; }
  }
</style>
</head>
<body>

<div class="auth-box">
  <a href="/" class="auth-logo">БАРЫШ <span>online</span></a>
  <p class="auth-subtitle">Создайте аккаунт — это бесплатно</p>

  @if($errors->any())
    <div style="background:#f8d7da; color:#721c24; padding:12px 16px; border-radius:6px; font-size:0.82rem; margin-bottom:20px;">
      <ul style="padding-left:16px; margin:0;">
        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
      </ul>
    </div>
  @endif

  {{-- OAuth --}}
  <div class="oauth-grid">
    <a href="/auth/google" class="oauth-btn">
      <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
      </svg>
      Google
    </a>
    <a href="/auth/yandex" class="oauth-btn">
      <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0z" fill="#FC3F1D"/>
        <path d="M13.32 7.3h-.924c-1.4 0-2.14.672-2.14 1.764 0 1.232.56 1.848 1.708 2.632L13.04 12.7l-2.156 3.052H9.076l1.988-2.828c-1.428-.98-2.24-1.96-2.24-3.584C8.824 7.384 10.168 6 13.04 6H15v10h-1.68V7.3z" fill="#fff"/>
      </svg>
      Яндекс
    </a>
    <a href="/auth/mailru" class="oauth-btn">
      <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0z" fill="#005FF9"/>
        <path d="M12 7a5 5 0 100 10A5 5 0 0012 7zm0 8a3 3 0 110-6 3 3 0 010 6z" fill="#fff"/>
        <path d="M17 6.5a1.5 1.5 0 100 3 1.5 1.5 0 000-3z" fill="#fff"/>
      </svg>
      Mail.ru
    </a>

    {{-- Telegram — deep link --}}
    <a href="/auth/telegram{{ request('redirect') ? '?redirect='.urlencode(request('redirect')) : '' }}"
      class="oauth-btn oauth-tg" style="grid-column: span 2; display:flex; align-items:center; justify-content:center; gap:10px;">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="#0088cc"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.447 1.394c-.16.16-.295.295-.605.295l.213-3.053 5.56-5.023c.242-.213-.054-.333-.373-.12l-6.871 4.326-2.962-.924c-.643-.204-.657-.643.136-.953l11.57-4.461c.537-.194 1.006.131.833.941z"/></svg>
      Зарегистрироваться через Telegram
    </a>
  </div>

  <div class="divider">или регистрация по email</div>

  <form method="POST" action="/register{{ request('redirect') ? '?redirect='.urlencode(request('redirect')) : '' }}">
    @csrf

    <div class="form-group">
      <label class="form-label" for="name">Ваше имя</label>
      <input type="text" id="name" name="name" class="form-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
        value="{{ old('name') }}" required autofocus placeholder="Иван Иванов">
      @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
      <label class="form-label" for="email">Email</label>
      <input type="email" id="email" name="email" class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
        value="{{ old('email') }}" required placeholder="you@example.com">
      @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
      <label class="form-label" for="password">Пароль</label>
      <input type="password" id="password" name="password" class="form-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
        required placeholder="Не менее 8 символов">
      @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group" style="margin-bottom:0;">
      <label class="form-label" for="password_confirmation">Повторите пароль</label>
      <input type="password" id="password_confirmation" name="password_confirmation"
        class="form-input" required placeholder="Повторите пароль">
    </div>

    <button type="submit" class="btn-submit">Зарегистрироваться →</button>
  </form>

  <div class="auth-links">
    Уже есть аккаунт? <a href="/login">Войти</a>
    &nbsp;·&nbsp;
    <a href="/">← На сайт</a>
  </div>
</div>

</body>
</html>
