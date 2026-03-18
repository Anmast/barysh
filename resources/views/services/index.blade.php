@extends('layouts.app')
@section('title', isset($category) ? ($category->seo_title ?: $category->name . ' — Услуги Барыша') : 'Услуги — Барыш Online')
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
      <div class="section-label" style="color:#f5c88a;">Бизнес</div>
      <h1 class="section-title" style="color:var(--paper);">
        {{ isset($category) ? ($category->h1 ?: $category->name) : 'Услуги города' }}
      </h1>
    </div>
    <p style="font-size:0.85rem; color:rgba(255,255,255,0.45); max-width:300px; line-height:1.6; text-align:right; position:relative;">
      {{ isset($category) && $category->slogan ? $category->slogan : 'IT, юридические, бухгалтерские, ремонт и другие услуги Барыша' }}
    </p>
  </div>

  {{-- CATEGORY TABS --}}
  <div style="position:relative; display:flex; gap:0; overflow-x:auto; margin-top:24px; border-top:1px solid rgba(255,255,255,0.08);">
    <a href="/services" style="display:inline-flex; align-items:center; padding:14px 20px; font-size:0.75rem; font-weight:500; letter-spacing:0.06em; text-transform:uppercase; color:{{ !request()->segment(2) ? '#fff' : 'rgba(255,255,255,0.45)' }}; text-decoration:none; border-bottom:2px solid {{ !request()->segment(2) ? 'var(--accent)' : 'transparent' }}; white-space:nowrap;">
      Все услуги
    </a>
    @foreach($categories as $cat)
      <a href="/services/{{ $cat->slug }}"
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

{{-- SERVICES GRID --}}
<section style="padding: 48px 64px;">
  @if($services->isEmpty())
    <div style="text-align:center; padding:64px; color:var(--muted);">
      <div style="font-size:3rem; margin-bottom:16px;">🔧</div>
      <p style="font-family:'Unbounded',sans-serif; font-size:0.9rem; font-weight:700; margin-bottom:8px;">Услуг пока нет</p>
      <p style="font-size:0.85rem;">Добавьте первую услугу через админ-панель</p>
    </div>
  @else
    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:32px;">
      @foreach($services as $service)
        <a href="/services/{{ $service->slug }}" style="display:flex; flex-direction:column; background:var(--card); border:1px solid var(--border); border-radius:8px; overflow:hidden; text-decoration:none; color:inherit; transition:box-shadow 0.2s, transform 0.2s;">

          @if($service->images && count($service->images) > 0)
            <div style="height:160px; background:url('/storage/{{ $service->images[0] }}') center/cover no-repeat;"></div>
          @else
            <div style="height:100px; background:var(--ink); display:flex; align-items:center; justify-content:center; font-size:2.5rem;">
              {{ $service->category?->icon ?? '🔧' }}
            </div>
          @endif

          <div style="padding:20px; flex:1; display:flex; flex-direction:column; gap:8px;">
            <span style="font-size:0.68rem; color:var(--accent); font-weight:600; text-transform:uppercase; letter-spacing:0.1em;">
              {{ $service->category?->name ?? 'Услуга' }}
            </span>
            <div style="font-family:'Unbounded',sans-serif; font-size:0.88rem; font-weight:700; line-height:1.3;">
              {{ $service->title }}
            </div>
            <div style="font-size:0.82rem; color:var(--muted); line-height:1.6; flex:1;">
              {!! Str::limit($service->description, 100) !!}
            </div>
            <div style="font-size:0.78rem; color:var(--muted); margin-top:4px; padding-top:12px; border-top:1px solid var(--border);">
              👤 {{ $service->contact_name }}
              @if($service->contact_phone)
                · 📞 {{ $service->contact_phone }}
              @endif
            </div>
          </div>
        </a>
      @endforeach
    </div>

    {{ $services->links() }}
  @endif
</section>

</div>

<style>
  a[href^="/services/"]:hover {
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    transform: translateY(-2px);
  }
</style>

@endsection
