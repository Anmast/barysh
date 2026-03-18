@extends('layouts.admin')
@section('title', 'Места')
@section('admin_content')

<div class="cat-layout">

  @include('admin.partials.category_sidebar', [
    'sectionType'    => 'places',
    'categories'     => $categories,
    'currentCatSlug' => $currentCatSlug,
    'baseUrl'        => '/admin/places',
    'totalCount'     => $totalCount,
  ])

  <div class="cat-content">

    <div class="cat-toolbar">
      <div class="cat-toolbar-title">
        @if($currentCatSlug)
          {{ $categories->firstWhere('slug', $currentCatSlug)?->name ?? 'Категория' }}
        @else
          Все места
        @endif
        <span class="cat-toolbar-count">({{ $places->total() }})</span>
      </div>
      <div class="cat-toolbar-actions">
        <form method="GET" action="/admin/places" style="display:flex; gap:6px; align-items:center;">
          @if($currentCatSlug)<input type="hidden" name="category" value="{{ $currentCatSlug }}">@endif
          <input type="text" name="q" value="{{ request('q') }}" placeholder="Поиск..." class="form-input cat-search">
          <button type="submit" class="btn btn-outline btn-sm">🔍</button>
          @if(request('q'))<a href="/admin/places?{{ $currentCatSlug ? 'category='.$currentCatSlug : '' }}" class="btn btn-outline btn-sm">✕</a>@endif
        </form>
        <div class="status-tabs">
          @foreach(['' => 'Все', 'active' => 'Активные', 'hidden' => 'Скрытые'] as $val => $label)
            <a href="/admin/places?{{ http_build_query(array_filter(['category' => $currentCatSlug, 'q' => request('q'), 'active' => $val], fn($v) => $v !== null && $v !== '')) }}"
               class="status-tab {{ request('active', '') === $val ? 'status-tab-active' : '' }}">{{ $label }}</a>
          @endforeach
        </div>
        @if(auth()->user()->canAccess('places', 'can_create'))
          <a href="/admin/places/create" class="btn btn-accent btn-sm">+ Место</a>
        @endif
      </div>
    </div>

    <div class="cat-table-wrap">
      @if($places->isEmpty())
        <div class="cat-empty">
          <div class="cat-empty-icon">🗺️</div>
          <p class="cat-empty-title">Мест нет</p>
          @if(auth()->user()->canAccess('places', 'can_create'))
            <a href="/admin/places/create" class="btn btn-accent btn-sm">+ Добавить первое</a>
          @endif
        </div>
      @else
        <table class="admin-table cat-table">
          <thead>
            <tr>
              <th>Название</th>
              <th>Категория</th>
              <th>Координаты</th>
              <th>Статус</th>
            </tr>
          </thead>
          <tbody>
            @foreach($places as $place)
              <tr>
                <td>
                  <div style="display:flex; align-items:center; gap:10px; margin-bottom:4px;">
                    @if($place->cover_image)
                      <img src="/storage/{{ $place->cover_image }}" style="width:40px; height:28px; object-fit:cover; border-radius:3px; flex-shrink:0;">
                    @endif
                    <span style="font-weight:500;">{{ $place->name }}</span>
                  </div>
                  @if($place->address)
                    <div style="font-size:0.72rem; color:var(--muted); margin-bottom:6px;">{{ Str::limit($place->address, 50) }}</div>
                  @endif
                  <div style="display:flex; gap:5px; flex-wrap:wrap;">
                    <a href="/places/{{ $place->slug }}" target="_blank" class="btn btn-outline btn-sm">↗</a>
                    @if(auth()->user()->canAccess('places', 'can_edit'))
                      <a href="/admin/places/{{ $place->id }}/edit" class="btn btn-outline btn-sm">✏️ Ред.</a>
                    @endif
                    @if(auth()->user()->canAccess('places', 'can_delete'))
                      <form action="/admin/places/{{ $place->id }}" method="POST" onsubmit="return confirm('Удалить?')" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">✕</button>
                      </form>
                    @endif
                  </div>
                </td>
                <td style="color:var(--muted); font-size:0.82rem;">{{ $place->category?->icon }} {{ $place->category?->name ?? '—' }}</td>
                <td style="font-size:0.8rem;">
                  @if($place->lat && $place->lng)
                    <span style="color:#4caf50; font-weight:500;">✓ Есть</span>
                  @else
                    <span style="color:#dc3545;">✗ Нет</span>
                  @endif
                </td>
                <td>
                  <span class="badge {{ $place->is_active ? 'badge-published' : 'badge-archived' }}">
                    {{ $place->is_active ? 'Активно' : 'Скрыто' }}
                  </span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @endif
    </div>

    @if($places->hasPages())
      <div class="cat-pagination">{{ $places->links() }}</div>
    @endif

  </div>
</div>

@include('admin.partials.category_layout_styles')
@endsection
