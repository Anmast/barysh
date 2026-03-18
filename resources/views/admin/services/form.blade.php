{{-- ============================================================ --}}
{{-- resources/views/admin/services/form.blade.php --}}
{{-- ============================================================ --}}
@extends('layouts.admin')
@section('title', isset($service) ? 'Редактировать услугу' : 'Новая услуга')
@section('admin_content')

<div style="margin-bottom:20px;">
  <a href="/admin/services" class="btn btn-outline btn-sm">← Назад</a>
</div>

<form action="{{ isset($service) ? '/admin/services/'.$service->id : '/admin/services' }}" method="POST" enctype="multipart/form-data">
  @csrf
  @if(isset($service)) @method('PUT') @endif

  <div class="form-grid">

    {{-- LEFT --}}
    <div>
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Информация об услуге</h3>

        <div class="form-group">
          <label class="form-label">Название *</label>
          <input type="text" name="title" class="form-input" required
            value="{{ old('title', $service->title ?? '') }}"
            placeholder="Ремонт компьютеров и ноутбуков">
        </div>

        <div class="form-group">
          <label class="form-label">Описание *</label>
          <textarea name="description" class="form-textarea" style="min-height:200px;" 
            placeholder="Подробно опишите услугу...">{{ old('description', $service->description ?? '') }}</textarea>
        </div>

        <div class="form-group">
          <label class="form-check">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}>
            Активна (отображается на сайте)
          </label>
        </div>
      </div>
    </div>

    {{-- RIGHT --}}
    <div>
      {{-- Save --}}
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Сохранить</h3>
        <button type="submit" class="btn btn-accent" style="width:100%;">
          {{ isset($service) ? 'Сохранить' : 'Добавить услугу' }}
        </button>
      </div>

      {{-- Category --}}
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Категория</h3>
        <select name="category_id" class="form-select">
          <option value="">— Без категории —</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ old('category_id', $service->category_id ?? '') == $cat->id ? 'selected' : '' }}>
              {{ $cat->icon }} {{ $cat->name }}
            </option>
          @endforeach
        </select>
      </div>

      {{-- Contacts --}}
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Контактные данные</h3>

        <div class="form-group">
          <label class="form-label">Имя / Компания *</label>
          <input type="text" name="contact_name" class="form-input" required
            value="{{ old('contact_name', $service->contact_name ?? '') }}"
            placeholder="Иван Иванов / ООО «Ремонт»">
        </div>

        <div class="form-group">
          <label class="form-label">Телефон</label>
          <input type="text" name="contact_phone" class="form-input"
            value="{{ old('contact_phone', $service->contact_phone ?? '') }}"
            placeholder="+7 (900) 000-00-00">
        </div>

        <div class="form-group">
          <label class="form-label">Email</label>
          <input type="email" name="contact_email" class="form-input"
            value="{{ old('contact_email', $service->contact_email ?? '') }}"
            placeholder="your@email.com">
        </div>

        <div class="form-group">
          <label class="form-label">Сайт</label>
          <input type="url" name="website" class="form-input"
            value="{{ old('website', $service->website ?? '') }}"
            placeholder="https://example.ru">
        </div>
      </div>

      {{-- Photos --}}
      <div class="form-card">
        <h3>Фотографии</h3>
        @if(isset($service) && $service->images && count($service->images) > 0)
          <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:12px;">
            @foreach($service->images as $img)
              <img src="/storage/{{ $img }}" style="width:80px; height:60px; object-fit:cover; border-radius:4px;">
            @endforeach
          </div>
        @endif
        <input type="file" name="images[]" multiple class="form-input" accept="image/*" style="padding:8px;">
        <div style="font-size:0.72rem; color:var(--muted); margin-top:6px;">JPG, PNG до 5 МБ каждая</div>
      </div>
        @php $model = $service ?? new \App\Models\Service(); @endphp
        @include('admin.partials.seo_fields', ['showOgImage' => false])
    </div>

  </div>
</form>

@endsection
