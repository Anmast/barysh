@extends('layouts.admin')
@section('title', 'Новости')
@section('admin_content')

<div class="cat-layout">

  {{-- ЛЕВАЯ ПАНЕЛЬ — Категории --}}
  @include('admin.partials.category_sidebar', [
    'sectionType'    => 'news',
    'categories'     => $categories,
    'currentCatSlug' => $currentCatSlug,
    'baseUrl'        => '/admin/news',
    'totalCount'     => $totalCount,
  ])

  {{-- ПРАВАЯ ПАНЕЛЬ — Контент --}}
  <div class="cat-content">

    {{-- Toolbar --}}
    <div class="cat-toolbar">
      <div class="cat-toolbar-title">
        @if($currentCatSlug)
          {{ $categories->firstWhere('slug', $currentCatSlug)?->name ?? 'Категория' }}
        @else
          Все новости
        @endif
        <span class="cat-toolbar-count">({{ $posts->total() }})</span>
      </div>
      <div class="cat-toolbar-actions">
        <form method="GET" action="/admin/news" style="display:flex; gap:6px; align-items:center;">
          @if($currentCatSlug)<input type="hidden" name="category" value="{{ $currentCatSlug }}">@endif
          @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
          <input type="text" name="q" value="{{ request('q') }}" placeholder="Поиск..." class="form-input cat-search">
          <button type="submit" class="btn btn-outline btn-sm">🔍</button>
          @if(request('q'))<a href="/admin/news?{{ $currentCatSlug ? 'category='.$currentCatSlug : '' }}" class="btn btn-outline btn-sm">✕</a>@endif
        </form>
        <div class="status-tabs">
          @foreach(['' => 'Все', 'published' => 'Опубл.', 'draft' => 'Черн.'] as $val => $label)
            <a href="/admin/news?{{ http_build_query(array_filter(['category' => $currentCatSlug, 'q' => request('q'), 'status' => $val], fn($v) => $v !== null && $v !== '')) }}"
               class="status-tab {{ request('status', '') === $val ? 'status-tab-active' : '' }}">{{ $label }}</a>
          @endforeach
        </div>
        @if(auth()->user()->canAccess('news', 'can_create'))
          <a href="/admin/news/create" class="btn btn-accent btn-sm">+ Новость</a>
        @endif
      </div>
    </div>

    {{-- Таблица --}}
    <div class="cat-table-wrap">
      @if($posts->isEmpty())
        <div class="cat-empty">
          <div class="cat-empty-icon">📭</div>
          <p class="cat-empty-title">Новостей нет</p>
          @if(auth()->user()->canAccess('news', 'can_create'))
            <a href="/admin/news/create" class="btn btn-accent btn-sm">+ Написать первую</a>
          @endif
        </div>
      @else
        <table class="admin-table cat-table">
          <thead>
            <tr>
              <th>Заголовок</th>
              <th>Автор</th>
              <th>Статус</th>
              <th>Дата</th>
            </tr>
          </thead>
          <tbody>
            @foreach($posts as $post)
              <tr>
                <td>
                  <div style="display:flex; align-items:flex-start; gap:10px;">
                    @if($post->cover_image)
                      <img src="/storage/{{ $post->cover_image }}" style="width:44px; height:30px; object-fit:cover; border-radius:3px; flex-shrink:0; margin-top:2px;">
                    @endif
                    <div>
                      <div style="font-weight:500; margin-bottom:3px; line-height:1.35;">{{ Str::limit($post->title, 70) }}</div>
                      @if($post->is_featured)
                        <span style="font-size:0.65rem; color:var(--accent); font-weight:600; margin-right:4px;">★ ГЛАВНАЯ</span>
                      @endif
                      @if($post->category)
                        <span style="font-size:0.65rem; color:var(--muted);">{{ $post->category->name }}</span>
                      @endif
                      <div style="display:flex; gap:5px; flex-wrap:wrap; margin-top:7px;">
                        @if(auth()->user()->canAccess('news', 'can_edit'))
                          <a href="/admin/news/{{ $post->id }}/edit" class="btn btn-outline btn-sm">✏️ Ред.</a>
                        @endif
                        @if($post->category)
                          <a href="/news/{{ $post->category->slug }}/{{ $post->slug }}" target="_blank" class="btn btn-outline btn-sm">↗</a>
                        @endif
                        @if(auth()->user()->canAccess('news', 'can_delete'))
                          <form action="/admin/news/{{ $post->id }}" method="POST" onsubmit="return confirm('Удалить?')" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">✕</button>
                          </form>
                        @endif
                      </div>
                    </div>
                  </div>
                </td>
                <td style="color:var(--muted); font-size:0.8rem; white-space:nowrap;">{{ $post->author?->name }}</td>
                <td>
                  <span class="badge badge-{{ $post->status }}">
                    {{ match($post->status) { 'published' => 'Опубл.', 'draft' => 'Черн.', default => $post->status } }}
                  </span>
                </td>
                <td style="color:var(--muted); font-size:0.78rem; white-space:nowrap;">
                  {{ $post->published_at?->format('d.m.Y') ?? $post->updated_at->format('d.m.Y') }}
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @endif
    </div>

    @if($posts->hasPages())
      <div class="cat-pagination">{{ $posts->links() }}</div>
    @endif

  </div>
</div>

@include('admin.partials.category_layout_styles')
@endsection
