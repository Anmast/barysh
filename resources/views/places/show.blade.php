
{{-- ============================================================ --}}
{{-- resources/views/places/show.blade.php --}}
{{-- ============================================================ --}}
@extends('layouts.app')
@section('title', $place->name . ' — Барыш Online')
@section('seo_title', $place->seo_title ?: $place->name . ' — ' . ($place->category?->name ?: 'Место') . ' в Барыше')
@section('seo_description', $place->seo_description ?: ($place->description ?: $place->address))
@section('seo_keywords', $place->seo_keywords ?: ($place->name . ', ' . ($place->category?->name ?: '') . ', Барыш'))
@section('content')

<div style="padding-top: 72px;">

@include('partials.breadcrumbs', ['items' => [
  ['title' => 'Места', 'url' => '/places'],
  ['title' => $place->category?->name, 'url' => '/places?category='.$place->category?->slug],
  ['title' => $place->name],
]])

{{-- HERO --}}
<section style="padding:0; background:var(--ink); color:#fff; position:relative; min-height:280px; display:flex; align-items:flex-end;">
  @if($place->cover_image)
    <div style="position:absolute; inset:0; background:url('/storage/{{ $place->cover_image }}') center/cover no-repeat; opacity:0.4;"></div>
  @endif
  <div style="position:relative; padding:48px 64px; width:100%;">
    <div style="margin-bottom:12px;">
      <a href="/places" style="color:rgba(255,255,255,0.5); text-decoration:none; font-size:0.75rem; letter-spacing:0.1em; text-transform:uppercase;">← Все места</a>
      @if($place->category)
        <span style="color:rgba(255,255,255,0.3); margin:0 8px;">·</span>
        <span style="color:#f5c88a; font-size:0.75rem; font-weight:600; text-transform:uppercase; letter-spacing:0.1em;">{{ $place->category->icon }} {{ $place->category->name }}</span>
      @endif
    </div>
    <h1 style="font-family:'Unbounded',sans-serif; font-weight:900; font-size:clamp(1.4rem,3vw,2.2rem); line-height:1.1; letter-spacing:-0.02em;">
      {{ $place->name }}
    </h1>
    <div style="font-size:0.85rem; color:rgba(255,255,255,0.6); margin-top:10px;">
      📍 {{ $place->address }}
    </div>
  </div>
</section>

{{-- CONTENT --}}
<section style="padding:48px 64px; display:grid; grid-template-columns:1fr 360px; gap:40px; align-items:start;">

  {{-- LEFT --}}
  <div>
    {{-- Images --}}
    @if($place->images && count($place->images) > 0)
      <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:8px; margin-bottom:32px;">
        @foreach($place->images as $img)
          <img src="/storage/{{ $img }}" style="width:100%; height:160px; object-fit:cover; border-radius:6px;">
        @endforeach
      </div>
    @endif

    {{-- Description --}}
    @if($place->description)
      <div style="font-size:0.95rem; line-height:1.85; color:#2a2a3e; margin-bottom:32px;">
        {!! $place->description !!}
      </div>
    @endif

    {{-- Map --}}
    @if($place->lat && $place->lng)
      <div style="margin-bottom:32px;">
        <div style="font-family:'Unbounded',sans-serif; font-size:0.78rem; font-weight:700; margin-bottom:12px; color:var(--muted); text-transform:uppercase; letter-spacing:0.1em;">На карте</div>
        <div id="place-map" style="height:300px; border-radius:8px; overflow:hidden; border:1px solid var(--border);"></div>
      </div>
    @endif

    {{-- Upcoming events --}}
    @if($place->events && $place->events->count() > 0)
      <div>
        <div style="font-family:'Unbounded',sans-serif; font-size:0.78rem; font-weight:700; margin-bottom:16px; color:var(--muted); text-transform:uppercase; letter-spacing:0.1em;">Ближайшие события</div>
        @foreach($place->events as $event)
          <div style="padding:16px; background:var(--card); border:1px solid var(--border); border-radius:6px; margin-bottom:8px;">
            <div style="font-weight:600; margin-bottom:4px;">{{ $event->title }}</div>
            <div style="font-size:0.78rem; color:var(--muted);">{{ $event->starts_at->format('d F Y, H:i') }}</div>
          </div>
        @endforeach
      </div>
    @endif

    @include('partials.comments', ['model' => $place, 'type' => 'place'])
  </div>

  {{-- RIGHT --}}
  <div style="position:sticky; top:90px;">
    <div style="background:var(--card); border:1px solid var(--border); border-radius:8px; padding:24px;">
      <div style="font-family:'Unbounded',sans-serif; font-size:0.75rem; font-weight:700; letter-spacing:0.1em; text-transform:uppercase; margin-bottom:16px; color:var(--muted);">Информация</div>

      <div style="font-size:0.85rem; line-height:2.4;">
        <div style="display:flex; gap:12px; border-bottom:1px solid var(--border); padding-bottom:10px; margin-bottom:10px;">
          <span>📍</span>
          <span>{{ $place->address }}</span>
        </div>

        @if($place->phone)
          <div style="display:flex; gap:12px; border-bottom:1px solid var(--border); padding-bottom:10px; margin-bottom:10px;">
            <span>📞</span>
            <a href="tel:{{ $place->phone }}" style="color:var(--ink); text-decoration:none; font-weight:500;">{{ $place->phone }}</a>
          </div>
        @endif

        @if($place->website)
          <div style="display:flex; gap:12px; border-bottom:1px solid var(--border); padding-bottom:10px; margin-bottom:10px;">
            <span>🌐</span>
            <a href="{{ $place->website }}" target="_blank" style="color:var(--accent); text-decoration:none; word-break:break-all;">{{ $place->website }}</a>
          </div>
        @endif

        @if($place->working_hours)
          <div style="margin-top:8px;">
            <div style="font-family:'Unbounded',sans-serif; font-size:0.72rem; font-weight:700; letter-spacing:0.1em; text-transform:uppercase; margin-bottom:10px; color:var(--muted);">Режим работы</div>
            @php
              $days = ['mon'=>'Пн','tue'=>'Вт','wed'=>'Ср','thu'=>'Чт','fri'=>'Пт','sat'=>'Сб','sun'=>'Вс'];
              $today = strtolower(now()->format('D'));
            @endphp
            @foreach($days as $key => $label)
              @if(isset($place->working_hours[$key]))
                <div style="display:flex; justify-content:space-between; font-size:0.82rem; padding:4px 0; {{ $today == $key ? 'font-weight:600; color:var(--ink);' : 'color:var(--muted);' }}">
                  <span>{{ $label }}</span>
                  <span>{{ $place->working_hours[$key] }}</span>
                </div>
              @endif
            @endforeach
          </div>
        @endif
      </div>
    </div>
  </div>

</section>
</div>

@if($place->lat && $place->lng)
<script src="https://api-maps.yandex.ru/2.1/?apikey=03033af0-df9b-43f3-8b56-fec01e26d7ba&lang=ru_RU" type="text/javascript"></script>
<script>
  ymaps.ready(function() {
    const map = new ymaps.Map('place-map', {
      center: [{{ $place->lat }}, {{ $place->lng }}],
      zoom: 16,
      controls: ['zoomControl']
    });

    const placemark = new ymaps.Placemark(
      [{{ $place->lat }}, {{ $place->lng }}],
      { balloonContent: '{{ $place->name }}' },
      { preset: 'islands#redDotIcon' }
    );

    map.geoObjects.add(placemark);
  });
</script>
@endif

@include('partials.schema_place')

@endsection
