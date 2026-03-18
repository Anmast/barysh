

{{-- ============================================================ --}}
{{-- resources/views/admin/news/form.blade.php --}}
{{-- ============================================================ --}}
@extends('layouts.admin')
@section('title', isset($post) ? 'Редактировать новость' : 'Новая новость')
@section('admin_content')

<!-- @isset($post)
  <div style="background:green;color:white;padding:10px;">
    POST ID: {{ $post->id }} — {{ $post->title }}<br>
    RAW: {{ print_r($post->toArray(), true) }}
  </div>
@else
  <div style="background:red;color:white;padding:10px;">POST НЕ ПЕРЕДАН</div>
@endisset -->

<div style="margin-bottom: 20px;">
  <a href="/admin/news" class="btn btn-outline btn-sm">← Назад</a>
</div>

<form action="{{ isset($post) ? '/admin/news/'.$post->id : '/admin/news' }}" method="POST" enctype="multipart/form-data">
  @csrf
  @if(isset($post)) @method('PUT') @endif

  <div class="form-grid">

    {{-- LEFT: Main content --}}
    <div>
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Содержимое</h3>

        <div class="form-group">
          <label class="form-label">Заголовок *</label>
          <input type="text" name="title" class="form-input" required
            value="{{ old('title', $post->title ?? '') }}"
            placeholder="Введите заголовок новости...">
          @error('title') <div style="color:#dc3545; font-size:0.78rem; margin-top:4px;">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
          <label class="form-label">Краткое описание</label>
          <textarea name="excerpt" class="form-textarea" style="min-height:80px;"
            placeholder="Краткое описание для карточки (автоматически, если не заполнить)">{{ old('excerpt', $post->excerpt ?? '') }}</textarea>
        </div>

        <div class="form-group">
          <label class="form-label">Текст новости *</label>
          <textarea name="body" id="body" class="form-textarea" style="min-height:400px;" >{{ old('body', $post->body ?? '') }}</textarea>
          @error('body') <div style="color:#dc3545; font-size:0.78rem; margin-top:4px;">{{ $message }}</div> @enderror
        </div>
      </div>
    </div>

    {{-- RIGHT: Settings --}}
    <div>
      {{-- Publish --}}
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Публикация</h3>

        <div class="form-group">
          <label class="form-label">Статус</label>
          <select name="status" class="form-select">
            <option value="draft" {{ old('status', $post->status ?? 'draft') == 'draft' ? 'selected' : '' }}>Черновик</option>
            <option value="published" {{ old('status', $post->status ?? '') == 'published' ? 'selected' : '' }}>Опубликовать</option>
            <option value="archived" {{ old('status', $post->status ?? '') == 'archived' ? 'selected' : '' }}>В архив</option>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label">Дата публикации</label>
          <input type="datetime-local" name="published_at" class="form-input"
            value="{{ old('published_at', isset($post->published_at) ? $post->published_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}">
        </div>

        <div class="form-group">
          <label class="form-check">
            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $post->is_featured ?? false) ? 'checked' : '' }}>
            ★ Главная новость (hero на главной)
          </label>
        </div>

        <div style="display:flex; gap:8px; margin-top:8px;">
          <button type="submit" class="btn btn-accent" style="flex:1;">
            {{ isset($post) ? 'Сохранить' : 'Создать' }}
          </button>
          <a href="/admin/news" class="btn btn-outline">Отмена</a>
        </div>
      </div>

      {{-- Category --}}
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Категория</h3>
        <select name="category_id" class="form-select">
          <option value="">— Без категории —</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ old('category_id', $post->category_id ?? '') == $cat->id ? 'selected' : '' }}>
              {{ $cat->icon }} {{ $cat->name }}
            </option>
          @endforeach
        </select>
      </div>

      {{-- Cover image --}}
      <div class="form-card">
        <h3>Обложка</h3>
        @if(isset($post) && $post->cover_image)
          <img src="/storage/{{ $post->cover_image }}" style="width:100%; height:140px; object-fit:cover; border-radius:4px; margin-bottom:12px;">
        @endif
        <input type="file" name="cover_image" class="form-input" accept="image/*" style="padding:8px;">
        <div style="font-size:0.73rem; color:var(--muted); margin-top:6px;">JPG, PNG до 8 МБ</div>
      </div>
        @php $model = $post ?? new \App\Models\Post(); @endphp
        @include('admin.partials.seo_fields', ['showOgImage' => true])
    </div>

  </div>
</form>

{{-- Simple editor enhancement --}}
<script>
  // Auto-resize textarea
  const body = document.getElementById('body');
  if (body) {
    body.addEventListener('input', function() {
      this.style.height = 'auto';
      this.style.height = this.scrollHeight + 'px';
    });
  }
</script>



@endsection
