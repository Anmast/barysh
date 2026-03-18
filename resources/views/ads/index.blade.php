@extends('layouts.app')
@section('title', isset($category) ? ($category->seo_title ?: $category->name . ' — Объявления Барыша') : 'Объявления — Барыш Online')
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

  <div style="position:relative; display:flex; align-items:flex-end; justify-content:space-between; gap:24px; flex-wrap:wrap; margin-bottom:32px;">
    <div>
      <div class="section-label" style="color:#f5c88a;">Доска</div>
      <h1 class="section-title" style="color:var(--paper);">
        {{ isset($category) ? ($category->h1 ?: $category->name) : 'Объявления' }}
      </h1>
    </div>
    <p style="font-size:0.85rem; color:rgba(255,255,255,0.45); max-width:300px; line-height:1.6; text-align:right; position:relative;">
      {{ isset($category) && $category->slogan ? $category->slogan : 'Куплю, продам, сниму — объявления жителей Барыша' }}
    </p>
    
  </div>

  {{-- SEARCH + TYPE FILTERS --}}
  <div style="position:relative; display:flex; gap:16px; flex-wrap:wrap; padding-bottom:0;">

    {{-- Search --}}
    <form method="GET" action="{{ isset($category) ? '/ads/'.$category->slug : '/ads' }}" style="display:flex; gap:8px; flex:1; min-width:200px;">
      <input type="text" name="q" value="{{ request('q') }}"
        placeholder="Поиск объявлений..."
        style="flex:1; padding:10px 16px; border:1px solid rgba(255,255,255,0.15); border-radius:6px; background:rgba(255,255,255,0.08); color:#fff; font-family:'Raleway',sans-serif; font-size:0.85rem;">
      <button type="submit" style="padding:10px 20px; background:var(--accent); color:#fff; border:none; border-radius:6px; cursor:pointer; font-family:'Raleway',sans-serif; font-size:0.85rem;">Найти</button>
    </form>

    {{-- Type filter --}}
    <div style="display:flex; gap:4px; overflow-x:auto; -webkit-overflow-scrolling:touch; padding-bottom:4px; flex-wrap:nowrap;">
      @php $types = ['sell'=>'Продам','buy'=>'Куплю','rent'=>'Сниму','service'=>'Услуга','give'=>'Отдам']; @endphp
      @foreach($types as $key => $label)
        <a href="{{ request()->fullUrlWithQuery(['type' => $key == request('type') ? null : $key]) }}"
          style="padding:8px 12px; border-radius:6px; font-size:0.75rem; font-weight:500; text-decoration:none; white-space:nowrap; flex-shrink:0;
          background:{{ request('type') == $key ? 'var(--accent)' : 'rgba(255,255,255,0.08)' }};
          color:{{ request('type') == $key ? '#fff' : 'rgba(255,255,255,0.6)' }};">
          {{ $label }}
        </a>
      @endforeach
    </div>
  </div>

  {{-- Category tabs --}}
  <div style="position:relative; display:flex; gap:0; overflow-x:auto; margin-top:16px; border-top:1px solid rgba(255,255,255,0.08);">
    <a href="/ads" style="display:inline-flex; align-items:center; padding:14px 20px; font-size:0.75rem; font-weight:500; letter-spacing:0.06em; text-transform:uppercase; color:{{ !request()->segment(2) || request()->segment(2) == 'create' ? '#fff' : 'rgba(255,255,255,0.45)' }}; text-decoration:none; border-bottom:2px solid {{ !request()->segment(2) || request()->segment(2) == 'create' ? 'var(--accent)' : 'transparent' }}; white-space:nowrap;">
      Все
    </a>
    @foreach($categories as $cat)
      <a href="/ads/{{ $cat->slug }}"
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

{{-- ADS LIST --}}
<section style="padding: 48px 64px;">
  @if($ads->isEmpty())
    <div style="text-align:center; padding:64px; color:var(--muted);">
      <div style="font-size:3rem; margin-bottom:16px;">📭</div>
      <p style="font-family:'Unbounded',sans-serif; font-size:0.9rem; font-weight:700; margin-bottom:8px;">Объявлений не найдено</p>
      <p style="font-size:0.85rem; margin-bottom:24px;">Попробуйте изменить фильтры или подайте своё объявление</p>
      <a href="/ads/create" class="btn-primary">Подать объявление</a>
    </div>
  @else
    <div style="display:flex; flex-direction:column; gap:1px; background:var(--border); border:1px solid var(--border); border-radius:8px; overflow:hidden; margin-bottom:32px;">
      @foreach($ads as $ad)
        <a href="/ads/{{ $ad->slug }}" style="display:grid; grid-template-columns:{{ $ad->images && count($ad->images) ? '120px' : '' }} 1fr auto; gap:0; background:var(--card); text-decoration:none; color:inherit; transition:background 0.15s;">

          @if($ad->images && count($ad->images) > 0)
            <div style="background:url('/storage/{{ $ad->images[0] }}') center/cover no-repeat; min-height:100px;"></div>
          @endif

          <div style="padding:20px 24px;">
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:8px;">
              <span style="font-size:0.68rem; letter-spacing:0.12em; text-transform:uppercase; color:var(--accent); font-weight:600;">
                {{ $ad->category?->icon }} {{ $ad->category?->name ?? 'Прочее' }}
              </span>
              <span style="font-size:0.68rem; color:var(--muted);">{{ $ad->created_at->diffForHumans() }}</span>
            </div>
            <div style="font-family:'Unbounded',sans-serif; font-size:0.9rem; font-weight:700; line-height:1.3; margin-bottom:6px;">
              {{ $ad->title }}
            </div>
            <div style="font-size:0.82rem; color:var(--muted); line-height:1.5;">
              {!! Str::limit($ad->description, 120) !!}
            </div>
          </div>

          <div style="padding:20px 24px; display:flex; flex-direction:column; align-items:flex-end; justify-content:center; gap:6px; min-width:140px;">
            <div style="font-family:'Unbounded',sans-serif; font-weight:700; font-size:1rem; color:var(--accent);">
              {{ $ad->display_price }}
            </div>
            <div style="font-size:0.75rem; color:var(--muted);">{{ $ad->contact_name }}</div>
          </div>
        </a>
      @endforeach
    </div>

    {{ $ads->links() }}
  @endif
</section>

</div>
@endsection
