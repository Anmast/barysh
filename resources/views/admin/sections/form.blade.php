
{{-- ============================================================ --}}
{{-- resources/views/admin/sections/form.blade.php --}}
{{-- ============================================================ --}}
@extends('layouts.admin')
@section('title', isset($section) ? 'Редактировать раздел' : 'Новый раздел')
@section('admin_content')

<div style="margin-bottom:20px;">
  <a href="/admin/sections" class="btn btn-outline btn-sm">← Назад</a>
</div>

<form action="{{ isset($section) ? '/admin/sections/'.$section->id : '/admin/sections' }}" method="POST" enctype="multipart/form-data">
  @csrf
  @if(isset($section)) @method('PUT') @endif

  <div class="form-grid">

    {{-- LEFT --}}
    <div>

      {{-- Основное --}}
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Основная информация</h3>

        <div style="display:grid; grid-template-columns:1fr 80px; gap:12px;">
          <div class="form-group">
            <label class="form-label">Название *</label>
            <input type="text" name="name" class="form-input" required
              value="{{ old('name', $section->name ?? '') }}"
              placeholder="Новости">
          </div>
          <div class="form-group">
            <label class="form-label">Иконка</label>
            <input type="text" name="icon" class="form-input"
              value="{{ old('icon', $section->icon ?? '') }}"
              placeholder="📰" style="text-align:center; font-size:1.4rem;">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">URL *
            <span style="font-weight:400; color:var(--muted); font-size:0.68rem; text-transform:none; letter-spacing:0;">(адрес раздела, например /news)</span>
          </label>
          <input type="text" name="url" class="form-input" required
            value="{{ old('url', $section->url ?? '') }}"
            placeholder="/news">
        </div>

        <div class="form-group">
          <label class="form-label">Slug *
            <span style="font-weight:400; color:var(--muted); font-size:0.68rem; text-transform:none; letter-spacing:0;">(уникальный идентификатор, например news)</span>
          </label>
          <input type="text" name="slug" class="form-input" required
            value="{{ old('slug', $section->slug ?? '') }}"
            placeholder="news">
        </div>

        <div class="form-group">
          <label class="form-label">H1 заголовок
            <span style="font-weight:400; color:var(--muted); font-size:0.68rem; text-transform:none; letter-spacing:0;">(выводится как &lt;h1&gt; на странице)</span>
          </label>
          <input type="text" name="h1" class="form-input"
            value="{{ old('h1', $section->h1 ?? '') }}"
            placeholder="Новости города Барыш">
        </div>

        <div class="form-group">
          <label class="form-label">Слоган
            <span style="font-weight:400; color:var(--muted); font-size:0.68rem; text-transform:none; letter-spacing:0;">(короткий текст справа вверху)</span>
          </label>
          <input type="text" name="slogan" class="form-input"
            value="{{ old('slogan', $section->slogan ?? '') }}"
            placeholder="Актуальные новости города Барыш">
        </div>

        <div class="form-group">
          <label class="form-label">Описание
            <span style="font-weight:400; color:var(--muted); font-size:0.68rem; text-transform:none; letter-spacing:0;">(выводится внизу страницы, полезно для SEO)</span>
          </label>
          <textarea name="description" class="form-textarea" style="min-height:120px;"
            placeholder="Подробное описание раздела...">{{ old('description', $section->description ?? '') }}</textarea>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
          <div class="form-group">
            <label class="form-check">
              <input type="checkbox" name="in_menu" value="1" {{ old('in_menu', $section->in_menu ?? true) ? 'checked' : '' }}>
              Показывать в меню
            </label>
          </div>
          <div class="form-group">
            <label class="form-check">
              <input type="checkbox" name="is_active" value="1" {{ old('is_active', $section->is_active ?? true) ? 'checked' : '' }}>
              Активен
            </label>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Порядок сортировки</label>
          <input type="number" name="sort_order" class="form-input" min="0"
            value="{{ old('sort_order', $section->sort_order ?? 0) }}">
        </div>
      </div>

    </div>

    {{-- RIGHT --}}
    <div>

      {{-- Сохранить --}}
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Сохранить</h3>
        <button type="submit" class="btn btn-accent" style="width:100%;">
          {{ isset($section) ? 'Сохранить изменения' : 'Создать раздел' }}
        </button>
        @if(isset($section))
          <a href="{{ $section->url }}" target="_blank" class="btn btn-outline" style="width:100%; margin-top:8px; text-align:center;">
            Посмотреть на сайте ↗
          </a>
        @endif
      </div>

      {{-- Фоновое фото --}}
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Фоновое изображение</h3>
        @if(isset($section) && $section->image)
          <img src="/storage/{{ $section->image }}" style="width:100%; height:120px; object-fit:cover; border-radius:4px; margin-bottom:12px;">
          <label class="form-check" style="margin-bottom:12px;">
            <input type="checkbox" name="delete_image" value="1">
            Удалить текущее фото
          </label>
        @endif
        <input type="file" name="image" class="form-input" accept="image/*" style="padding:8px;">
        <div style="font-size:0.72rem; color:var(--muted); margin-top:6px;">Рекомендуемый размер: 1200×400px</div>
      </div>

      {{-- SEO --}}
      <div class="form-card" style="border-left:3px solid var(--accent);">
        <h3>🔍 SEO настройки</h3>

        <div class="form-group">
          <label class="form-label">SEO заголовок
            <span style="font-weight:400; color:var(--muted); font-size:0.68rem; text-transform:none; letter-spacing:0;">(до 60 символов)</span>
          </label>
          <input type="text" name="seo_title" class="form-input" maxlength="60"
            value="{{ old('seo_title', $section->seo_title ?? '') }}"
            placeholder="Новости Барыша — свежие события города">
        </div>

        <div class="form-group">
          <label class="form-label">Meta Description
            <span style="font-weight:400; color:var(--muted); font-size:0.68rem; text-transform:none; letter-spacing:0;">(до 160 символов)</span>
          </label>
          <textarea name="seo_description" class="form-textarea" style="min-height:80px;" maxlength="160"
            placeholder="Последние новости города Барыш Ульяновской области...">{{ old('seo_description', $section->seo_description ?? '') }}</textarea>
        </div>

        <div class="form-group">
          <label class="form-label">Ключевые слова</label>
          <input type="text" name="seo_keywords" class="form-input"
            value="{{ old('seo_keywords', $section->seo_keywords ?? '') }}"
            placeholder="новости Барыш, события, Ульяновская область">
        </div>
      </div>

    </div>
  </div>
</form>

@endsection
