@extends('layouts.app')
@section('title', 'Предложить новость — Барыш Online')
@section('content')

<style>
  .svc-input {
    width: 100%; padding: 12px 16px;
    border: 1.5px solid var(--border); border-radius: 6px;
    background: var(--paper); font-family: 'Raleway', sans-serif;
    font-size: 0.95rem; color: var(--ink);
    transition: border-color 0.2s; box-sizing: border-box;
  }
  .svc-input:focus { outline: none; border-color: var(--accent); }
  .svc-label {
    display: block; font-size: 0.75rem; font-weight: 500;
    color: var(--muted); letter-spacing: 0.08em;
    text-transform: uppercase; margin-bottom: 8px;
  }
  .svc-group { margin-bottom: 20px; }
</style>

<div style="padding-top:72px;">
<section style="padding:48px 64px; max-width:800px; margin:0 auto;">

  <div style="margin-bottom:32px;">
    <a href="/profile/news" style="font-size:0.8rem; color:var(--muted); text-decoration:none;">← Мои новости</a>
    <div class="section-label" style="margin-top:16px;">Редакция</div>
    <h1 class="section-title">Предложить новость</h1>
    <p style="font-size:0.85rem; color:var(--muted); margin-top:10px; line-height:1.7; max-width:560px;">
      Знаете что-то интересное о Барыше? Расскажите — редактор рассмотрит вашу новость, при необходимости отредактирует и опубликует. Вы получите уведомление о результате.
    </p>
  </div>

  @if($errors->any())
    <div style="background:#f8d7da; color:#721c24; padding:16px 20px; border-radius:8px; margin-bottom:24px; font-size:0.85rem;">
      <ul style="margin:0; padding-left:20px;">
        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
      </ul>
    </div>
  @endif

  <form action="/news/submit" method="POST" enctype="multipart/form-data"
    style="background:var(--card); border:1px solid var(--border); border-radius:8px; padding:36px;">
    @csrf

    <div class="svc-group">
      <label class="svc-label">Заголовок новости *</label>
      <input type="text" name="title" required class="svc-input"
        value="{{ old('title') }}"
        placeholder="Кратко и ёмко — о чём эта новость?">
    </div>

    <div class="svc-group">
      <label class="svc-label">Категория</label>
      <select name="category_id" class="svc-input">
        <option value="">— Выберите если знаете —</option>
        @foreach($categories as $cat)
          <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
            {{ $cat->icon }} {{ $cat->name }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="svc-group">
      <label class="svc-label">Текст новости *</label>
      <textarea name="body" rows="10" required class="svc-input"
        style="resize:vertical; min-height:200px;"
        placeholder="Изложите подробности: что произошло, когда, где, кто участвовал. Чем больше деталей — тем лучше.">{{ old('body') }}</textarea>
      <div style="font-size:0.72rem; color:var(--muted); margin-top:6px;">Минимум 50 символов</div>
    </div>

    <div class="svc-group">
      <label class="svc-label">Источник (ссылка)</label>
      <input type="url" name="source_url" class="svc-input"
        value="{{ old('source_url') }}"
        placeholder="https://... (если новость основана на чужом материале)">
    </div>

    <div class="svc-group">
      <label class="svc-label">Фото к новости</label>
      <input type="file" name="cover_image" accept="image/*" class="svc-input" style="padding:10px 14px; cursor:pointer;">
      <div style="font-size:0.72rem; color:var(--muted); margin-top:6px;">JPG, PNG до 5 МБ</div>
    </div>

    {{-- Правила --}}
    <div style="padding:16px 20px; background:#f8f9fa; border-radius:6px; margin-bottom:24px; font-size:0.8rem; color:var(--muted); line-height:1.7;">
      <strong style="color:var(--ink);">Правила:</strong> присылайте только достоверную информацию о Барыше и районе. Реклама, политика, оскорбления — будут отклонены.
    </div>

    <div style="display:flex; gap:12px; align-items:center;">
      <button type="submit"
        style="padding:14px 32px; background:var(--accent); color:#fff; border:none; border-radius:6px; font-family:'Raleway',sans-serif; font-size:0.9rem; font-weight:500; cursor:pointer; transition:background 0.2s;"
        onmouseover="this.style.background='#b8511e'" onmouseout="this.style.background='var(--accent)'">
        Отправить редактору →
      </button>
      <a href="/news" style="font-size:0.82rem; color:var(--muted); text-decoration:none;">Отмена</a>
    </div>

  </form>

</section>
</div>
@endsection
