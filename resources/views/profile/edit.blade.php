@extends('layouts.app')
@section('title', 'Редактировать профиль')
@section('content')

<div style="padding-top:72px;">

  {{-- ШАПКА --}}
  <section style="padding:32px 64px; background:var(--ink); color:var(--paper);">
    <div style="display:flex; align-items:center; gap:16px;">
      <a href="/profile" style="color:rgba(255,255,255,0.5); text-decoration:none; font-size:0.82rem; transition:color 0.2s;"
        onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.5)'">← Назад</a>
      <h1 style="font-family:'Unbounded',sans-serif; font-size:1.1rem; font-weight:700;">Редактировать профиль</h1>
    </div>
  </section>

  <section style="padding:48px 64px; max-width:800px; margin:0 auto;">

    @if(session('success'))
      <div style="background:#d4edda; color:#155724; padding:14px 20px; border-radius:8px; margin-bottom:24px; font-size:0.85rem;">✓ {{ session('success') }}</div>
    @endif

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:24px; align-items:start;">

      {{-- Основные данные --}}
      <div style="background:var(--card); border:1px solid var(--border); border-radius:8px; padding:28px;">
        <h2 style="font-family:'Unbounded',sans-serif; font-size:0.82rem; font-weight:700; margin-bottom:24px; padding-bottom:16px; border-bottom:1px solid var(--border);">Личные данные</h2>

        <form action="/profile" method="POST" enctype="multipart/form-data">
          @csrf @method('PUT')

          @if($errors->any())
            <div style="background:#f8d7da; color:#721c24; padding:12px 16px; border-radius:6px; margin-bottom:20px; font-size:0.82rem;">
              @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
          @endif

          {{-- Аватар --}}
          <div style="margin-bottom:20px; display:flex; align-items:center; gap:16px;">
            <div>
              @if($user->avatar && str_starts_with($user->avatar, 'http'))
                <img src="{{ $user->avatar }}" id="avatar-preview" style="width:64px; height:64px; border-radius:50%; object-fit:cover; border:2px solid var(--border);">
              @elseif($user->avatar)
                <img src="/storage/{{ $user->avatar }}" id="avatar-preview" style="width:64px; height:64px; border-radius:50%; object-fit:cover; border:2px solid var(--border);">
              @else
                <div id="avatar-preview" style="width:64px; height:64px; border-radius:50%; background:var(--accent); display:flex; align-items:center; justify-content:center; font-family:'Unbounded',sans-serif; font-size:1.4rem; font-weight:700; color:#fff;">
                  {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
              @endif
            </div>
            <div>
              <label style="display:block; font-size:0.73rem; font-weight:500; color:var(--muted); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:6px;">Фото</label>
              <input type="file" name="avatar" accept="image/*" class="form-input" style="font-size:0.8rem; padding:6px 10px;"
                onchange="previewAvatar(this)">
              <div style="font-size:0.7rem; color:var(--muted); margin-top:4px;">JPG, PNG до 2 МБ</div>
            </div>
          </div>

          <div style="margin-bottom:18px;">
            <label style="display:block; font-size:0.73rem; font-weight:500; color:var(--muted); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:7px;">Имя *</label>
            <input type="text" name="name" class="form-input" required
              value="{{ old('name', $user->name) }}" placeholder="Иван Иванов">
          </div>

          <div style="margin-bottom:18px;">
            <label style="display:block; font-size:0.73rem; font-weight:500; color:var(--muted); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:7px;">Email</label>
            <input type="email" name="email" class="form-input"
              value="{{ old('email', $user->email) }}" placeholder="your@email.com">
            @if($user->hasOAuth() && !$user->email)
              <div style="font-size:0.7rem; color:var(--muted); margin-top:4px;">Добавьте email для получения уведомлений</div>
            @endif
          </div>

          <div style="margin-bottom:24px;">
            <label style="display:block; font-size:0.73rem; font-weight:500; color:var(--muted); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:7px;">Телефон</label>
            <input type="tel" name="phone" class="form-input"
              value="{{ old('phone', $user->phone ?? '') }}" placeholder="+7 (900) 000-00-00">
          </div>

          <button type="submit" style="width:100%; padding:12px; background:var(--ink); color:var(--paper); border:none; border-radius:6px; font-family:'Raleway',sans-serif; font-size:0.88rem; font-weight:500; cursor:pointer; transition:background 0.2s;"
            onmouseover="this.style.background='var(--accent)'" onmouseout="this.style.background='var(--ink)'">
            Сохранить
          </button>
        </form>
      </div>

      {{-- Смена пароля --}}
      <div style="background:var(--card); border:1px solid var(--border); border-radius:8px; padding:28px;">
        <h2 style="font-family:'Unbounded',sans-serif; font-size:0.82rem; font-weight:700; margin-bottom:24px; padding-bottom:16px; border-bottom:1px solid var(--border);">
          {{ $user->password ? 'Сменить пароль' : 'Установить пароль' }}
        </h2>

        <form action="/profile/password" method="POST">
          @csrf @method('PUT')

          @if($errors->has('current_password'))
            <div style="background:#f8d7da; color:#721c24; padding:12px 16px; border-radius:6px; margin-bottom:20px; font-size:0.82rem;">
              {{ $errors->first('current_password') }}
            </div>
          @endif

          @if($user->password && !$user->hasOAuth())
            <div style="margin-bottom:18px;">
              <label style="display:block; font-size:0.73rem; font-weight:500; color:var(--muted); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:7px;">Текущий пароль</label>
              <input type="password" name="current_password" class="form-input" placeholder="••••••••">
            </div>
          @endif

          <div style="margin-bottom:18px;">
            <label style="display:block; font-size:0.73rem; font-weight:500; color:var(--muted); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:7px;">Новый пароль</label>
            <input type="password" name="new_password" class="form-input" placeholder="Не менее 8 символов">
          </div>

          <div style="margin-bottom:24px;">
            <label style="display:block; font-size:0.73rem; font-weight:500; color:var(--muted); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:7px;">Повторите пароль</label>
            <input type="password" name="new_password_confirmation" class="form-input" placeholder="Повторите пароль">
          </div>

          <button type="submit" style="width:100%; padding:12px; background:var(--ink); color:var(--paper); border:none; border-radius:6px; font-family:'Raleway',sans-serif; font-size:0.88rem; font-weight:500; cursor:pointer; transition:background 0.2s;"
            onmouseover="this.style.background='var(--accent)'" onmouseout="this.style.background='var(--ink)'">
            {{ $user->password ? 'Сменить пароль' : 'Установить пароль' }}
          </button>
        </form>

        {{-- Привязанные соцсети --}}
        @if($user->provider)
          <div style="margin-top:24px; padding-top:20px; border-top:1px solid var(--border);">
            <div style="font-size:0.73rem; font-weight:500; color:var(--muted); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:12px;">Привязан аккаунт</div>
            <div style="display:flex; align-items:center; gap:10px; padding:12px 16px; background:var(--paper); border-radius:6px; font-size:0.82rem;">
              {{ match($user->provider) { 'google'=>'🔵', 'yandex'=>'🔴', 'mailru'=>'🔷', 'telegram'=>'✈️', default=>'🔗' } }}
              {{ match($user->provider) { 'google'=>'Google', 'yandex'=>'Яндекс', 'mailru'=>'Mail.ru', 'telegram'=>'Telegram', default=>$user->provider } }}
            </div>
          </div>
        @endif
      </div>

    </div>
  </section>
</div>

<script>
function previewAvatar(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => {
      const p = document.getElementById('avatar-preview');
      if (p.tagName === 'IMG') {
        p.src = e.target.result;
      } else {
        const img = document.createElement('img');
        img.id = 'avatar-preview';
        img.src = e.target.result;
        img.style = 'width:64px; height:64px; border-radius:50%; object-fit:cover; border:2px solid var(--border);';
        p.replaceWith(img);
      }
    };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>

@endsection
