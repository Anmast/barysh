
{{-- ============================================================ --}}
{{-- resources/views/services/show.blade.php --}}
{{-- ============================================================ --}}
@extends('layouts.app')
@section('title', $service->title . ' — Барыш Online')
@section('seo_title', $service->seo_title ?: $service->title . ' в Барыше')
@section('seo_description', $service->seo_description ?: Str::limit(strip_tags($service->description), 160))
@section('seo_keywords', $service->seo_keywords ?: ($service->category?->name . ', услуги Барыш, ' . $service->title))
@section('content')

<div style="padding-top: 72px;">

@include('partials.breadcrumbs', ['items' => [
  ['title' => 'Услуги', 'url' => '/services'],
  ['title' => $service->category?->name, 'url' => '/services?category='.$service->category?->slug],
  ['title' => $service->title],
]])

{{-- HERO --}}
<section style="padding:0; background:var(--ink); color:#fff; position:relative; min-height:260px; display:flex; align-items:flex-end;">
  @if($service->images && count($service->images) > 0)
    <div style="position:absolute; inset:0; background:url('/storage/{{ $service->images[0] }}') center/cover no-repeat; opacity:0.35;"></div>
  @endif
  <div style="position:relative; padding:48px 64px; width:100%;">
    <div style="margin-bottom:12px;">
      <a href="/services" style="color:rgba(255,255,255,0.5); text-decoration:none; font-size:0.75rem; letter-spacing:0.1em; text-transform:uppercase;">← Все услуги</a>
      @if($service->category)
        <span style="color:rgba(255,255,255,0.3); margin:0 8px;">·</span>
        <span style="color:#f5c88a; font-size:0.75rem; font-weight:600; text-transform:uppercase; letter-spacing:0.1em;">
          {{ $service->category->icon }} {{ $service->category->name }}
        </span>
      @endif
    </div>
    <h1 style="font-family:'Unbounded',sans-serif; font-weight:900; font-size:clamp(1.4rem,3vw,2.2rem); line-height:1.1; letter-spacing:-0.02em;">
      {{ $service->title }}
    </h1>
  </div>
</section>

{{-- CONTENT --}}
<section style="padding:48px 64px; display:grid; grid-template-columns:1fr 340px; gap:40px; align-items:start;">

  {{-- LEFT --}}
  <div>
    @if($service->images && count($service->images) > 0)
      <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(200px,1fr)); gap:8px; margin-bottom:32px;">
        @foreach($service->images as $img)
          <img src="/storage/{{ $img }}" style="width:100%; height:160px; object-fit:cover; border-radius:6px;">
        @endforeach
      </div>
    @endif

    <div style="font-size:0.95rem; line-height:1.85; color:#2a2a3e; white-space:pre-wrap;">{!! $service->description !!}}</div>
  </div>

  {{-- RIGHT --}}
  <div style="position:sticky; top:90px;">
    <div style="background:var(--card); border:1px solid var(--border); border-radius:8px; padding:24px;">
      <div style="font-family:'Unbounded',sans-serif; font-size:0.75rem; font-weight:700; letter-spacing:0.1em; text-transform:uppercase; margin-bottom:16px; color:var(--muted);">Контакты</div>

      <div style="font-size:0.88rem; line-height:2.4;">
        <div style="display:flex; gap:12px; border-bottom:1px solid var(--border); padding-bottom:10px; margin-bottom:10px;">
          <span>👤</span>
          <span style="font-weight:500;">{{ $service->contact_name }}</span>
        </div>

        @if($service->contact_phone)
          <div style="display:flex; gap:12px; border-bottom:1px solid var(--border); padding-bottom:10px; margin-bottom:10px;">
            <span>📞</span>
            <a href="tel:{{ $service->contact_phone }}" style="color:var(--ink); text-decoration:none; font-weight:500;">{{ $service->contact_phone }}</a>
          </div>
        @endif

        @if($service->contact_email)
          <div style="display:flex; gap:12px; border-bottom:1px solid var(--border); padding-bottom:10px; margin-bottom:10px;">
            <span>✉️</span>
            <a href="mailto:{{ $service->contact_email }}" style="color:var(--accent); text-decoration:none;">{{ $service->contact_email }}</a>
          </div>
        @endif

        @if($service->website)
          <div style="display:flex; gap:12px;">
            <span>🌐</span>
            <a href="{{ $service->website }}" target="_blank" style="color:var(--accent); text-decoration:none; word-break:break-all;">{{ $service->website }}</a>
          </div>
        @endif
      </div>

      @if($service->contact_phone)
        <a href="tel:{{ $service->contact_phone }}" class="btn-primary" style="display:block; text-align:center; margin-top:20px; background:var(--accent);">
          📞 Позвонить
        </a>
      @endif
    </div>
  </div>

</section>
</div>
@include('partials.schema_service')

@endsection
