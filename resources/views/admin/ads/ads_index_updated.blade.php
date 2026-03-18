@extends('layouts.admin')
@section('title', 'Объявления')
@section('admin_content')

{{-- ФИЛЬТРЫ --}}
<div style="display:flex; gap:0; overflow-x:auto; background:var(--card); border:1px solid var(--border); border-radius:8px; overflow:hidden; margin-bottom:24px; -webkit-overflow-scrolling:touch;">

  @php
    $tabs = [
      'pending'  => ['label' => '⏳ На модерации', 'color' => '#e65100'],
      'approved' => ['label' => '✓ Активные',      'color' => '#2e7d32'],
      'expired'  => ['label' => '⚠️ Истекшие',     'color' => '#dc3545'],
      'rejected' => ['label' => '✕ Отклонённые',   'color' => '#721c24'],
      'archived' => ['label' => '📦 Архив',         'color' => 'var(--muted)'],
    ];
  @endphp

  @foreach($tabs as $key => $tab)
    <a href="?filter={{ $key }}"
      style="display:inline-flex; align-items:center; gap:6px; padding:14px 18px; font-size:0.75rem; font-weight:600; text-decoration:none; white-space:nowrap; border-right:1px solid var(--border); transition:background 0.15s;
      color:{{ $filter === $key ? $tab['color'] : 'var(--muted)' }};
      background:{{ $filter === $key ? 'var(--paper)' : 'transparent' }};
      border-bottom:{{ $filter === $key ? '2px solid '.$tab['color'] : '2px solid transparent' }};">
      {{ $tab['label'] }}
      @if($counts[$key] > 0)
        <span style="background:{{ $filter === $key ? $tab['color'] : 'var(--border)' }}; color:{{ $filter === $key ? '#fff' : 'var(--muted)' }}; padding:1px 7px; border-radius:10px; font-size:0.68rem; font-weight:700;">
          {{ $counts[$key] }}
        </span>
      @endif
    </a>
  @endforeach
</div>

{{-- ПОИСК И ФИЛЬТР ПО КАТЕГОРИИ --}}
<div style="display:flex; gap:12px; margin-bottom:20px; flex-wrap:wrap;">
  <form method="GET" action="/admin/ads" style="display:flex; gap:8px; flex:1; min-width:200px;">
    <input type="hidden" name="filter" value="{{ $filter }}">
    <input type="text" name="q" value="{{ request('q') }}"
      placeholder="Поиск по названию..."
      class="form-input" style="flex:1;">
    <select name="category" class="form-select" style="width:auto;">
      <option value="">Все категории</option>
      @foreach($categories as $cat)
        <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>
          {{ $cat->icon }} {{ $cat->name }}
        </option>
      @endforeach
    </select>
    <button type="submit" class="btn btn-primary btn-sm">Найти</button>
    @if(request('q') || request('category'))
      <a href="?filter={{ $filter }}" class="btn btn-outline btn-sm">✕</a>
    @endif
  </form>
</div>

{{-- СПИСОК --}}
@if($ads->isEmpty())
  <div style="padding:48px; text-align:center; background:var(--card); border:1px solid var(--border); border-radius:8px; color:var(--muted);">
    <div style="font-size:2.5rem; margin-bottom:12px;">
      {{ $filter === 'pending' ? '✅' : ($filter === 'archived' ? '📦' : '📭') }}
    </div>
    <p style="font-family:'Unbounded',sans-serif; font-size:0.85rem; font-weight:700;">
      {{ $filter === 'pending' ? 'Очередь пуста' : 'Нет объявлений' }}
    </p>
  </div>
@else
  <div style="overflow-x:auto; -webkit-overflow-scrolling:touch;">
  <table class="admin-table" style="min-width:500px;">
    <thead>
      <tr>
        <th>Объявление</th>
        <th>Категория</th>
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
            <div style="font-weight:500; margin-bottom:2px;">{{ Str::limit($ad->title, 50) }}</div>
            @if($ad->reject_reason)
              <div style="font-size:0.72rem; color:#dc3545; margin-bottom:4px;">{{ Str::limit($ad->reject_reason, 60) }}</div>
            @endif
            <div style="display:flex; gap:6px; flex-wrap:wrap; margin-top:6px;">
              <a href="/admin/ads/{{ $ad->id }}" class="btn btn-outline btn-sm">👁 Подробнее</a>
              @if(auth()->user()->canAccess('ads', 'can_edit'))
                @if($filter === 'pending')
                  <form action="/admin/ads/{{ $ad->id }}/approve" method="POST" style="display:inline;">
                    @csrf @method('PUT')
                    <button type="submit" class="btn btn-success btn-sm">✓</button>
                  </form>
                @endif
                @if(in_array($filter, ['approved', 'expired']))
                  <form action="/admin/ads/{{ $ad->id }}/archive" method="POST" style="display:inline;">
                    @csrf @method('PUT')
                    <button type="submit" class="btn btn-outline btn-sm">📦 В архив</button>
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
          <td style="color:var(--muted); font-size:0.82rem;">{{ $ad->category?->icon }} {{ $ad->category?->name ?? '—' }}</td>
          <td style="font-size:0.82rem;">
            <div>{{ $ad->contact_name }}</div>
            @if($ad->contact_phone)
              <div style="color:var(--muted);">{{ $ad->contact_phone }}</div>
            @endif
          </td>
          <td style="font-family:'Unbounded',sans-serif; font-size:0.85rem; font-weight:700; color:var(--accent);">
            {{ $ad->display_price }}
          </td>
          <td style="font-size:0.8rem; color:var(--muted);">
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
  </div>

  <div style="margin-top:16px;">{{ $ads->links() }}</div>
@endif

@endsection
