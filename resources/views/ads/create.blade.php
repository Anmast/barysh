
{{-- ============================================================ --}}
{{-- resources/views/ads/create.blade.php --}}
{{-- ============================================================ --}}
@extends('layouts.app')
@section('title', isset($ad) ? 'Редактировать объявление — Барыш Online' : 'Подать объявление — Барыш Online')
@section('content')

<div style="padding-top: 72px;">
<section style="padding: 64px; max-width: 800px; margin: 0 auto;">

  <div style="margin-bottom:32px;">
    <div class="section-label">Доска объявлений</div>
    <h1 class="section-title">Подать объявление</h1>
    <p style="font-size:0.85rem; color:var(--muted); margin-top:8px; line-height:1.6;">
      Объявление будет опубликовано после проверки модератором. Обычно это занимает до 24 часов.
    </p>
  </div>

  @if($errors->any())
    <div style="background:#f8d7da; color:#721c24; padding:16px 20px; border-radius:6px; margin-bottom:24px; font-size:0.85rem;">
      <strong>Пожалуйста исправьте ошибки:</strong>
      <ul style="margin-top:8px; padding-left:20px;">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ isset($ad) ? '/ads/'.$ad->slug : '/ads' }}" method="POST" enctype="multipart/form-data"
    style="background:var(--card); border:1px solid var(--border); border-radius:8px; padding:36px;">
    @csrf
    @if(isset($ad)) @method('PUT') @endif

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">

      <div style="grid-column:span 2;">
        <label style="display:block; font-size:0.75rem; font-weight:500; color:var(--muted); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:8px;">Заголовок *</label>
        <input type="text" name="title" required value="{{ old('title') }}"
          placeholder="Например: Продаю велосипед Trek в отличном состоянии"
          style="width:100%; padding:12px 16px; border:1.5px solid var(--border); border-radius:6px; background:var(--paper); font-family:'Raleway',sans-serif; font-size:0.95rem; color:var(--ink);">
      </div>

      <div>
        <label style="display:block; font-size:0.75rem; font-weight:500; color:var(--muted); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:8px;">Категория *</label>
        <select name="category_id" required style="width:100%; padding:12px 16px; border:1.5px solid var(--border); border-radius:6px; background:var(--paper); font-family:'Raleway',sans-serif; font-size:0.95rem; color:var(--ink);">
          <option value="">— Выберите —</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
              {{ $cat->icon }} {{ $cat->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div>
        <label style="display:block; font-size:0.75rem; font-weight:500; color:var(--muted); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:8px;">Тип объявления *</label>
        <select name="ad_type" required style="width:100%; padding:12px 16px; border:1.5px solid var(--border); border-radius:6px; background:var(--paper); font-family:'Raleway',sans-serif; font-size:0.95rem; color:var(--ink);">
          <option value="sell" {{ old('ad_type') == 'sell' ? 'selected' : '' }}>Продам</option>
          <option value="buy" {{ old('ad_type') == 'buy' ? 'selected' : '' }}>Куплю</option>
          <option value="rent" {{ old('ad_type') == 'rent' ? 'selected' : '' }}>Сдам / Сниму</option>
          <option value="service" {{ old('ad_type') == 'service' ? 'selected' : '' }}>Услуга</option>
          <option value="give" {{ old('ad_type') == 'give' ? 'selected' : '' }}>Отдам бесплатно</option>
        </select>
      </div>

      <div style="grid-column:span 2;">
        <label style="display:block; font-size:0.75rem; font-weight:500; color:var(--muted); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:8px;">Описание *</label>
        <textarea name="description" rows="6"
          placeholder="Подробно опишите товар или услугу: состояние, характеристики, условия..."
          style="width:100%; padding:12px 16px; border:1.5px solid var(--border); border-radius:6px; background:var(--paper); font-family:'Raleway',sans-serif; font-size:0.95rem; color:var(--ink); resize:vertical;">{{ old('description') }}</textarea>
      </div>

      <div>
        <label style="display:block; font-size:0.75rem; font-weight:500; color:var(--muted); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:8px;">Цена</label>
        <input type="number" name="price" value="{{ old('price') }}" min="0" step="0.01"
          placeholder="0"
          style="width:100%; padding:12px 16px; border:1.5px solid var(--border); border-radius:6px; background:var(--paper); font-family:'Raleway',sans-serif; font-size:0.95rem; color:var(--ink);">
      </div>

      <div>
        <label style="display:block; font-size:0.75rem; font-weight:500; color:var(--muted); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:8px;">Или текст цены</label>
        <input type="text" name="price_label" value="{{ old('price_label') }}"
          placeholder="Договорная / Бесплатно / от 500 ₽"
          style="width:100%; padding:12px 16px; border:1.5px solid var(--border); border-radius:6px; background:var(--paper); font-family:'Raleway',sans-serif; font-size:0.95rem; color:var(--ink);">
      </div>

      {{-- Divider --}}
      <div style="grid-column:span 2; border-top:1px solid var(--border); padding-top:20px; margin-top:4px;">
        <div style="font-family:'Unbounded',sans-serif; font-size:0.78rem; font-weight:700; margin-bottom:20px;">Контактные данные</div>
      </div>

      <div>
        <label style="display:block; font-size:0.75rem; font-weight:500; color:var(--muted); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:8px;">Ваше имя *</label>
        <input type="text" name="contact_name" required value="{{ old('contact_name', $prefill['contact_name'] ?? '') }}"
          placeholder="Иван Иванов"
          style="width:100%; padding:12px 16px; border:1.5px solid var(--border); border-radius:6px; background:var(--paper); font-family:'Raleway',sans-serif; font-size:0.95rem; color:var(--ink);">
      </div>

      <div>
        <label style="display:block; font-size:0.75rem; font-weight:500; color:var(--muted); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:8px;">Телефон</label>
        <input type="tel" name="contact_phone" id="phone-input"
          value="{{ old('contact_phone', $ad->contact_phone ?? '') }}"
          placeholder="+7 999 999 99 99"
          style="width:100%; padding:12px 16px; border:1.5px solid var(--border); border-radius:6px; background:var(--paper); font-family:'Raleway',sans-serif; font-size:0.95rem; color:var(--ink);">
      </div>

      <div style="grid-column:span 2;">
        <label style="display:block; font-size:0.75rem; font-weight:500; color:var(--muted); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:8px;">Email</label>
        <input type="email" name="contact_email" value="{{ old('contact_email', $prefill['contact_email'] ?? '') }}"
          placeholder="your@email.com"
          style="width:100%; padding:12px 16px; border:1.5px solid var(--border); border-radius:6px; background:var(--paper); font-family:'Raleway',sans-serif; font-size:0.95rem; color:var(--ink);">
      </div>

      <div style="grid-column:span 2;">
        <label style="display:block; font-size:0.75rem; font-weight:500; color:var(--muted); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:8px;">Фотографии (до 5 штук)</label>
        <input type="file" name="images[]" multiple accept="image/*"
          style="width:100%; padding:10px 16px; border:1.5px solid var(--border); border-radius:6px; background:var(--paper); font-family:'Raleway',sans-serif; font-size:0.85rem;">
        <div style="font-size:0.72rem; color:var(--muted); margin-top:6px;">JPG, PNG до 5 МБ каждая</div>
      </div>

    </div>

    <div style="margin-top:28px; display:flex; gap:12px; align-items:center;">
      <button type="submit" class="btn-primary" style="background:var(--accent); padding:14px 32px; font-size:0.9rem;">
        {{ isset($ad) ? 'Сохранить изменения →' : 'Отправить на модерацию →' }}
      </button>
      <a href="{{ isset($ad) ? '/profile/ads' : '/ads' }}" style="font-size:0.82rem; color:var(--muted); text-decoration:none;">Отмена</a>
    </div>

  </form>

</section>
</div>

@push('scripts')
<script>
// Маска телефона +7 999 999 99 99
const phoneInput = document.getElementById('phone-input');
if (phoneInput) {
  phoneInput.addEventListener('input', function(e) {
    let digits = this.value.replace(/\D/g, '');
    if (digits.startsWith('8')) digits = '7' + digits.slice(1);
    if (!digits.startsWith('7') && digits.length > 0) digits = '7' + digits;
    digits = digits.slice(0, 11);

    let formatted = '';
    if (digits.length > 0)  formatted = '+' + digits[0];
    if (digits.length > 1)  formatted += ' ' + digits.slice(1, 4);
    if (digits.length > 4)  formatted += ' ' + digits.slice(4, 7);
    if (digits.length > 7)  formatted += ' ' + digits.slice(7, 9);
    if (digits.length > 9)  formatted += ' ' + digits.slice(9, 11);

    this.value = formatted;
  });

  phoneInput.addEventListener('keydown', function(e) {
    if (e.key === 'Backspace' && this.value === '+7 ') {
      this.value = '';
      e.preventDefault();
    }
  });

  phoneInput.addEventListener('focus', function() {
    if (!this.value) this.value = '+7 ';
  });

  phoneInput.addEventListener('blur', function() {
    if (this.value === '+7 ' || this.value === '+7') this.value = '';
  });
}
</script>
@endpush

@endsection
