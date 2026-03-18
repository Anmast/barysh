@extends('layouts.app')
@section('title', isset($category) ? ($category->seo_title ?: $category->name . ' — Места Барыша') : 'Места — Барыш Online')
@if(isset($category))
  @section('seo_description', $category->seo_description ?: $category->description)
  @section('seo_keywords', $category->seo_keywords)
@endif
@section('content')

<div style="padding-top: 72px;">

{{-- HEADER --}}
<section style="padding: 48px 64px 0; background: var(--ink); color: var(--paper); position:relative; overflow:hidden;">

  {{-- Фон категории --}}
  @if(isset($category) && $category->image)
    <div style="position:absolute; inset:0; background:url('/storage/{{ $category->image }}') center/cover no-repeat; opacity:0.2;"></div>
  @endif

  <div style="position:relative; display:flex; align-items:flex-end; justify-content:space-between; gap:24px; flex-wrap:wrap; margin-bottom:0;">
    <div>
      <div class="section-label" style="color:#f5c88a;">Город</div>
      <h1 class="section-title" style="color:var(--paper);">
        {{ isset($category) ? ($category->h1 ?: $category->name) : 'Места Барыша' }}
      </h1>
    </div>
    <p style="font-size:0.85rem; color:rgba(255,255,255,0.45); max-width:300px; line-height:1.6; text-align:right; position:relative;">
      {{ isset($category) && $category->slogan ? $category->slogan : 'Кафе, магазины, больницы и другие места города на одной карте' }}
    </p>
  </div>

  {{-- CATEGORY TABS --}}
  <div style="position:relative; display:flex; gap:0; overflow-x:auto; margin-top:24px; border-top:1px solid rgba(255,255,255,0.08);">
    <a href="/places" style="display:inline-flex; align-items:center; padding:14px 20px; font-size:0.75rem; font-weight:500; letter-spacing:0.06em; text-transform:uppercase; color:{{ !request()->segment(2) ? '#fff' : 'rgba(255,255,255,0.45)' }}; text-decoration:none; border-bottom:2px solid {{ !request()->segment(2) ? 'var(--accent)' : 'transparent' }}; white-space:nowrap;">
      Все места
    </a>
    @foreach($categories as $cat)
      <a href="/places/{{ $cat->slug }}"
        style="display:inline-flex; align-items:center; gap:6px; padding:14px 20px; font-size:0.75rem; font-weight:500; letter-spacing:0.06em; text-transform:uppercase; color:{{ request()->segment(2) == $cat->slug ? '#fff' : 'rgba(255,255,255,0.45)' }}; text-decoration:none; border-bottom:2px solid {{ request()->segment(2) == $cat->slug ? 'var(--accent)' : 'transparent' }}; white-space:nowrap;">
        {{ $cat->icon }} {{ $cat->name }}
      </a>
    @endforeach
  </div>
</section>

{{-- Описание категории под табами --}}
@if(isset($category) && $category->description)
<section style="padding: 0 64px 32px; background: var(--ink);">
  <p style="font-size:0.88rem; color:rgba(255,255,255,0.85); max-width:700px; line-height:1.7; padding-top:16px; border-top:1px solid rgba(255,255,255,0.08);">
    {!! $category->description !!}
  </p>
</section>
@endif

{{-- MAP + LIST --}}
<section style="padding:0; display:grid; grid-template-columns:1fr 400px; min-height:calc(100vh - 72px);">

  {{-- MAP --}}
  <div style="position:sticky; top:72px; height:calc(100vh - 72px);">
    <div id="map" style="width:100%; height:100%;"></div>
  </div>

  {{-- LIST --}}
  <div style="overflow-y:auto; max-height:calc(100vh - 72px); background:var(--paper); border-left:1px solid var(--border);">

    @if($places->isEmpty())
      <div style="padding:64px 32px; text-align:center; color:var(--muted);">
        <div style="font-size:3rem; margin-bottom:16px;">🗺️</div>
        <p style="font-family:'Unbounded',sans-serif; font-size:0.9rem; font-weight:700; margin-bottom:8px;">Мест пока нет</p>
        <p style="font-size:0.82rem;">Добавьте первое место через админ-панель</p>
      </div>
    @else
      @foreach($places as $place)
        <a href="/places/{{ $place->slug }}"
           class="place-list-item"
           data-lat="{{ $place->lat }}"
           data-lng="{{ $place->lng }}"
           data-name="{{ $place->name }}">

          <div style="display:grid; grid-template-columns:80px 1fr; min-height:90px;">
            @if($place->cover_image)
              <div style="background:url('/storage/{{ $place->cover_image }}') center/cover no-repeat;"></div>
            @else
              <div style="background:var(--card); display:flex; align-items:center; justify-content:center; font-size:1.8rem;">
                {{ $place->category?->icon ?? '📍' }}
              </div>
            @endif

            <div style="padding:14px 16px;">
              <div style="font-size:0.68rem; color:var(--accent); font-weight:600; text-transform:uppercase; letter-spacing:0.1em; margin-bottom:4px;">
                {{ $place->category?->name ?? 'Место' }}
              </div>
              <div style="font-family:'Unbounded',sans-serif; font-size:0.82rem; font-weight:700; line-height:1.3; margin-bottom:4px;">
                {{ $place->name }}
              </div>
              <div style="font-size:0.75rem; color:var(--muted);">
                📍 {{ Str::limit($place->address, 50) }}
              </div>
              @if($place->today_hours)
                <div style="font-size:0.72rem; color:#4caf50; margin-top:3px; font-weight:500;">
                  🕐 {{ $place->today_hours }}
                </div>
              @endif
            </div>
          </div>
        </a>
      @endforeach
    @endif
  </div>
</section>

</div>

<style>
  .place-list-item {
    display: block;
    text-decoration: none;
    color: inherit;
    border-bottom: 1px solid var(--border);
    transition: background 0.15s;
  }
  .place-list-item:hover, .place-list-item.active {
    background: #fff;
  }
</style>

<script src="https://api-maps.yandex.ru/2.1/?apikey=03033af0-df9b-43f3-8b56-fec01e26d7ba&lang=ru_RU" type="text/javascript"></script>

<script>
  ymaps.ready(function() {
    const map = new ymaps.Map('map', {
      center: [53.6500, 47.1167],
      zoom: 14,
      controls: ['zoomControl', 'fullscreenControl']
    });

    const places = @json($mapPlaces);

    places.forEach(place => {
      if (!place.lat || !place.lng) return;

      const placemark = new ymaps.Placemark(
        [place.lat, place.lng],
        {
          balloonContentHeader: place.name,
          balloonContentBody: place.cat || '',
          balloonContentFooter: `<a href="${place.url}" style="color:#d4622a; font-weight:600;">Подробнее →</a>`,
          hintContent: place.name,
        },
        {
          preset: 'islands#redDotIcon',
        }
      );

      map.geoObjects.add(placemark);
    });

    document.querySelectorAll('.place-list-item').forEach(item => {
      item.addEventListener('click', function(e) {
        const lat = parseFloat(this.dataset.lat);
        const lng = parseFloat(this.dataset.lng);
        if (lat && lng) {
          e.preventDefault();
          map.setCenter([lat, lng], 17, { duration: 300 });
        }
      });
    });
  });
</script>

@endsection
