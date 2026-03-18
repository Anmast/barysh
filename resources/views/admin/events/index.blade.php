@extends('layouts.admin')
@section('title', 'События')
@section('admin_content')

<div class="admin-section-header">
  <div class="admin-section-title">Все события ({{ $events->total() }})</div>
  @if(auth()->user()->canAccess('events', 'can_create'))
    <a href="/admin/events/create" class="btn btn-accent">+ Добавить событие</a>
  @endif
</div>

<div style="overflow-x:auto; -webkit-overflow-scrolling:touch;">
<table class="admin-table" style="min-width:500px;">
  <thead>
    <tr>
      <th>Название</th>
      <th>Дата</th>
      <th>Место</th>
      <th>Цена</th>
      <th>Статус</th>
    </tr>
  </thead>
  <tbody>
    @forelse($events as $event)
      <tr>
        <td>
          <div style="font-weight:500; margin-bottom:4px;">{{ Str::limit($event->title, 50) }}</div>
          <div style="display:flex; gap:6px; flex-wrap:wrap; margin-top:6px;">
            @if(auth()->user()->canAccess('events', 'can_edit'))
              <a href="/admin/events/{{ $event->id }}/edit" class="btn btn-outline btn-sm">✏️ Редактировать</a>
            @endif
            @if(auth()->user()->canAccess('events', 'can_delete'))
              <form action="/admin/events/{{ $event->id }}" method="POST" onsubmit="return confirm('Удалить?')" style="display:inline;">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">✕</button>
              </form>
            @endif
          </div>
        </td>
        <td style="font-size:0.82rem; white-space:nowrap;">{{ $event->starts_at->format('d.m.Y H:i') }}</td>
        <td style="font-size:0.82rem; color:var(--muted);">{{ $event->location }}</td>
        <td style="font-size:0.82rem;">
          @if($event->is_free)
            <span style="color:#4caf50; font-weight:500;">Бесплатно</span>
          @else
            {{ number_format($event->price, 0, '.', ' ') }} ₽
          @endif
        </td>
        <td><span class="badge badge-{{ $event->status }}">{{ $event->status }}</span></td>
      </tr>
    @empty
      <tr>
        <td colspan="5" style="text-align:center; padding:48px; color:var(--muted);">
          Событий пока нет. <a href="/admin/events/create" style="color:var(--accent);">Добавить первое →</a>
        </td>
      </tr>
    @endforelse
  </tbody>
</table>
</div>

<div style="margin-top:24px;">{{ $events->links() }}</div>

@endsection
