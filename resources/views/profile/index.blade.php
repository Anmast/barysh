@extends('layouts.app')
@section('title', 'Личный кабинет — ' . $user->name)
@section('content')

<div style="padding-top:72px;">

  {{-- ШАПКА ПРОФИЛЯ --}}
  <section style="padding:48px 64px 0; background:var(--ink); color:var(--paper); position:relative; overflow:hidden;">
    <div style="position:relative; display:flex; align-items:center; gap:32px; padding-bottom:32px; flex-wrap:wrap;">

      {{-- Аватар --}}
      <div style="position:relative; flex-shrink:0;">
        @if($user->avatar && str_starts_with($user->avatar, 'http'))
          <img src="{{ $user->avatar }}" style="width:80px; height:80px; border-radius:50%; object-fit:cover; border:3px solid rgba(255,255,255,0.15);">
        @elseif($user->avatar)
          <img src="/storage/{{ $user->avatar }}" style="width:80px; height:80px; border-radius:50%; object-fit:cover; border:3px solid rgba(255,255,255,0.15);">
        @else
          <div style="width:80px; height:80px; border-radius:50%; background:var(--accent); display:flex; align-items:center; justify-content:center; font-family:'Unbounded',sans-serif; font-size:1.8rem; font-weight:700; color:#fff; border:3px solid rgba(255,255,255,0.15);">
            {{ strtoupper(substr($user->name, 0, 1)) }}
          </div>
        @endif
      </div>

      {{-- Имя и мета --}}
      <div style="flex:1; min-width:200px;">
        <h1 style="font-family:'Unbounded',sans-serif; font-size:1.4rem; font-weight:700; margin-bottom:8px;">{{ $user->name }}</h1>
        <div style="display:flex; gap:16px; flex-wrap:wrap; font-size:0.8rem; color:rgba(255,255,255,0.5);">
          @if($user->email)
            <span>✉ {{ $user->email }}</span>
          @endif
          @if($user->provider)
            <span>
              {{ match($user->provider) {
                'google'   => '🔵 Google',
                'yandex'   => '🔴 Яндекс',
                'mailru'   => '🔷 Mail.ru',
                'telegram' => '✈️ Telegram',
                default    => $user->provider
              } }}
            </span>
          @endif
          <span>На сайте с {{ $user->created_at->format('d.m.Y') }}</span>
        </div>
      </div>

      {{-- Кнопка редактирования --}}
      <a href="/profile/edit" style="display:inline-flex; align-items:center; gap:8px; padding:10px 20px; border:1.5px solid rgba(255,255,255,0.2); border-radius:6px; color:rgba(255,255,255,0.8); text-decoration:none; font-size:0.8rem; transition:all 0.2s;"
        onmouseover="this.style.borderColor='var(--accent)'; this.style.color='#fff'"
        onmouseout="this.style.borderColor='rgba(255,255,255,0.2)'; this.style.color='rgba(255,255,255,0.8)'">
        ✏️ Редактировать профиль
      </a>
    </div>

    {{-- Навигация --}}
    <div style="display:flex; gap:0; overflow-x:auto; border-top:1px solid rgba(255,255,255,0.08); margin:0 -64px; padding:0 64px;">
      @foreach([
        ['/profile',          'Обзор',       true],
        ['/profile/ads',      'Объявления',  false],
        ['/profile/services', 'Услуги',      false],
        ['/profile/news',     'Новости',     false],
      ] as [$url, $label, $exact])
        @php $active = $exact ? request()->is('profile') : request()->is(ltrim($url, '/')); @endphp
        <a href="{{ $url }}" style="display:inline-flex; align-items:center; padding:14px 20px; font-size:0.75rem; font-weight:500; letter-spacing:0.06em; text-transform:uppercase; text-decoration:none; white-space:nowrap; transition:color 0.2s;
          color:{{ $active ? '#fff' : 'rgba(255,255,255,0.45)' }};
          border-bottom:2px solid {{ $active ? 'var(--accent)' : 'transparent' }};">
          {{ $label }}
        </a>
      @endforeach
    </div>
  </section>

  {{-- КОНТЕНТ --}}
  <section style="padding:48px 64px; max-width:1100px; margin:0 auto;">

    @if(session('success'))
      <div style="background:#d4edda; color:#155724; padding:14px 20px; border-radius:8px; margin-bottom:24px; font-size:0.85rem;">
        ✓ {{ session('success') }}
      </div>
    @endif

    {{-- Статистика --}}
    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:40px;">
      @foreach([
        ['/profile/ads',      '📌', 'Объявлений',        $stats['ads']],
        ['/profile/services', '🔧', 'Услуг',             $stats['services']],
        ['/profile/news',     '💡', 'Предложено новостей', $stats['news']],
      ] as [$url, $icon, $label, $count])
        <a href="{{ $url }}" style="background:var(--card); border:1px solid var(--border); border-radius:8px; padding:24px; text-decoration:none; color:inherit; transition:border-color 0.2s, transform 0.15s; display:block;"
          onmouseover="this.style.borderColor='var(--accent)'; this.style.transform='translateY(-2px)'"
          onmouseout="this.style.borderColor='var(--border)'; this.style.transform=''">
          <div style="font-size:1.6rem; margin-bottom:8px;">{{ $icon }}</div>
          <div style="font-family:'Unbounded',sans-serif; font-size:1.8rem; font-weight:700; color:var(--ink);">{{ $count }}</div>
          <div style="font-size:0.75rem; color:var(--muted); margin-top:4px; text-transform:uppercase; letter-spacing:0.08em;">{{ $label }}</div>
        </a>
      @endforeach
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:32px; align-items:start;">

      {{-- Последние объявления --}}
      <div>
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px;">
          <h2 style="font-family:'Unbounded',sans-serif; font-size:0.88rem; font-weight:700;">Последние объявления</h2>
          <a href="/profile/ads" style="font-size:0.75rem; color:var(--accent); text-decoration:none;">Все →</a>
        </div>

        @forelse($recentAds as $ad)
          <div style="background:var(--card); border:1px solid var(--border); border-radius:8px; padding:16px; margin-bottom:10px;">
            <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:12px;">
              <div style="min-width:0;">
                <div style="font-weight:500; font-size:0.88rem; margin-bottom:4px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $ad->title }}</div>
                <div style="font-size:0.72rem; color:var(--muted);">{{ $ad->category?->icon }} {{ $ad->category?->name }}</div>
              </div>
              <span style="flex-shrink:0; font-size:0.68rem; font-weight:600; padding:3px 8px; border-radius:10px;
                background:{{ match($ad->status) { 'approved'=>'#d4edda', 'pending'=>'#fff3cd', 'rejected'=>'#f8d7da', default=>'#e2e3e5' } }};
                color:{{ match($ad->status) { 'approved'=>'#155724', 'pending'=>'#856404', 'rejected'=>'#721c24', default=>'#383d41' } }};">
                {{ match($ad->status) { 'approved'=>'Активно', 'pending'=>'На модерации', 'rejected'=>'Отклонено', default=>$ad->status } }}
              </span>
            </div>
          </div>
        @empty
          <div style="padding:32px; text-align:center; background:var(--card); border:1px solid var(--border); border-radius:8px; color:var(--muted);">
            <p style="font-size:0.85rem; margin-bottom:12px;">Объявлений пока нет</p>
            <a href="/ads/create" style="font-size:0.8rem; color:var(--accent); text-decoration:none;">+ Подать объявление</a>
          </div>
        @endforelse
      </div>

      {{-- Последние услуги --}}
      <div>
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px;">
          <h2 style="font-family:'Unbounded',sans-serif; font-size:0.88rem; font-weight:700;">Мои услуги</h2>
          <a href="/profile/services" style="font-size:0.75rem; color:var(--accent); text-decoration:none;">Все →</a>
        </div>

        @forelse($recentServices as $service)
          <div style="background:var(--card); border:1px solid var(--border); border-radius:8px; padding:16px; margin-bottom:10px;">
            <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:12px;">
              <div style="min-width:0;">
                <div style="font-weight:500; font-size:0.88rem; margin-bottom:4px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $service->title }}</div>
                <div style="font-size:0.72rem; color:var(--muted);">{{ $service->category?->icon }} {{ $service->category?->name }}</div>
              </div>
              @php
                $sc = $service->status ?? 'draft';
                $statusMap = ['draft'=>['Черновик','#e2e3e5','#383d41'],'pending'=>['На модерации','#fff3cd','#856404'],'approved_unpaid'=>['Ожидает оплаты','#cce5ff','#004085'],'published'=>['Опубликовано','#d4edda','#155724'],'rejected'=>['Отклонено','#f8d7da','#721c24'],'expired'=>['Истекло','#e2e3e5','#383d41']];
                [$slabel,$sbg,$scolor] = $statusMap[$sc] ?? [$sc,'#e2e3e5','#383d41'];
              @endphp
              <span style="flex-shrink:0; font-size:0.68rem; font-weight:600; padding:3px 8px; border-radius:10px; background:{{ $sbg }}; color:{{ $scolor }};">
                {{ $slabel }}
              </span>
            </div>
            @if($sc === 'approved_unpaid')
              <div style="margin-top:10px; padding:10px 14px; background:#e8f4fd; border-radius:6px; font-size:0.78rem; color:#004085;">
                💳 Услуга одобрена — ожидает оплаты для публикации
              </div>
            @endif
          </div>
        @empty
          <div style="padding:32px; text-align:center; background:var(--card); border:1px solid var(--border); border-radius:8px; color:var(--muted);">
            <p style="font-size:0.85rem; margin-bottom:12px;">Услуг пока нет</p>
            <a href="/services/create" style="font-size:0.8rem; color:var(--accent); text-decoration:none;">+ Разместить услугу</a>
          </div>
        @endforelse
      </div>

    </div>
  </section>
</div>

@endsection
