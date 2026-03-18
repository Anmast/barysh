@extends('layouts.app')
@section('title', 'Мои услуги')
@section('content')

<div style="padding-top:72px;">

  <section style="padding:32px 64px 0; background:var(--ink); color:var(--paper);">
    <div style="display:flex; align-items:center; gap:16px;">
      <a href="/profile" style="color:rgba(255,255,255,0.5); text-decoration:none; font-size:0.82rem;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.5)'">← Профиль</a>
      <h1 style="font-family:'Unbounded',sans-serif; font-size:1.1rem; font-weight:700;">Мои услуги</h1>
    </div>

    <div style="display:flex; gap:0; overflow-x:auto; margin-top:20px; border-top:1px solid rgba(255,255,255,0.08);">
      @php
        $tabs = ['all'=>'Все','draft'=>'Черновики','pending'=>'На модерации','approved_unpaid'=>'Ожидают оплаты','published'=>'Опубликованы','rejected'=>'Отклонены'];
      @endphp
      @foreach($tabs as $key => $label)
        <a href="?filter={{ $key }}" style="display:inline-flex; align-items:center; gap:6px; padding:14px 16px; font-size:0.72rem; font-weight:500; letter-spacing:0.05em; text-transform:uppercase; text-decoration:none; white-space:nowrap; border-bottom:2px solid {{ $filter===$key ? 'var(--accent)' : 'transparent' }}; color:{{ $filter===$key ? '#fff' : 'rgba(255,255,255,0.45)' }};">
          {{ $label }}
          @if(($counts[$key] ?? 0) > 0)
            <span style="background:rgba(255,255,255,0.15); padding:1px 7px; border-radius:10px; font-size:0.65rem;">{{ $counts[$key] }}</span>
          @endif
        </a>
      @endforeach
    </div>
  </section>

  <section style="padding:40px 64px; max-width:1000px; margin:0 auto;">

    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
      <div style="font-size:0.82rem; color:var(--muted);">Найдено: {{ $services->total() }}</div>
      <a href="/services/create" style="display:inline-flex; align-items:center; gap:6px; padding:10px 18px; background:var(--accent); color:#fff; border-radius:6px; text-decoration:none; font-size:0.8rem; font-weight:500;"
        onmouseover="this.style.background='#b8511e'" onmouseout="this.style.background='var(--accent)'">
        + Разместить услугу
      </a>
    </div>

    @forelse($services as $service)
      @php
        $sc = $service->status ?? 'draft';
        $statusMap = [
          'draft'           => ['Черновик',        '#e2e3e5','#383d41'],
          'pending'         => ['На модерации',    '#fff3cd','#856404'],
          'approved_unpaid' => ['Ожидает оплаты',  '#cce5ff','#004085'],
          'published'       => ['Опубликовано',    '#d4edda','#155724'],
          'rejected'        => ['Отклонено',       '#f8d7da','#721c24'],
          'expired'         => ['Истекло',         '#e2e3e5','#383d41'],
        ];
        [$slabel,$sbg,$scolor] = $statusMap[$sc] ?? [$sc,'#e2e3e5','#383d41'];
      @endphp
      <div style="background:var(--card); border:1px solid var(--border); border-radius:8px; padding:20px 24px; margin-bottom:12px;">
        <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:12px; margin-bottom:8px; flex-wrap:wrap;">
          <div>
            <div style="font-weight:500; font-size:0.95rem; margin-bottom:4px;">{{ $service->title }}</div>
            <div style="font-size:0.75rem; color:var(--muted);">{{ $service->category?->icon }} {{ $service->category?->name ?? '—' }} · {{ $service->created_at->format('d.m.Y') }}</div>
          </div>
          <span style="font-size:0.7rem; font-weight:600; padding:3px 10px; border-radius:10px; background:{{ $sbg }}; color:{{ $scolor }}; flex-shrink:0;">{{ $slabel }}</span>
        </div>

        @if($sc === 'approved_unpaid')
          <div style="margin:12px 0; padding:14px 16px; background:#e8f4fd; border-radius:6px; font-size:0.82rem; color:#004085;">
            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
              <div>
                💳 Услуга одобрена и ожидает оплаты для публикации
                @if($service->tariff)
                  <div style="font-size:0.75rem; margin-top:4px; opacity:0.8;">
                    Тариф: {{ $service->tariff->name }} — {{ number_format($service->tariff->price, 0, '.', ' ') }} ₽
                    на {{ $service->tariff->duration_days }} дней
                  </div>
                @endif
              </div>
              <a href="#" onclick="alert('Оплата будет доступна после подключения платёжной системы. Свяжитесь с нами: info@barysh.online'); return false;"
                style="display:inline-flex; align-items:center; gap:6px; padding:10px 18px; background:#004085; color:#fff; border-radius:6px; text-decoration:none; font-size:0.82rem; font-weight:500; white-space:nowrap; transition:background 0.2s;"
                onmouseover="this.style.background='#002d5c'" onmouseout="this.style.background='#004085'">
                💳 Оплатить
              </a>
            </div>
          </div>
        @endif

        @if($service->reject_reason)
          <div style="margin:10px 0; padding:10px 14px; background:#f8d7da; border-radius:5px; font-size:0.78rem; color:#721c24;">
            {{ $service->reject_reason }}
          </div>
        @endif

        @if($sc === 'published' && $service->expires_at)
          <div style="font-size:0.75rem; color:var(--muted); margin-top:8px;">
            Опубликовано до {{ $service->expires_at->format('d.m.Y') }}
            @if($service->expires_at->diffInDays() <= 7)
              <span style="color:#dc3545; font-weight:500;"> — истекает скоро!</span>
            @endif
          </div>
        @endif

        <div style="display:flex; gap:8px; flex-wrap:wrap; margin-top:12px;">
          @if($sc === 'published')
            <a href="/services/{{ $service->slug }}" target="_blank" style="padding:6px 12px; border:1.5px solid var(--border); border-radius:5px; font-size:0.75rem; color:var(--ink); text-decoration:none;">↗ Посмотреть</a>
          @endif
          <a href="/services/{{ $service->slug }}/edit" style="padding:6px 12px; border:1.5px solid var(--border); border-radius:5px; font-size:0.75rem; color:var(--ink); text-decoration:none;">✏️ Редактировать</a>
        </div>
      </div>
    @empty
      <div style="padding:64px; text-align:center; background:var(--card); border:1px solid var(--border); border-radius:8px; color:var(--muted);">
        <div style="font-size:2.5rem; margin-bottom:12px;">🔧</div>
        <p style="font-family:'Unbounded',sans-serif; font-size:0.85rem; font-weight:700; margin-bottom:16px;">Услуг пока нет</p>
        <a href="/services/create" style="display:inline-flex; align-items:center; gap:6px; padding:10px 20px; background:var(--accent); color:#fff; border-radius:6px; text-decoration:none; font-size:0.82rem;">+ Разместить услугу</a>
      </div>
    @endforelse

    @if($services->hasPages())
      <div style="margin-top:24px;">{{ $services->links() }}</div>
    @endif

  </section>
</div>
@endsection
