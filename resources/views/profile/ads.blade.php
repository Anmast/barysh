@extends('layouts.app')
@section('title', 'Мои объявления')
@section('content')

<div style="padding-top:72px;">

  <section style="padding:32px 64px 0; background:var(--ink); color:var(--paper);">
    <div style="display:flex; align-items:center; gap:16px; margin-bottom:0;">
      <a href="/profile" style="color:rgba(255,255,255,0.5); text-decoration:none; font-size:0.82rem; transition:color 0.2s;"
        onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.5)'">← Профиль</a>
      <h1 style="font-family:'Unbounded',sans-serif; font-size:1.1rem; font-weight:700;">Мои объявления</h1>
    </div>

    {{-- Табы --}}
    <div style="display:flex; gap:0; overflow-x:auto; margin-top:20px; border-top:1px solid rgba(255,255,255,0.08);">
      @php
        $tabs = ['all'=>'Все','pending'=>'На модерации','approved'=>'Активные','rejected'=>'Отклонённые','archived'=>'Архив'];
      @endphp
      @foreach($tabs as $key => $label)
        <a href="?filter={{ $key }}" style="display:inline-flex; align-items:center; gap:6px; padding:14px 18px; font-size:0.73rem; font-weight:500; letter-spacing:0.05em; text-transform:uppercase; text-decoration:none; white-space:nowrap; border-bottom:2px solid {{ $filter===$key ? 'var(--accent)' : 'transparent' }}; color:{{ $filter===$key ? '#fff' : 'rgba(255,255,255,0.45)' }};">
          {{ $label }}
          @if($counts[$key] > 0)
            <span style="background:rgba(255,255,255,0.15); padding:1px 7px; border-radius:10px; font-size:0.65rem;">{{ $counts[$key] }}</span>
          @endif
        </a>
      @endforeach
    </div>
  </section>

  <section style="padding:40px 64px; max-width:1000px; margin:0 auto;">

    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
      <div style="font-size:0.82rem; color:var(--muted);">Найдено: {{ $ads->total() }}</div>
      <a href="/ads/create" style="display:inline-flex; align-items:center; gap:6px; padding:10px 18px; background:var(--accent); color:#fff; border-radius:6px; text-decoration:none; font-size:0.8rem; font-weight:500; transition:background 0.2s;"
        onmouseover="this.style.background='#b8511e'" onmouseout="this.style.background='var(--accent)'">
        + Новое объявление
      </a>
    </div>

    @forelse($ads as $ad)
      @php
        $statusMap = ['approved'=>['Активно','#d4edda','#155724'],'pending'=>['На модерации','#fff3cd','#856404'],'rejected'=>['Отклонено','#f8d7da','#721c24'],'archived'=>['В архиве','#e2e3e5','#383d41']];
        $adStatus  = $ad->archived_at ? 'archived' : $ad->status;
        [$slabel,$sbg,$scolor] = $statusMap[$adStatus] ?? [$adStatus,'#e2e3e5','#383d41'];
      @endphp
      <div style="background:var(--card); border:1px solid var(--border); border-radius:8px; padding:20px 24px; margin-bottom:12px; display:flex; gap:16px; align-items:flex-start;">

        @if($ad->images && count($ad->images) > 0)
          <img src="/storage/{{ $ad->images[0] }}" style="width:72px; height:54px; object-fit:cover; border-radius:5px; flex-shrink:0;">
        @endif

        <div style="flex:1; min-width:0;">
          <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:12px; margin-bottom:6px; flex-wrap:wrap;">
            <div style="font-weight:500; font-size:0.95rem;">{{ $ad->title }}</div>
            <span style="font-size:0.7rem; font-weight:600; padding:3px 10px; border-radius:10px; background:{{ $sbg }}; color:{{ $scolor }}; flex-shrink:0;">{{ $slabel }}</span>
          </div>
          <div style="display:flex; gap:16px; flex-wrap:wrap; font-size:0.75rem; color:var(--muted); margin-bottom:10px;">
            <span>{{ $ad->category?->icon }} {{ $ad->category?->name ?? '—' }}</span>
            <span>{{ $ad->created_at->format('d.m.Y') }}</span>
            @if($ad->expires_at && !$ad->archived_at)
              <span style="color:{{ $ad->expires_at->isPast() ? '#dc3545' : 'inherit' }};">
                {{ $ad->expires_at->isPast() ? 'Истекло' : 'До' }} {{ $ad->expires_at->format('d.m.Y') }}
              </span>
            @endif
            <span style="font-family:'Unbounded',sans-serif; font-weight:700; color:var(--accent);">{{ $ad->display_price }}</span>
          </div>

          @if($ad->reject_reason)
            <div style="padding:8px 12px; background:#f8d7da; border-radius:5px; font-size:0.78rem; color:#721c24; margin-bottom:10px;">
              {{ $ad->reject_reason }}
            </div>
          @endif

          <div style="display:flex; gap:8px; flex-wrap:wrap;">
            @if($adStatus === 'approved')
              <a href="/ads/{{ $ad->slug }}" target="_blank" style="padding:6px 12px; border:1.5px solid var(--border); border-radius:5px; font-size:0.75rem; color:var(--ink); text-decoration:none;">↗ Посмотреть</a>
            @endif
            {{-- TODO: редактирование своего объявления --}}
            <a href="/ads/{{ $ad->slug }}/edit" style="padding:6px 12px; border:1.5px solid var(--border); border-radius:5px; font-size:0.75rem; color:var(--ink); text-decoration:none;">✏️ Редактировать</a>
          </div>
        </div>
      </div>
    @empty
      <div style="padding:64px; text-align:center; background:var(--card); border:1px solid var(--border); border-radius:8px; color:var(--muted);">
        <div style="font-size:2.5rem; margin-bottom:12px;">📭</div>
        <p style="font-family:'Unbounded',sans-serif; font-size:0.85rem; font-weight:700; margin-bottom:16px;">Объявлений нет</p>
        <a href="/ads/create" style="display:inline-flex; align-items:center; gap:6px; padding:10px 20px; background:var(--accent); color:#fff; border-radius:6px; text-decoration:none; font-size:0.82rem;">+ Подать объявление</a>
      </div>
    @endforelse

    @if($ads->hasPages())
      <div style="margin-top:24px;">{{ $ads->links() }}</div>
    @endif

  </section>
</div>
@endsection
