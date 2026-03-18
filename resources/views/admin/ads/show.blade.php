@extends('layouts.admin')
@section('title', 'Объявление #' . $ad->id)
@section('admin_content')

<div style="margin-bottom:20px; display:flex; align-items:center; gap:10px;">
  <a href="/admin/ads" class="btn btn-outline btn-sm">← Назад</a>
  @if(auth()->user()->canAccess('ads', 'can_edit'))
    <a href="/admin/ads/{{ $ad->id }}/edit" class="btn btn-accent btn-sm">✏️ Редактировать</a>
  @endif
</div>

<div class="form-grid">

  {{-- LEFT: Содержимое --}}
  <div class="form-card">
    <h3>{{ $ad->title }}</h3>

    <div style="display:flex; gap:12px; margin-bottom:20px; flex-wrap:wrap;">
      <span class="badge badge-{{ $ad->status }}">{{ $ad->status }}</span>
      @if($ad->category)
        <span style="font-size:0.8rem; color:var(--muted);">{{ $ad->category->icon }} {{ $ad->category->name }}</span>
      @endif
      <span style="font-size:0.8rem; color:var(--muted);">{{ $ad->created_at->format('d.m.Y H:i') }}</span>
      @if($ad->expires_at)
        <span style="font-size:0.8rem; color:{{ $ad->expires_at->isPast() ? '#dc3545' : 'var(--muted)' }};">
          {{ $ad->expires_at->isPast() ? '⚠️ Истекло' : '⏱ До' }} {{ $ad->expires_at->format('d.m.Y') }}
        </span>
      @endif
    </div>

    <p style="font-size:0.9rem; line-height:1.75; color:var(--muted); white-space:pre-wrap;">{!! $ad->description !!}</p>

    @if($ad->images && count($ad->images) > 0)
      <div style="display:flex; gap:8px; flex-wrap:wrap; margin-top:20px;">
        @foreach($ad->images as $img)
          <img src="/storage/{{ $img }}" style="width:120px; height:90px; object-fit:cover; border-radius:4px;">
        @endforeach
      </div>
    @endif

    @if($ad->reject_reason)
      <div style="margin-top:20px; padding:16px; background:#f8d7da; border-radius:6px; font-size:0.85rem; color:#721c24;">
        <strong>Причина отклонения:</strong> {{ $ad->reject_reason }}
      </div>
    @endif
  </div>

  {{-- RIGHT: Контакты + Действия --}}
  <div>

    {{-- Контакты --}}
    <div class="form-card" style="margin-bottom:16px;">
      <h3>Контакты</h3>
      <div style="font-size:0.85rem; line-height:2; color:var(--muted);">
        <div><strong style="color:var(--ink);">Имя:</strong> {{ $ad->contact_name }}</div>
        @if($ad->contact_phone)
          <div><strong style="color:var(--ink);">Телефон:</strong>
            <a href="tel:{{ $ad->contact_phone }}" style="color:var(--ink);">{{ $ad->contact_phone }}</a>
          </div>
        @endif
        @if($ad->contact_email)
          <div><strong style="color:var(--ink);">Email:</strong>
            <a href="mailto:{{ $ad->contact_email }}" style="color:var(--accent);">{{ $ad->contact_email }}</a>
          </div>
        @endif
        <div style="margin-top:12px;">
          <strong style="color:var(--ink);">Цена:</strong>
          <span style="font-family:'Unbounded',sans-serif; font-weight:700; color:var(--accent);">{{ $ad->display_price }}</span>
        </div>
      </div>
    </div>

    {{-- Действия --}}
    @if(auth()->user()->canAccess('ads', 'can_edit'))
    <div class="form-card">
      <h3>Действия</h3>

      {{-- Одобрить (только для pending) --}}
      @if($ad->status === 'pending')
        <form action="/admin/ads/{{ $ad->id }}/approve" method="POST" style="margin-bottom:12px;">
          @csrf @method('PUT')
          <button type="submit" class="btn btn-success" style="width:100%;">✓ Одобрить и опубликовать</button>
        </form>
      @endif

      {{-- Продлить (только для approved) --}}
      @if($ad->status === 'approved')
        <form action="/admin/ads/{{ $ad->id }}/extend" method="POST" style="margin-bottom:12px;">
          @csrf @method('PUT')
          <div class="form-group">
            <label class="form-label">Продлить на</label>
            <select name="days" class="form-select">
              <option value="7">7 дней</option>
              <option value="14">14 дней</option>
              <option value="30" selected>30 дней</option>
              <option value="60">60 дней</option>
              <option value="90">90 дней</option>
            </select>
          </div>
          <button type="submit" class="btn btn-outline" style="width:100%;">🔄 Продлить</button>
        </form>
      @endif

      {{-- Отклонить (для pending и approved) --}}
      @if(in_array($ad->status, ['pending', 'approved']))
        <form action="/admin/ads/{{ $ad->id }}/reject" method="POST" style="margin-bottom:12px;">
          @csrf @method('PUT')
          <div class="form-group">
            <label class="form-label">Причина отклонения *</label>
            <textarea name="reason" class="form-textarea" style="min-height:80px;" required
              placeholder="Объясните причину..."></textarea>
          </div>
          <button type="submit" class="btn btn-danger" style="width:100%;">✕ Отклонить</button>
        </form>
      @endif

      {{-- Повторно одобрить (для rejected) --}}
      @if($ad->status === 'rejected')
        <form action="/admin/ads/{{ $ad->id }}/approve" method="POST" style="margin-bottom:12px;">
          @csrf @method('PUT')
          <button type="submit" class="btn btn-success" style="width:100%;">✓ Одобрить повторно</button>
        </form>
      @endif

    </div>
    @endif

    {{-- Удаление --}}
    @if(auth()->user()->canAccess('ads', 'can_delete'))
    <div class="form-card" style="margin-top:16px; border-left:3px solid #dc3545;">
      <h3 style="color:#dc3545;">Опасная зона</h3>
      <form action="/admin/ads/{{ $ad->id }}/delete" method="POST" onsubmit="return confirm('Удалить объявление навсегда?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-danger" style="width:100%;">🗑️ Удалить навсегда</button>
      </form>
    </div>
    @endif

  </div>
</div>

@endsection
