@extends('layouts.admin')
@section('title', 'Объявления')
@section('admin_content')

<div class="cat-layout">

  @include('admin.partials.category_sidebar', [
    'sectionType'    => 'ads',
    'categories'     => $categories,
    'currentCatSlug' => $currentCatSlug,
    'baseUrl'        => '/admin/ads',
    'totalCount'     => $totalCount,
  ])

  <div class="cat-content">

    {{-- Кнопка создания --}}
    @if(auth()->user()->isAdmin() || auth()->user()->canAccess('ads', 'can_create'))
      <div style="padding:12px 16px; border-bottom:1px solid var(--border); display:flex; justify-content:flex-end;">
        <a href="/admin/ads/create" class="btn btn-accent btn-sm">+ Создать объявление</a>
      </div>
    @endif

    {{-- Табы статусов --}}
    @php
      $tabs = [
        'pending'  => ['label' => '⏳ На модерации', 'color' => '#e65100'],
        'approved' => ['label' => '✓ Активные',      'color' => '#2e7d32'],
        'expired'  => ['label' => '⚠️ Истекшие',     'color' => '#dc3545'],
        'rejected' => ['label' => '✕ Отклонённые',   'color' => '#721c24'],
        'archived' => ['label' => '📦 Архив',         'color' => 'var(--muted)'],
      ];
    @endphp
    <div style="display:flex; overflow-x:auto; -webkit-overflow-scrolling:touch; border-bottom:1px solid var(--border); flex-shrink:0; background:var(--paper);">
      @foreach($tabs as $key => $tab)
        <a href="?filter={{ $key }}{{ $currentCatSlug ? '&category='.$currentCatSlug : '' }}"
           style="display:inline-flex; align-items:center; gap:6px; padding:12px 16px; font-size:0.73rem; font-weight:600; text-decoration:none; white-space:nowrap; border-right:1px solid var(--border); transition:background 0.15s;
           color:{{ $filter === $key ? $tab['color'] : 'var(--muted)' }};
           background:{{ $filter === $key ? 'var(--card)' : 'transparent' }};
           border-bottom:{{ $filter === $key ? '2px solid '.$tab['color'] : '2px solid transparent' }};">
          {{ $tab['label'] }}
          @if($counts[$key] > 0)
            <span style="background:{{ $filter === $key ? $tab['color'] : 'var(--border)' }}; color:{{ $filter === $key ? '#fff' : 'var(--muted)' }}; padding:1px 7px; border-radius:10px; font-size:0.65rem; font-weight:700;">
              {{ $counts[$key] }}
            </span>
          @endif
        </a>
      @endforeach
    </div>

    {{-- Toolbar: поиск + доп фильтры --}}
    <div class="cat-toolbar" style="border-bottom:1px solid var(--border);">
      <div class="cat-toolbar-title">
        @if($currentCatSlug)
          {{ $categories->firstWhere('slug', $currentCatSlug)?->name ?? 'Категория' }}
        @else
          {{ $tabs[$filter]['label'] }}
        @endif
        <span class="cat-toolbar-count">({{ $ads->total() }})</span>
      </div>
      <div class="cat-toolbar-actions">
        <form method="GET" action="/admin/ads" style="display:flex; gap:6px; align-items:center;">
          <input type="hidden" name="filter" value="{{ $filter }}">
          @if($currentCatSlug)<input type="hidden" name="category" value="{{ $currentCatSlug }}">@endif
          <input type="text" name="q" value="{{ request('q') }}" placeholder="Поиск..." class="form-input cat-search">
          <button type="submit" class="btn btn-outline btn-sm">🔍</button>
          @if(request('q'))
            <a href="?filter={{ $filter }}{{ $currentCatSlug ? '&category='.$currentCatSlug : '' }}" class="btn btn-outline btn-sm">✕</a>
          @endif
        </form>
      </div>
    </div>

    {{-- Таблица --}}
    <div class="cat-table-wrap">
      @if($ads->isEmpty())
        <div class="cat-empty">
          <div class="cat-empty-icon">{{ $filter === 'pending' ? '✅' : ($filter === 'archived' ? '📦' : '📭') }}</div>
          <p class="cat-empty-title">{{ $filter === 'pending' ? 'Очередь пуста' : 'Нет объявлений' }}</p>
        </div>
      @else
        <table class="admin-table cat-table">
          <thead>
            <tr>
              <th>Объявление</th>
              <th>Контакт</th>
              <th>Цена</th>
              <th>
                @if($filter === 'expired') Истекло
                @elseif($filter === 'archived') В архиве
                @elseif($filter === 'approved') Истекает
                @else Подано
                @endif
              </th>
            </tr>
          </thead>
          <tbody>
            @foreach($ads as $ad)
              <tr>
                <td>
                  <div style="font-weight:500; margin-bottom:3px;">{{ Str::limit($ad->title, 55) }}</div>
                  <div style="font-size:0.68rem; color:var(--muted); margin-bottom:4px;">
                    {{ $ad->category?->icon }} {{ $ad->category?->name ?? '—' }}
                  </div>
                  @if($ad->reject_reason)
                    <div style="font-size:0.72rem; color:#dc3545; margin-bottom:4px;">{{ Str::limit($ad->reject_reason, 60) }}</div>
                  @endif
                  <div style="display:flex; gap:5px; flex-wrap:wrap; margin-top:6px;">
                    <a href="/admin/ads/{{ $ad->id }}" class="btn btn-outline btn-sm">👁</a>
                    @if(auth()->user()->canAccess('ads', 'can_edit'))
                      <a href="/admin/ads/{{ $ad->id }}/edit" class="btn btn-outline btn-sm">✏️</a>
                      @if($filter === 'pending')
                        <form action="/admin/ads/{{ $ad->id }}/approve" method="POST" style="display:inline;">
                          @csrf @method('PUT')
                          <button type="submit" class="btn btn-success btn-sm">✓ Одобрить</button>
                        </form>
                      @endif
                      @if(in_array($filter, ['approved', 'expired']))
                        <form action="/admin/ads/{{ $ad->id }}/archive" method="POST" style="display:inline;">
                          @csrf @method('PUT')
                          <button type="submit" class="btn btn-outline btn-sm">📦 Архив</button>
                        </form>
                      @endif
                      @if($filter === 'archived')
                        <form action="/admin/ads/{{ $ad->id }}/approve" method="POST" style="display:inline;">
                          @csrf @method('PUT')
                          <button type="submit" class="btn btn-success btn-sm">↩ Восстановить</button>
                        </form>
                      @endif
                    @endif
                    @if(auth()->user()->canAccess('ads', 'can_delete'))
                      <form action="/admin/ads/{{ $ad->id }}/delete" method="POST" onsubmit="return confirm('Удалить навсегда?')" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                      </form>
                    @endif
                  </div>
                </td>
                <td style="font-size:0.82rem;">
                  <div>{{ $ad->contact_name }}</div>
                  @if($ad->contact_phone)
                    <div style="color:var(--muted);">{{ $ad->contact_phone }}</div>
                  @endif
                </td>
                <td style="font-family:'Unbounded',sans-serif; font-size:0.85rem; font-weight:700; color:var(--accent); white-space:nowrap;">
                  {{ $ad->display_price }}
                </td>
                <td style="font-size:0.78rem; color:var(--muted); white-space:nowrap;">
                  @if($filter === 'archived')
                    {{ $ad->archived_at?->format('d.m.Y') }}
                  @elseif($filter === 'approved' || $filter === 'expired')
                    {{ $ad->expires_at?->format('d.m.Y') ?? '—' }}
                  @else
                    {{ $ad->created_at->diffForHumans() }}
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @endif
    </div>

    @if($ads->hasPages())
      <div class="cat-pagination">{{ $ads->links() }}</div>
    @endif

  </div>
</div>

@include('admin.partials.category_layout_styles')
@endsection
