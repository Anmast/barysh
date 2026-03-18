
{{-- ============================================================ --}}
{{-- resources/views/admin/places/form.blade.php --}}
{{-- ============================================================ --}}
@extends('layouts.admin')
@section('title', isset($place) ? 'Редактировать место' : 'Новое место')
@section('admin_content')

<div style="margin-bottom:20px;">
  <a href="/admin/places" class="btn btn-outline btn-sm">← Назад</a>
</div>

<form action="{{ isset($place) ? '/admin/places/'.$place->id : '/admin/places' }}" method="POST" enctype="multipart/form-data">
  @csrf
  @if(isset($place)) @method('PUT') @endif

  <div class="form-grid">

    {{-- LEFT --}}
    <div>

      {{-- Basic info --}}
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Основная информация</h3>

        <div class="form-group">
          <label class="form-label">Название *</label>
          <input type="text" name="name" class="form-input" required
            value="{{ old('name', $place->name ?? '') }}"
            placeholder="Кафе «Уют»">
        </div>

        <div class="form-group">
          <label class="form-label">Категория</label>
          <select name="category_id" class="form-select">
            <option value="">— Без категории —</option>
            @foreach($categories as $cat)
              <option value="{{ $cat->id }}" {{ old('category_id', $place->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                {{ $cat->icon }} {{ $cat->name }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <label class="form-label">Описание</label>
          <textarea name="description" class="form-textarea" >{{ old('description', $place->description ?? '') }}</textarea>
        </div>

        <div class="form-group">
          <label class="form-check">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $place->is_active ?? true) ? 'checked' : '' }}>
            Активно (отображается на сайте)
          </label>
        </div>
      </div>

      {{-- Working hours --}}
      <div class="form-card">
        <h3>Режим работы</h3>
        <div style="display:grid; grid-template-columns:60px 1fr; gap:8px; align-items:center;">
          @php $days = ['mon'=>'Пн','tue'=>'Вт','wed'=>'Ср','thu'=>'Чт','fri'=>'Пт','sat'=>'Сб','sun'=>'Вс']; @endphp
          @foreach($days as $key => $label)
            <label style="font-size:0.82rem; font-weight:500; color:var(--muted);">{{ $label }}</label>
            <input type="text" name="hours_{{ $key }}" class="form-input"
              value="{{ old('hours_'.$key, isset($place) && $place->working_hours ? ($place->working_hours[$key] ?? '') : '') }}"
              placeholder="9:00–18:00 или Выходной">
          @endforeach
        </div>
      </div>

    </div>

    {{-- RIGHT --}}
    <div>

      {{-- Actions --}}
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Сохранить</h3>
        <button type="submit" class="btn btn-accent" style="width:100%;">
          {{ isset($place) ? 'Сохранить изменения' : 'Добавить место' }}
        </button>
        @if(isset($place))
          <a href="/places/{{ $place->slug }}" target="_blank" class="btn btn-outline" style="width:100%; margin-top:8px; text-align:center;">
            Посмотреть на сайте ↗
          </a>
        @endif
      </div>

      {{-- Address + coords --}}
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Адрес и координаты</h3>

        <div class="form-group">
          <label class="form-label">Адрес *</label>
          <input type="text" name="address" class="form-input" required
            value="{{ old('address', $place->address ?? '') }}"
            placeholder="ул. Советская, 1">
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
          <div class="form-group">
            <label class="form-label">Широта</label>
            <input type="text" name="lat" id="lat" class="form-input"
              value="{{ old('lat', $place->lat ?? '') }}"
              placeholder="53.6500">
          </div>
          <div class="form-group">
            <label class="form-label">Долгота</label>
            <input type="text" name="lng" id="lng" class="form-input"
              value="{{ old('lng', $place->lng ?? '') }}"
              placeholder="47.1167">
          </div>
        </div>

        <div style="font-size:0.72rem; color:var(--muted); margin-bottom:12px;">
          Найдите место на карте и нажмите чтобы получить координаты
        </div>

        {{-- Mini map for picking coordinates --}}
        <div id="coord-map" style="height:200px; border-radius:6px; overflow:hidden; border:1px solid var(--border);"></div>
      </div>

      {{-- Contacts --}}
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Контакты</h3>
        <div class="form-group">
          <label class="form-label">Телефон</label>
          <input type="text" name="phone" class="form-input"
            value="{{ old('phone', $place->phone ?? '') }}"
            placeholder="+7 (900) 000-00-00">
        </div>
        <div class="form-group">
          <label class="form-label">Сайт</label>
          <input type="url" name="website" class="form-input"
            value="{{ old('website', $place->website ?? '') }}"
            placeholder="https://example.ru">
        </div>
      </div>

      {{-- Photos --}}
      <div class="form-card">
        <h3>Фотографии</h3>
        @if(isset($place) && $place->cover_image)
          <img src="/storage/{{ $place->cover_image }}" style="width:100%; height:120px; object-fit:cover; border-radius:4px; margin-bottom:12px;">
        @endif
        <div class="form-group">
          <label class="form-label">Обложка</label>
          <input type="file" name="cover_image" class="form-input" accept="image/*" style="padding:8px;">
        </div>
        <div class="form-group">
          <label class="form-label">Галерея (несколько фото)</label>
          <input type="file" name="images[]" multiple class="form-input" accept="image/*" style="padding:8px;">
        </div>
      </div>
        @php $model = $place ?? new \App\Models\Place(); @endphp
        @include('admin.partials.seo_fields', ['showOgImage' => false])
    </div>
  </div>
</form>

{{-- Yandex Maps for coordinate picking --}}
<script src="https://api-maps.yandex.ru/2.1/?apikey=03033af0-df9b-43f3-8b56-fec01e26d7ba&lang=ru_RU"></script>
<script>
  ymaps.ready(function() {
    const initLat = parseFloat(document.getElementById('lat').value) || 53.6500;
    const initLng = parseFloat(document.getElementById('lng').value) || 47.1167;

    const map = new ymaps.Map('coord-map', {
      center: [initLat, initLng],
      zoom: 14,
      controls: ['zoomControl']
    });

    // Если есть координаты — показываем маркер
    let placemark = null;
    if (document.getElementById('lat').value) {
      placemark = new ymaps.Placemark([initLat, initLng], {}, { preset: 'islands#redDotIcon' });
      map.geoObjects.add(placemark);
    }

    // Клик по карте — ставим маркер и заполняем поля
    map.events.add('click', function(e) {
      const coords = e.get('coords');
      document.getElementById('lat').value = coords[0].toFixed(7);
      document.getElementById('lng').value = coords[1].toFixed(7);

      if (placemark) {
        placemark.geometry.setCoordinates(coords);
      } else {
        placemark = new ymaps.Placemark(coords, {}, { preset: 'islands#redDotIcon' });
        map.geoObjects.add(placemark);
      }
    });
  });
</script>

@endsection
