
{{-- ============================================================ --}}
{{-- resources/views/ads/show.blade.php --}}
{{-- ============================================================ --}}
@extends('layouts.app')
@section('title', $ad->title . ' — Барыш Online')
@section('content')

<div style="padding-top: 72px;">
    
@include('partials.breadcrumbs', ['items' => [
  ['title' => 'Объявления', 'url' => '/ads'],
  ['title' => $ad->category?->name, 'url' => '/ads?category='.$ad->category?->slug],
  ['title' => $ad->title],
]])
    
<section style="padding: 48px 64px; display:grid; grid-template-columns:1fr 360px; gap:40px; align-items:start;">

  {{-- LEFT --}}
  <div>
    <div style="margin-bottom:20px;">
      <a href="/ads" style="color:var(--muted); text-decoration:none; font-size:0.78rem; letter-spacing:0.1em; text-transform:uppercase;">← Все объявления</a>
      <span style="color:var(--border); margin:0 8px;">·</span>
      <span style="color:var(--accent); font-size:0.78rem; font-weight:600; text-transform:uppercase; letter-spacing:0.1em;">
        {{ $ad->category?->icon }} {{ $ad->category?->name }}
      </span>
    </div>

    <h1 style="font-family:'Unbounded',sans-serif; font-weight:900; font-size:clamp(1.4rem,3vw,2rem); line-height:1.15; letter-spacing:-0.02em; margin-bottom:16px;">
      {{ $ad->title }}
    </h1>

    <div style="font-size:0.78rem; color:var(--muted); margin-bottom:32px;">
      Подано {{ $ad->created_at->format('d F Y') }}
      @if($ad->expires_at) · Действует до {{ $ad->expires_at->format('d.m.Y') }} @endif
    </div>

    {{-- Images --}}
    @if($ad->images && count($ad->images) > 0)
      <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:8px; margin-bottom:32px;">
        @foreach($ad->images as $img)
          <img src="/storage/{{ $img }}" style="width:100%; height:180px; object-fit:cover; border-radius:6px; cursor:pointer;">
        @endforeach
      </div>
    @endif

    {{-- Description --}}
    <div style="font-size:0.95rem; line-height:1.85; color:#2a2a3e; white-space:pre-wrap;">{!! $ad->description !!}</div>
  </div>

  {{-- RIGHT --}}
  <div style="position:sticky; top:90px;">
    <div style="background:var(--card); border:1px solid var(--border); border-radius:8px; padding:28px; margin-bottom:16px;">
      <div style="font-family:'Unbounded',sans-serif; font-size:1.6rem; font-weight:900; color:var(--accent); margin-bottom:20px;">
        {{ $ad->display_price }}
      </div>

      <div style="font-size:0.85rem; line-height:2.2; border-top:1px solid var(--border); padding-top:16px;">
        <div style="display:flex; justify-content:space-between;">
          <span style="color:var(--muted);">Продавец</span>
          <span style="font-weight:500;">{{ $ad->contact_name }}</span>
        </div>
        @if($ad->contact_phone)
          <div style="display:flex; justify-content:space-between;">
            <span style="color:var(--muted);">Телефон</span>
            <a href="tel:{{ $ad->contact_phone }}" style="font-weight:500; color:var(--ink); text-decoration:none;">{{ $ad->contact_phone }}</a>
          </div>
        @endif
        @if($ad->contact_email)
          <div style="display:flex; justify-content:space-between;">
            <span style="color:var(--muted);">Email</span>
            <a href="mailto:{{ $ad->contact_email }}" style="font-weight:500; color:var(--accent); text-decoration:none;">{{ $ad->contact_email }}</a>
          </div>
        @endif
      </div>

      @if($ad->contact_phone)
        <a href="tel:{{ $ad->contact_phone }}" class="btn-primary" style="display:block; text-align:center; margin-top:20px; background:var(--accent);">
          📞 Позвонить
        </a>
      @endif
    </div>

    <a href="/ads/create" style="display:block; text-align:center; padding:12px; border:1.5px solid var(--border); border-radius:8px; font-size:0.8rem; color:var(--muted); text-decoration:none; transition:all 0.2s;">
      + Подать своё объявление
    </a>
  </div>

</section>
</div>

@include('partials.schema_ad')

@endsection
