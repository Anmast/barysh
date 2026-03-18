
{{-- ============================================================ --}}
{{-- resources/views/admin/categories/form.blade.php --}}
{{-- ============================================================ --}}
@extends('layouts.admin')
@section('title', isset($category) ? 'Редактировать категорию' : 'Новая категория')
@section('admin_content')

<div style="margin-bottom:20px;">
  <a href="/admin/categories" class="btn btn-outline btn-sm">← Назад</a>
</div>

<form action="{{ isset($category) ? '/admin/categories/'.$category->id : '/admin/categories' }}" enctype="multipart/form-data" method="POST">
  @csrf
  @if(isset($category)) @method('PUT') @endif

  <div class="form-grid">

    {{-- LEFT --}}
    <div>
      <div class="form-card">
        <h3>Основная информация</h3>

        <div class="form-group">
          <label class="form-label">Раздел сайта *</label>
          <select name="type" class="form-select" required>
            <option value="">— Выберите —</option>
            <option value="news"     {{ old('type', $category->type ?? request('type')) == 'news'     ? 'selected' : '' }}>📰 Новости</option>
            <option value="ads"      {{ old('type', $category->type ?? request('type')) == 'ads'      ? 'selected' : '' }}>📌 Объявления</option>
            <option value="places"   {{ old('type', $category->type ?? request('type')) == 'places'   ? 'selected' : '' }}>🗺️ Места</option>
            <option value="services" {{ old('type', $category->type ?? request('type')) == 'services' ? 'selected' : '' }}>🔧 Услуги</option>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label">Название *</label>
          <input type="text" name="name" class="form-input" required
            value="{{ old('name', $category->name ?? '') }}"
            placeholder="Спорт">
        </div>
        <div class="form-group">
          <label class="form-label">H1 заголовок
            <span style="font-weight:400; color:var(--muted); font-size:0.68rem; text-transform:none; letter-spacing:0;">(если отличается от названия — используется как &lt;h1&gt; на странице)</span>
          </label>
          <input type="text" name="h1" class="form-input"
            value="{{ old('h1', $category->h1 ?? '') }}"
            placeholder="Все услуги города Барыш — найди специалиста">
        </div>
        
        <div class="form-group">
          <label class="form-label">Слоган
            <span style="font-weight:400; color:var(--muted); font-size:0.68rem; text-transform:none; letter-spacing:0;">(короткая фраза справа вверху блока)</span>
          </label>
          <input type="text" name="slogan" class="form-input"
            value="{{ old('slogan', $category->slogan ?? '') }}"
            placeholder="IT, юридические, ремонт и другие услуги Барыша">
        </div>
        <div style="display:grid; grid-template-columns:80px 1fr; gap:12px;">
          <div class="form-group">
            <label class="form-label">Иконка</label>
            <input type="text" name="icon" class="form-input"
              value="{{ old('icon', $category->icon ?? '') }}"
              placeholder="⚽" style="text-align:center; font-size:1.4rem;">
          </div>
          <div class="form-group">
            <label class="form-label">Порядок сортировки</label>
            <input type="number" name="sort_order" class="form-input"
              value="{{ old('sort_order', $category->sort_order ?? 0) }}"
              min="0">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Описание категории
            <span style="font-weight:400; color:var(--muted); font-size:0.68rem; text-transform:none;">(отображается на странице категории)</span>
          </label>
          <textarea name="description" class="form-textarea" style="min-height:80px;"
            placeholder="Все новости о спортивной жизни Барыша...">{{ old('description', $category->description ?? '') }}</textarea>
        </div>
      </div>
    </div>

    {{-- RIGHT --}}
    <div>
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Сохранить</h3>
        <button type="submit" class="btn btn-accent" style="width:100%;">
          {{ isset($category) ? 'Сохранить изменения' : 'Создать категорию' }}
        </button>
        @if(isset($category))
          <div style="font-size:0.72rem; color:var(--muted); margin-top:10px; text-align:center;">
            Slug: <code style="font-family:monospace;">{{ $category->slug }}</code>
          </div>
        @endif
      </div>
      {{-- Изображение категории --}}
        <div class="form-card" style="margin-bottom:16px;">
          <h3>Изображение категории</h3>
          @if(isset($category) && $category->image)
            <img src="/storage/{{ $category->image }}" style="width:100%; height:120px; object-fit:cover; border-radius:4px; margin-bottom:12px;">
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
            value="{{ old('seo_title', $category->seo_title ?? '') }}"
            placeholder="Спортивные новости Барыша">
        </div>

        <div class="form-group">
          <label class="form-label">Meta Description
            <span style="font-weight:400; color:var(--muted); font-size:0.68rem; text-transform:none; letter-spacing:0;">(до 160 символов)</span>
          </label>
          <textarea name="seo_description" class="form-textarea" style="min-height:80px;" maxlength="160"
            placeholder="Последние спортивные новости города Барыш Ульяновской области...">{{ old('seo_description', $category->seo_description ?? '') }}</textarea>
        </div>

        <div class="form-group">
          <label class="form-label">Ключевые слова</label>
          <input type="text" name="seo_keywords" class="form-input"
            value="{{ old('seo_keywords', $category->seo_keywords ?? '') }}"
            placeholder="спорт Барыш, футбол, соревнования">
        </div>

        {{-- Preview --}}
        <div style="background:var(--paper); border:1px solid var(--border); border-radius:6px; padding:14px; margin-top:8px;">
          <div style="font-size:0.68rem; color:var(--muted); margin-bottom:8px; text-transform:uppercase; letter-spacing:0.08em;">Превью в поиске</div>
          <div style="font-size:0.88rem; color:#1a0dab; font-weight:500; margin-bottom:2px;">
            {{ old('seo_title', $category->seo_title ?? ($category->name ?? 'Название категории')) }} — Барыш Online
          </div>
          <div style="font-size:0.72rem; color:#006621; margin-bottom:4px;">barysh.online › ...</div>
          <div style="font-size:0.8rem; color:#545454; line-height:1.4;">
            {{ old('seo_description', $category->seo_description ?? 'Описание категории...') }}
          </div>
        </div>
      </div>
    </div>

  </div>
</form>

@endsection
