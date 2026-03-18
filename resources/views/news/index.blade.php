@extends('layouts.app')
@section('title', isset($category) ? ($category->seo_title ?: $category->name . ' — Новости Барыша') : 'Новости — Барыш Online')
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
      <div class="section-label" style="color:#f5c88a;">Актуально</div>
      <h1 class="section-title" style="color:var(--paper);">
        {{ isset($category) ? ($category->h1 ?: $category->name) : 'Новости города' }}
      </h1>
    </div>
    <p style="font-size:0.85rem; color:rgba(255,255,255,0.45); max-width:300px; line-height:1.6; text-align:right; position:relative;">
      {{ isset($category) && $category->slogan ? $category->slogan : 'Актуальные новости города Барыш' }}
    </p>
  </div>

  {{-- CATEGORY TABS --}}
  <div style="position:relative; display:flex; gap:0; overflow-x:auto; margin-top:24px; border-top:1px solid rgba(255,255,255,0.08);">
    <a href="/news" style="display:inline-flex; align-items:center; padding:14px 20px; font-size:0.75rem; font-weight:500; letter-spacing:0.06em; text-transform:uppercase; color:{{ !request()->segment(2) ? '#fff' : 'rgba(255,255,255,0.45)' }}; text-decoration:none; border-bottom:2px solid {{ !request()->segment(2) ? 'var(--accent)' : 'transparent' }}; white-space:nowrap;">
      Все новости
    </a>
    @foreach($categories as $cat)
      <a href="/news/{{ $cat->slug }}"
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

{{-- NEWS GRID --}}
<section style="padding: 64px;">
  @if($posts->isEmpty())
    <div style="text-align:center; padding:64px; color:var(--muted);">
      <div style="font-size:3rem; margin-bottom:16px;">📰</div>
      <p style="font-family:'Unbounded',sans-serif; font-size:0.9rem; font-weight:700; margin-bottom:8px;">Новостей пока нет</p>
      <p style="font-size:0.85rem;">В этой категории ещё нет публикаций</p>
    </div>
  @else
    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:1px; background:var(--border); border:1px solid var(--border); border-radius:8px; overflow:hidden; margin-bottom:40px;">
      @foreach($posts as $post)
        <a href="/news/{{ $post->category?->slug ?? 'news' }}/{{ $post->slug }}" class="news-card">
          @if($post->cover_image)
            <div style="height:180px; background:url('/storage/{{ $post->cover_image }}') center/cover no-repeat; margin:-32px -32px 16px;"></div>
          @endif
          <span class="news-cat">{{ $post->category?->name ?? 'Новости' }}</span>
          <div class="news-title">{{ $post->title }}</div>
          <div class="news-excerpt">{{ $post->excerpt }}</div>
          <div class="news-date">{{ $post->published_at?->format('d F Y') }}</div>
        </a>
      @endforeach
    </div>

    {{ $posts->links() }}
  @endif
</section>

</div>
@endsection
