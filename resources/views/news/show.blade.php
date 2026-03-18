

{{-- ============================================================ --}}
{{-- resources/views/news/show.blade.php --}}
{{-- ============================================================ --}}
@extends('layouts.app')
@section('title', $post->title . ' — Барыш Online')
@section('seo_title', $post->seo_title ?: $post->title)
@section('seo_description', $post->seo_description ?: $post->excerpt)
@section('seo_keywords', $post->seo_keywords ?: ($post->category?->name . ', Барыш, ' . $post->author?->name))
@section('og_image', $post->og_image ? asset('storage/'.$post->og_image) : ($post->cover_image ? asset('storage/'.$post->cover_image) : ''))
@section('og_type', 'article')
@if($post->canonical_url)
  @section('canonical', $post->canonical_url)
@endif
@section('description', $post->excerpt)
@section('og_image', $post->cover_image ? asset('storage/'.$post->cover_image) : '')
@section('content')

<div style="padding-top: 72px;">
    
@include('partials.breadcrumbs', ['items' => [
  ['title' => 'Новости', 'url' => '/news'],
  ['title' => $post->category?->name, 'url' => '/news/'.$post->category?->slug],
  ['title' => $post->title],
]])

{{-- HERO --}}
<section style="padding:0; background:var(--ink); color:#fff; position:relative; min-height:400px; display:flex; align-items:flex-end;">
  @if($post->cover_image)
    <div style="position:absolute; inset:0; background:url('/storage/{{ $post->cover_image }}') center/cover no-repeat; opacity:0.35;"></div>
  @endif
  <div style="position:relative; padding:64px; max-width:800px;">
    <div style="margin-bottom:16px;">
      <a href="/news" style="color:rgba(255,255,255,0.5); text-decoration:none; font-size:0.78rem; letter-spacing:0.1em; text-transform:uppercase;">← Все новости</a>
      @if($post->category)
        <span style="color:rgba(255,255,255,0.3); margin:0 8px;">·</span>
        <a href="/news/{{ $post->category->slug }}" style="color:#f5c88a; text-decoration:none; font-size:0.78rem; letter-spacing:0.1em; text-transform:uppercase;">{{ $post->category->name }}</a>
      @endif
    </div>
    <h1 style="font-family:'Unbounded',sans-serif; font-weight:900; font-size:clamp(1.6rem,4vw,2.8rem); line-height:1.1; letter-spacing:-0.02em; margin-bottom:20px;">
      {{ $post->title }}
    </h1>
    <div style="display:flex; align-items:center; gap:20px; font-size:0.82rem; color:rgba(255,255,255,0.5);">
      <span>{{ $post->published_at?->format('d F Y') }}</span>
      <span>·</span>
      <span>{{ $post->author?->name }}</span>
      <span>·</span>
      <span>{{ $post->views }} просмотров</span>
    </div>
  </div>
</section>

{{-- CONTENT --}}
<section style="padding:64px; display:grid; grid-template-columns:1fr 320px; gap:48px; align-items:start;">

  {{-- ARTICLE --}}
  <article>
    @if($post->excerpt)
      <p style="font-size:1.1rem; font-weight:300; line-height:1.8; color:var(--muted); margin-bottom:32px; padding-bottom:32px; border-bottom:1px solid var(--border);">
        {{ $post->excerpt }}
      </p>
    @endif

    <div style="font-size:0.95rem; line-height:1.85; color:#2a2a3e;" class="article-body">
      {!! $post->body !!}
    </div>

    @include('partials.comments', ['model' => $post, 'type' => 'post'])
  </article>

  {{-- SIDEBAR --}}
  <aside>
    {{-- Related --}}
    @if($related->count() > 0)
      <div style="background:var(--card); border:1px solid var(--border); border-radius:8px; padding:24px; margin-bottom:24px;">
        <div style="font-family:'Unbounded',sans-serif; font-size:0.75rem; font-weight:700; letter-spacing:0.1em; text-transform:uppercase; margin-bottom:16px; color:var(--muted);">Читайте также</div>
        @foreach($related as $item)
          <a href="/news/{{ $item->category?->slug ?? 'news' }}/{{ $item->slug }}" style="display:block; text-decoration:none; color:inherit; padding:12px 0; border-bottom:1px solid var(--border);">
            @if(!$loop->last || $related->count() > 1)
              <div style="font-size:0.72rem; color:var(--accent); font-weight:600; text-transform:uppercase; letter-spacing:0.1em; margin-bottom:4px;">{{ $item->category?->name }}</div>
            @endif
            <div style="font-family:'Unbounded',sans-serif; font-size:0.82rem; font-weight:700; line-height:1.3;">{{ Str::limit($item->title, 60) }}</div>
            <div style="font-size:0.72rem; color:var(--muted); margin-top:4px;">{{ $item->published_at?->format('d F Y') }}</div>
          </a>
        @endforeach
      </div>
    @endif

    {{-- Share --}}
    <div style="background:var(--card); border:1px solid var(--border); border-radius:8px; padding:24px;">
      <div style="font-family:'Unbounded',sans-serif; font-size:0.75rem; font-weight:700; letter-spacing:0.1em; text-transform:uppercase; margin-bottom:16px; color:var(--muted);">Поделиться</div>
      <a href="https://vk.com/share.php?url={{ urlencode(request()->url()) }}" target="_blank" style="display:flex; align-items:center; gap:10px; padding:10px 14px; background:var(--paper); border-radius:6px; text-decoration:none; color:var(--ink); font-size:0.82rem; font-weight:500; margin-bottom:8px;">
        ВКонтакте
      </a>
      <a href="https://t.me/share/url?url={{ urlencode(request()->url()) }}&text={{ urlencode($post->title) }}" target="_blank" style="display:flex; align-items:center; gap:10px; padding:10px 14px; background:var(--paper); border-radius:6px; text-decoration:none; color:var(--ink); font-size:0.82rem; font-weight:500;">
        Telegram
      </a>
    </div>
  </aside>

</section>

</div>

<style>
  .article-body p { margin-bottom: 1.2em; }
  .article-body h2 { font-family: 'Unbounded', sans-serif; font-size: 1.2rem; font-weight: 700; margin: 2em 0 0.8em; }
  .article-body h3 { font-family: 'Unbounded', sans-serif; font-size: 1rem; font-weight: 700; margin: 1.5em 0 0.6em; }
  .article-body ul, .article-body ol { padding-left: 1.5em; margin-bottom: 1.2em; }
  .article-body li { margin-bottom: 0.4em; }
  .article-body img { max-width: 100%; border-radius: 6px; margin: 1em 0; }
  .article-body blockquote { border-left: 3px solid var(--accent); padding-left: 1.2em; color: var(--muted); font-style: italic; margin: 1.5em 0; }
</style>

@include('partials.schema_news')

@endsection
