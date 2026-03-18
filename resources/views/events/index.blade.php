{{-- ============================================================ --}}
{{-- resources/views/events/index.blade.php --}}
{{-- ============================================================ --}}
@extends('layouts.app')
@section('title', 'Афиша — Барыш Online')
@section('content')

<div style="padding-top: 72px;">

{{-- HEADER --}}
<section style="padding: 48px 64px 40px; background: var(--ink); color: var(--paper);">
  <div style="display:flex; align-items:flex-end; justify-content:space-between; gap:24px; flex-wrap:wrap;">
    <div>
      <div class="section-label" style="color:#f5c88a;">Городская афиша</div>
      <h1 class="section-title" style="color:var(--paper);">События Барыша</h1>
    </div>
    <p style="font-size:0.85rem; color:rgba(255,255,255,0.45); max-width:300px; line-height:1.6; text-align:right;">
      Концерты, выставки, праздники и другие мероприятия города
    </p>
  </div>
</section>

{{-- EVENTS --}}
<section style="padding: 48px 64px;">

  @if($events->isEmpty())
    <div style="text-align:center; padding:64px; color:var(--muted);">
      <div style="font-size:3rem; margin-bottom:16px;">🎭</div>
      <p style="font-family:'Unbounded',sans-serif; font-size:0.9rem; font-weight:700; margin-bottom:8px;">Событий пока нет</p>
      <p style="font-size:0.85rem;">Добавьте первое событие через админ-панель</p>
    </div>
  @else
    <div style="display:flex; flex-direction:column; gap:1px; background:var(--border); border:1px solid var(--border); border-radius:8px; overflow:hidden; margin-bottom:32px;">
      @foreach($events as $event)
        <a href="/events/{{ $event->slug }}" style="display:grid; grid-template-columns:120px 1fr auto; text-decoration:none; color:inherit; background:var(--card); transition:background 0.15s;">

          {{-- DATE BOX --}}
          <div style="background:var(--ink); display:flex; flex-direction:column; align-items:center; justify-content:center; padding:20px; color:#fff; min-height:100px;">
            <div style="font-family:'Unbounded',sans-serif; font-size:2rem; font-weight:900; line-height:1;">
              {{ $event->starts_at->format('d') }}
            </div>
            <div style="font-size:0.72rem; text-transform:uppercase; letter-spacing:0.1em; opacity:0.6; margin-top:4px;">
              {{ $event->starts_at->translatedFormat('M') }}
            </div>
            <div style="font-size:0.68rem; opacity:0.5; margin-top:2px;">
              {{ $event->starts_at->format('H:i') }}
            </div>
          </div>

          {{-- INFO --}}
          <div style="padding:20px 24px; display:flex; flex-direction:column; justify-content:center; gap:6px;">
            <div style="font-family:'Unbounded',sans-serif; font-size:0.92rem; font-weight:700; line-height:1.3;">
              {{ $event->title }}
            </div>
            <div style="font-size:0.82rem; color:var(--muted); line-height:1.5;">
              {!! Str::limit($event->description, 100) !!}
            </div>
            <div style="font-size:0.75rem; color:var(--muted); display:flex; gap:12px; flex-wrap:wrap; margin-top:4px;">
              <span>📍 {{ $event->location }}</span>
              @if($event->ends_at)
                <span>⏱ до {{ $event->ends_at->format('H:i') }}</span>
              @endif
            </div>
          </div>

          {{-- PRICE --}}
          <div style="padding:20px 24px; display:flex; flex-direction:column; align-items:flex-end; justify-content:center; gap:6px; min-width:120px;">
            @if($event->is_free)
              <span style="font-family:'Unbounded',sans-serif; font-size:0.85rem; font-weight:700; color:#4caf50;">Бесплатно</span>
            @else
              <span style="font-family:'Unbounded',sans-serif; font-size:0.85rem; font-weight:700; color:var(--accent);">
                от {{ number_format($event->price, 0, '.', ' ') }} ₽
              </span>
            @endif
            <span style="font-size:0.7rem; color:var(--muted);">{{ $event->starts_at->translatedFormat('l') }}</span>
          </div>

        </a>
      @endforeach
    </div>

    {{ $events->links() }}
  @endif

</section>
</div>

@endsection