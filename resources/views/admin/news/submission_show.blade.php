@extends('layouts.admin')
@section('title', 'Заявка на новость')
@section('admin_content')

<div style="margin-bottom:20px; display:flex; align-items:center; gap:12px;">
  <a href="/admin/news/submissions" class="btn btn-outline btn-sm">← Назад</a>
  <span class="badge badge-{{ $submission->status }}">
    {{ match($submission->status) { 'pending'=>'На рассмотрении', 'approved'=>'Одобрено', 'rejected'=>'Отклонено', default=>$submission->status } }}
  </span>
</div>

@if($submission->status === 'pending')

  {{-- Форма одобрения — редактор правит текст прямо здесь --}}
  <div class="form-grid">

    <div>
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Редактировать и опубликовать</h3>
        <p style="font-size:0.78rem; color:var(--muted); margin-bottom:20px; line-height:1.5;">
          Отредактируйте текст при необходимости. Можно сохранить как черновик или сразу опубликовать.
        </p>

        <form action="/admin/news/submissions/{{ $submission->id }}/approve" method="POST">
          @csrf @method('PUT')

          @if($errors->any())
            <div class="alert alert-error" style="margin-bottom:16px;">
              @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
          @endif

          <div class="form-group">
            <label class="form-label">Заголовок *</label>
            <input type="text" name="title" required class="form-input"
              value="{{ old('title', $submission->title) }}">
          </div>

          <div class="form-group">
            <label class="form-label">Категория</label>
            <select name="category_id" class="form-select">
              <option value="">— Без категории —</option>
              @foreach($categories as $cat)
                <option value="{{ $cat->id }}"
                  {{ old('category_id', $submission->category_id) == $cat->id ? 'selected' : '' }}>
                  {{ $cat->icon }} {{ $cat->name }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">Текст *</label>
            <textarea name="body" class="form-textarea" required style="min-height:300px;">{{ old('body', $submission->body) }}</textarea>
          </div>

          <div class="form-group">
            <label class="form-label">Опубликовать как</label>
            <select name="status" class="form-select">
              <option value="published">✓ Опубликовать сразу</option>
              <option value="draft">📝 Сохранить как черновик</option>
            </select>
          </div>

          <button type="submit" class="btn btn-success" style="width:100%; justify-content:center;">
            ✓ Одобрить и создать новость
          </button>
        </form>
      </div>
    </div>

    <div>
      {{-- Исходная заявка --}}
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Исходная заявка</h3>
        <div style="font-size:0.78rem; line-height:1.9; color:var(--muted);">
          <div><strong style="color:var(--ink);">Автор:</strong> {{ $submission->user?->name }}</div>
          @if($submission->user?->email)
            <div><strong style="color:var(--ink);">Email:</strong> {{ $submission->user->email }}</div>
          @endif
          <div><strong style="color:var(--ink);">Подано:</strong> {{ $submission->created_at->format('d.m.Y H:i') }}</div>
          @if($submission->source_url)
            <div><strong style="color:var(--ink);">Источник:</strong>
              <a href="{{ $submission->source_url }}" target="_blank" style="color:var(--accent);">
                {{ Str::limit($submission->source_url, 40) }}
              </a>
            </div>
          @endif
        </div>

        @if($submission->cover_image)
          <div style="margin-top:14px;">
            <label class="form-label">Фото</label>
            <img src="/storage/{{ $submission->cover_image }}"
              style="width:100%; border-radius:6px; border:1px solid var(--border);">
          </div>
        @endif
      </div>

      {{-- Отклонить --}}
      <div class="form-card" style="border-left:3px solid #dc3545;">
        <h3 style="color:#dc3545;">Отклонить заявку</h3>
        <form action="/admin/news/submissions/{{ $submission->id }}/reject" method="POST">
          @csrf @method('PUT')
          <div class="form-group">
            <label class="form-label">Причина *</label>
            <textarea name="reject_reason" class="form-textarea" required
              style="min-height:80px;"
              placeholder="Объясните автору почему заявка отклонена..."></textarea>
          </div>
          <button type="submit" class="btn btn-danger" style="width:100%; justify-content:center;"
            onclick="return confirm('Отклонить заявку?')">
            ✕ Отклонить
          </button>
        </form>
      </div>
    </div>

  </div>

@else
  {{-- Уже обработана --}}
  <div class="form-grid">
    <div class="form-card">
      <h3>{{ $submission->title }}</h3>
      <div style="font-size:0.85rem; line-height:1.8; color:var(--muted); margin-top:16px; white-space:pre-wrap;">{!! $submission->body !!}</div>
    </div>

    <div>
      <div class="form-card">
        <h3>Информация</h3>
        <div style="font-size:0.78rem; line-height:2; color:var(--muted);">
          <div><strong style="color:var(--ink);">Автор:</strong> {{ $submission->user?->name }}</div>
          <div><strong style="color:var(--ink);">Статус:</strong>
            {{ match($submission->status) { 'approved'=>'✓ Одобрено', 'rejected'=>'✕ Отклонено', default=>$submission->status } }}
          </div>
          @if($submission->reviewer)
            <div><strong style="color:var(--ink);">Проверил:</strong> {{ $submission->reviewer->name }}</div>
          @endif
          @if($submission->reviewed_at)
            <div><strong style="color:var(--ink);">Дата:</strong> {{ $submission->reviewed_at->format('d.m.Y H:i') }}</div>
          @endif
          @if($submission->reject_reason)
            <div style="margin-top:12px; padding:10px 14px; background:#f8d7da; border-radius:5px; color:#721c24;">
              {{ $submission->reject_reason }}
            </div>
          @endif
        </div>
        @if($submission->status === 'approved' && $submission->publishedPost)
          <div style="margin-top:16px;">
            <a href="/admin/news/{{ $submission->published_post_id }}/edit"
               class="btn btn-outline btn-sm">✏️ Редактировать статью</a>
          </div>
        @endif
      </div>
    </div>
  </div>
@endif

@endsection
