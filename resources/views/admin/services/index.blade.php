@extends('layouts.admin')
@section('title', 'Услуги')
@section('admin_content')

<div class="cat-layout">

  @include('admin.partials.category_sidebar', [
    'sectionType'    => 'services',
    'categories'     => $categories,
    'currentCatSlug' => $currentCatSlug,
    'baseUrl'        => '/admin/services',
    'totalCount'     => $totalCount,
  ])

  <div class="cat-content">

    <div class="cat-toolbar">
      <div class="cat-toolbar-title">
        @if($currentCatSlug)
          {{ $categories->firstWhere('slug', $currentCatSlug)?->name ?? 'Категория' }}
        @else
          Все услуги
        @endif
        <span class="cat-toolbar-count">({{ $services->total() }})</span>
      </div>
      <div class="cat-toolbar-actions">
        <form method="GET" action="/admin/services" style="display:flex; gap:6px; align-items:center;">
          @if($currentCatSlug)<input type="hidden" name="category" value="{{ $currentCatSlug }}">@endif
          <input type="text" name="q" value="{{ request('q') }}" placeholder="Поиск..." class="form-input cat-search">
          <button type="submit" class="btn btn-outline btn-sm">🔍</button>
          @if(request('q'))<a href="/admin/services?{{ $currentCatSlug ? 'category='.$currentCatSlug : '' }}" class="btn btn-outline btn-sm">✕</a>@endif
        </form>
        <div class="status-tabs">
          @foreach(['' => 'Все', '1' => 'Активные', '0' => 'Скрытые'] as $val => $label)
            <a href="/admin/services?{{ http_build_query(array_filter(['category' => $currentCatSlug, 'q' => request('q'), 'active' => $val], fn($v) => $v !== null && $v !== '')) }}"
               class="status-tab {{ request('active', '') === $val ? 'status-tab-active' : '' }}">{{ $label }}</a>
          @endforeach
        </div>
        @if(auth()->user()->canAccess('services', 'can_create'))
          <a href="/admin/services/create" class="btn btn-accent btn-sm">+ Услуга</a>
        @endif
      </div>
    </div>

    <div class="cat-table-wrap">
      @if($services->isEmpty())
        <div class="cat-empty">
          <div class="cat-empty-icon">🔧</div>
          <p class="cat-empty-title">Услуг нет</p>
          @if(auth()->user()->canAccess('services', 'can_create'))
            <a href="/admin/services/create" class="btn btn-accent btn-sm">+ Добавить первую</a>
          @endif
        </div>
      @else
        <table class="admin-table cat-table">
          <thead>
            <tr>
              <th>Название</th>
              <th>Контакт</th>
              <th>Статус</th>
            </tr>
          </thead>
          <tbody>
            @foreach($services as $service)
              <tr>
                <td>
                  <div style="font-weight:500; margin-bottom:3px;">{{ Str::limit($service->title, 60) }}</div>
                  @if($service->category)
                    <span style="font-size:0.68rem; color:var(--muted);">{{ $service->category->icon }} {{ $service->category->name }}</span>
                  @endif
                  <div style="display:flex; gap:5px; flex-wrap:wrap; margin-top:7px;">
                    {{-- Кнопка рассмотреть для pending --}}
                    @if(in_array($service->status ?? 'draft', ['pending', 'approved_unpaid']))
                      <a href="/admin/services/{{ $service->id }}/show" class="btn btn-accent btn-sm">👁 Рассмотреть</a>
                    @else
                      <a href="/admin/services/{{ $service->id }}/show" class="btn btn-outline btn-sm">👁 Просмотр</a>
                    @endif
                    @if(auth()->user()->canAccess('services', 'can_edit'))
                      <a href="/admin/services/{{ $service->id }}/edit" class="btn btn-outline btn-sm">✏️</a>
                    @endif
                    @if(auth()->user()->canAccess('services', 'can_delete'))
                      <form action="/admin/services/{{ $service->id }}" method="POST" onsubmit="return confirm('Удалить?')" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">✕</button>
                      </form>
                    @endif
                  </div>
                </td>
                <td style="font-size:0.82rem;">
                  <div>{{ $service->contact_name }}</div>
                  @if($service->contact_phone)
                    <div style="color:var(--muted);">{{ $service->contact_phone }}</div>
                  @endif
                </td>
                <td>
                  @php
                    $statusMap = [
                      'draft'           => ['Черновик',        'badge-archived'],
                      'pending'         => ['На модерации',    'badge-pending'],
                      'approved_unpaid' => ['Ожидает оплаты',  'badge-draft'],
                      'published'       => ['Опубликовано',    'badge-approved'],
                      'rejected'        => ['Отклонено',       'badge-rejected'],
                      'expired'         => ['Истекло',         'badge-archived'],
                    ];
                    $st = $service->status ?? 'draft';
                    [$slabel, $scls] = $statusMap[$st] ?? [$st, 'badge-archived'];
                  @endphp
                  <span class="badge {{ $scls }}">{{ $slabel }}</span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @endif
    </div>

    @if($services->hasPages())
      <div class="cat-pagination">{{ $services->links() }}</div>
    @endif

  </div>
</div>

@include('admin.partials.category_layout_styles')
@endsection
