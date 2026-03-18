@extends('layouts.admin')
@section('title', isset($tariff) ? 'Редактировать тариф' : 'Новый тариф')
@section('admin_content')

<div style="max-width:640px;">
  <div style="margin-bottom:20px;">
    <a href="/admin/service-tariffs" class="btn btn-outline btn-sm">← Назад</a>
  </div>

  <div class="form-card">
    <h3>{{ isset($tariff) ? 'Редактировать тариф' : 'Новый тариф' }}</h3>

    <form action="{{ isset($tariff) ? '/admin/service-tariffs/'.$tariff->id : '/admin/service-tariffs' }}"
          method="POST">
      @csrf
      @if(isset($tariff)) @method('PUT') @endif

      @if($errors->any())
        <div class="alert alert-error">
          @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
      @endif

      <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">

        <div class="form-group">
          <label class="form-label">Название *</label>
          <input type="text" name="name" class="form-input" required
            value="{{ old('name', $tariff->name ?? '') }}"
            placeholder="Стандарт">
        </div>

        <div class="form-group">
          <label class="form-label">Slug *</label>
          <input type="text" name="slug" class="form-input" required
            value="{{ old('slug', $tariff->slug ?? '') }}"
            placeholder="standard">
          <div style="font-size:0.7rem; color:var(--muted); margin-top:4px;">Латиница, без пробелов</div>
        </div>

        <div class="form-group">
          <label class="form-label">Срок размещения (дней) *</label>
          <input type="number" name="duration_days" class="form-input" required
            value="{{ old('duration_days', $tariff->duration_days ?? 30) }}"
            min="1" max="365">
        </div>

        <div class="form-group">
          <label class="form-label">Цена (₽) *</label>
          <input type="number" name="price" class="form-input" required
            value="{{ old('price', $tariff->price ?? 0) }}"
            min="0" step="50" placeholder="0 = бесплатно">
        </div>

        <div class="form-group" style="grid-column:span 2;">
          <label class="form-label">Описание</label>
          <input type="text" name="description" class="form-input"
            value="{{ old('description', $tariff->description ?? '') }}"
            placeholder="Краткое описание тарифа">
        </div>

        <div class="form-group">
          <label class="form-label">Категория (если для конкретной)</label>
          <select name="category_id" class="form-select">
            <option value="">— Все категории —</option>
            @foreach($categories as $cat)
              <option value="{{ $cat->id }}"
                {{ old('category_id', $tariff->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                {{ $cat->icon }} {{ $cat->name }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <label class="form-label">Порядок сортировки</label>
          <input type="number" name="sort_order" class="form-input"
            value="{{ old('sort_order', $tariff->sort_order ?? 0) }}" min="0">
        </div>

        <div class="form-group" style="grid-column:span 2;">
          <label class="form-label" style="margin-bottom:12px;">Тип размещения</label>
          <div style="display:flex; gap:24px; flex-wrap:wrap;">
            <label class="form-check">
              <input type="checkbox" name="is_featured" value="1"
                {{ old('is_featured', $tariff->is_featured ?? false) ? 'checked' : '' }}>
              ⭐ Выделенное (в списке)
            </label>
            <label class="form-check">
              <input type="checkbox" name="is_top" value="1"
                {{ old('is_top', $tariff->is_top ?? false) ? 'checked' : '' }}>
              🏆 Топ (в начале раздела)
            </label>
            <label class="form-check">
              <input type="checkbox" name="is_active" value="1"
                {{ old('is_active', $tariff->is_active ?? true) ? 'checked' : '' }}>
              Активен
            </label>
          </div>
        </div>

      </div>

      <div style="margin-top:16px; display:flex; gap:10px;">
        <button type="submit" class="btn btn-accent">
          {{ isset($tariff) ? 'Сохранить' : 'Создать тариф' }}
        </button>
        <a href="/admin/service-tariffs" class="btn btn-outline">Отмена</a>
      </div>
    </form>
  </div>
</div>

@endsection
