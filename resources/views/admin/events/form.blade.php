
{{-- ============================================================ --}}
{{-- resources/views/admin/events/form.blade.php --}}
{{-- ============================================================ --}}
@extends('layouts.admin')
@section('title', isset($event) ? 'Редактировать событие' : 'Новое событие')
@section('admin_content')

<div style="margin-bottom:20px;">
  <a href="/admin/events" class="btn btn-outline btn-sm">← Назад</a>
</div>

<form action="{{ isset($event) ? '/admin/events/'.$event->id : '/admin/events' }}" method="POST" enctype="multipart/form-data">
  @csrf
  @if(isset($event)) @method('PUT') @endif

  <div class="form-grid">

    {{-- LEFT --}}
    <div>
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Информация о событии</h3>

        <div class="form-group">
          <label class="form-label">Название *</label>
          <input type="text" name="title" class="form-input" required
            value="{{ old('title', $event->title ?? '') }}"
            placeholder="Концерт в Доме культуры">
        </div>

        <div class="form-group">
          <label class="form-label">Описание *</label>
          <textarea name="description" class="form-textarea" style="min-height:200px;" >{{ old('description', $event->description ?? '') }}</textarea>
        </div>
      </div>

      <div class="form-card">
        <h3>Обложка</h3>
        @if(isset($event) && $event->cover_image)
          <img src="/storage/{{ $event->cover_image }}" style="width:100%; height:120px; object-fit:cover; border-radius:4px; margin-bottom:12px;">
        @endif
        <input type="file" name="cover_image" class="form-input" accept="image/*" style="padding:8px;">
      </div>
    </div>

    {{-- RIGHT --}}
    <div>
      {{-- Save + Status --}}
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Публикация</h3>
        <div class="form-group">
          <label class="form-label">Статус</label>
          <select name="status" class="form-select">
            <option value="draft" {{ old('status', $event->status ?? 'draft') == 'draft' ? 'selected' : '' }}>Черновик</option>
            <option value="published" {{ old('status', $event->status ?? '') == 'published' ? 'selected' : '' }}>Опубликовать</option>
            <option value="cancelled" {{ old('status', $event->status ?? '') == 'cancelled' ? 'selected' : '' }}>Отменено</option>
          </select>
        </div>
        <button type="submit" class="btn btn-accent" style="width:100%;">
          {{ isset($event) ? 'Сохранить' : 'Добавить событие' }}
        </button>
      </div>

      {{-- Date/Time --}}
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Дата и время</h3>
        <div class="form-group">
          <label class="form-label">Начало *</label>
          <input type="datetime-local" name="starts_at" class="form-input" required
            value="{{ old('starts_at', isset($event) ? $event->starts_at->format('Y-m-d\TH:i') : '') }}">
        </div>
        <div class="form-group">
          <label class="form-label">Окончание</label>
          <input type="datetime-local" name="ends_at" class="form-input"
            value="{{ old('ends_at', isset($event) && $event->ends_at ? $event->ends_at->format('Y-m-d\TH:i') : '') }}">
        </div>
      </div>

      {{-- Location --}}
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Место проведения</h3>
        <div class="form-group">
          <label class="form-label">Адрес / Название</label>
          <input type="text" name="location_text" class="form-input"
            value="{{ old('location_text', $event->location_text ?? '') }}"
            placeholder="ДК «Звезда», ул. Ленина 5">
        </div>
        <div class="form-group">
          <label class="form-label">Привязать к месту из каталога</label>
          <select name="place_id" class="form-select">
            <option value="">— Не привязывать —</option>
            @foreach($places as $place)
              <option value="{{ $place->id }}" {{ old('place_id', $event->place_id ?? '') == $place->id ? 'selected' : '' }}>
                {{ $place->name }}
              </option>
            @endforeach
          </select>
        </div>
      </div>

      {{-- Price --}}
      <div class="form-card">
        <h3>Стоимость</h3>
        <div class="form-group">
          <label class="form-label">Цена (₽) — оставьте пустым если бесплатно</label>
          <input type="number" name="price" class="form-input" min="0" step="0.01"
            value="{{ old('price', isset($event) && $event->price ? $event->price : '') }}"
            placeholder="0">
        </div>
      </div>
        @php $model = $event ?? new \App\Models\Event(); @endphp
        @include('admin.partials.seo_fields', ['showOgImage' => false])
    </div>

  </div>
</form>

@endsection
