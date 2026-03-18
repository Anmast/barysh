@extends('layouts.admin')
@section('title', 'Тарифы услуг')
@section('admin_content')

<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:24px;">
  <p style="font-size:0.85rem; color:var(--muted);">Управление тарифами и сроками размещения услуг</p>
  <a href="/admin/service-tariffs/create" class="btn btn-accent">+ Добавить тариф</a>
</div>

@if($tariffs->isEmpty())
  <div style="padding:48px; text-align:center; background:var(--card); border:1px solid var(--border); border-radius:8px; color:var(--muted);">
    <div style="font-size:2rem; margin-bottom:12px;">💰</div>
    <p style="font-family:'Unbounded',sans-serif; font-size:0.85rem; font-weight:700; margin-bottom:16px;">Тарифов пока нет</p>
    <a href="/admin/service-tariffs/create" class="btn btn-accent">Создать первый тариф</a>
  </div>
@else
  <div style="background:var(--card); border:1px solid var(--border); border-radius:8px; overflow:hidden;">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Тариф</th>
          <th>Срок</th>
          <th>Цена</th>
          <th>Категория</th>
          <th>Тип</th>
          <th>Статус</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @foreach($tariffs as $t)
          <tr>
            <td>
              <div style="font-weight:500;">{{ $t->name }}</div>
              <div style="font-size:0.72rem; color:var(--muted);">{{ $t->slug }}</div>
              @if($t->description)
                <div style="font-size:0.75rem; color:var(--muted); margin-top:2px;">{{ Str::limit($t->description, 50) }}</div>
              @endif
            </td>
            <td style="font-weight:600;">{{ $t->duration_days }} дн.</td>
            <td style="font-family:'Unbounded',sans-serif; font-weight:700; color:{{ $t->price == 0 ? '#2e7d32' : 'var(--accent)' }};">
              {{ $t->price == 0 ? 'Бесплатно' : number_format($t->price, 0, '.', ' ').' ₽' }}
            </td>
            <td style="font-size:0.82rem; color:var(--muted);">
              {{ $t->category ? $t->category->icon.' '.$t->category->name : 'Все категории' }}
            </td>
            <td>
              <div style="display:flex; gap:4px; flex-wrap:wrap;">
                @if($t->is_top)    <span class="badge badge-published">Топ</span> @endif
                @if($t->is_featured && !$t->is_top) <span class="badge badge-pending">Выделенное</span> @endif
                @if(!$t->is_featured && !$t->is_top) <span class="badge badge-archived">Стандарт</span> @endif
              </div>
            </td>
            <td>
              <span class="badge {{ $t->is_active ? 'badge-approved' : 'badge-rejected' }}">
                {{ $t->is_active ? 'Активен' : 'Отключён' }}
              </span>
            </td>
            <td>
              <div style="display:flex; gap:6px;">
                <a href="/admin/service-tariffs/{{ $t->id }}/edit" class="btn btn-outline btn-sm">✏️</a>
                <form action="/admin/service-tariffs/{{ $t->id }}" method="POST"
                  onsubmit="return confirm('Удалить тариф?')" style="display:inline;">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">✕</button>
                </form>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endif

@endsection
