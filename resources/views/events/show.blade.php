
{{-- ============================================================ --}}
{{-- resources/views/events/show.blade.php --}}
{{-- ============================================================ --}}
@extends('layouts.app')
@section('title', $event->title . ' — Барыш Online')
@section('seo_title', $event->seo_title ?: $event->title . ' — Афиша Барыша')
@section('seo_description', $event->seo_description ?: (Str::limit(strip_tags($event->description), 130) . ' ' . $event->starts_at->format('d.m.Y')))
@section('content')

<div style="padding-top: 72px;">

@include('partials.breadcrumbs', ['items' => [
  ['title' => 'Афиша', 'url' => '/events'],
  ['title' => $event->title],
]])

{{-- HERO --}}
<section style="padding:0; background:var(--ink); color:#fff; position:relative; min-height:320px; display:flex; align-items:flex-end;">
  @if($event->cover_image)
    <div style="position:absolute; inset:0; background:url('/storage/{{ $event->cover_image }}') center/cover no-repeat; opacity:0.35;"></div>
  @endif
  <div style="position:relative; padding:48px 64px; width:100%;">
    <a href="/events" style="color:rgba(255,255,255,0.5); text-decoration:none; font-size:0.75rem; letter-spacing:0.1em; text-transform:uppercase; display:block; margin-bottom:16px;">← Афиша</a>
    <h1 style="font-family:'Unbounded',sans-serif; font-weight:900; font-size:clamp(1.4rem,3vw,2.4rem); line-height:1.1; letter-spacing:-0.02em; margin-bottom:16px;">
      {{ $event->title }}
    </h1>
    <div style="display:flex; gap:20px; flex-wrap:wrap; font-size:0.85rem; color:rgba(255,255,255,0.65);">
      <span>📅 {{ $event->starts_at->translatedFormat('d F Y, H:i') }}</span>
      @if($event->ends_at)
        <span>⏱ до {{ $event->ends_at->format('H:i') }}</span>
      @endif
      <span>📍 {{ $event->location }}</span>
    </div>
  </div>
</section>

{{-- CONTENT --}}
<section style="padding:48px 64px; display:grid; grid-template-columns:1fr 320px; gap:40px; align-items:start;">

  {{-- LEFT --}}
  <div>
    <div style="font-size:0.95rem; line-height:1.85; color:#2a2a3e; white-space:pre-wrap;">{!! $event->description !!}</div>

    @include('partials.comments', ['model' => $event, 'type' => 'event'])
  </div>

  {{-- RIGHT --}}
  <div style="position:sticky; top:90px;">
    <div style="background:var(--card); border:1px solid var(--border); border-radius:8px; padding:24px;">

      {{-- Date --}}
      <div style="display:flex; gap:16px; align-items:center; padding-bottom:16px; border-bottom:1px solid var(--border); margin-bottom:16px;">
        <div style="background:var(--ink); color:#fff; border-radius:8px; padding:12px 16px; text-align:center; min-width:60px;">
          <div style="font-family:'Unbounded',sans-serif; font-size:1.6rem; font-weight:900; line-height:1;">{{ $event->starts_at->format('d') }}</div>
          <div style="font-size:0.7rem; text-transform:uppercase; letter-spacing:0.1em; opacity:0.6;">{{ $event->starts_at->translatedFormat('M') }}</div>
        </div>
        <div>
          <div style="font-weight:600; font-size:0.9rem;">{{ $event->starts_at->translatedFormat('l') }}</div>
          <div style="font-size:0.82rem; color:var(--muted);">{{ $event->starts_at->format('H:i') }}
            @if($event->ends_at) — {{ $event->ends_at->format('H:i') }} @endif
          </div>
        </div>
      </div>

      {{-- Location --}}
      <div style="font-size:0.85rem; line-height:2;">
        <div style="display:flex; gap:10px; margin-bottom:8px;">
          <span>📍</span>
          <span>{{ $event->location }}</span>
        </div>

        @if($event->place)
          <a href="/places/{{ $event->place->slug }}" style="display:flex; gap:10px; color:var(--accent); text-decoration:none; margin-bottom:8px;">
            <span>🏢</span>
            <span>{{ $event->place->name }}</span>
          </a>
        @endif

        {{-- Price --}}
        <div style="margin-top:16px; padding-top:16px; border-top:1px solid var(--border);">
          @if($event->is_free)
            <div style="font-family:'Unbounded',sans-serif; font-size:1.2rem; font-weight:700; color:#4caf50;">Вход свободный</div>
          @else
            <div style="font-family:'Unbounded',sans-serif; font-size:1.2rem; font-weight:700; color:var(--accent);">
              от {{ number_format($event->price, 0, '.', ' ') }} ₽
            </div>
          @endif
        </div>
      </div>

      {{-- Share --}}
      <div style="margin-top:20px; display:flex; gap:8px;">
        <a href="https://vk.com/share.php?url={{ urlencode(request()->url()) }}" target="_blank"
          style="flex:1; padding:10px; background:var(--paper); border-radius:6px; text-align:center; text-decoration:none; color:var(--ink); font-size:0.78rem; font-weight:500;">
          ВК
        </a>
        <a href="https://t.me/share/url?url={{ urlencode(request()->url()) }}&text={{ urlencode($event->title) }}" target="_blank"
          style="flex:1; padding:10px; background:var(--paper); border-radius:6px; text-align:center; text-decoration:none; color:var(--ink); font-size:0.78rem; font-weight:500;">
          TG
        </a>
      </div>
    </div>
  </div>

</section>
</div>

@include('partials.schema_event')

@endsection