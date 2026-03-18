@extends('layouts.admin')
@section('title', isset($ad) ? 'Редактировать объявление #' . $ad->id : 'Новое объявление')
@section('admin_content')

<div style="margin-bottom:20px; display:flex; align-items:center; gap:12px;">
  <a href="{{ isset($ad) ? '/admin/ads/'.$ad->id : '/admin/ads' }}" class="btn btn-outline btn-sm">← Назад</a>
  @if(isset($ad))
    <span class="badge badge-{{ $ad->status }}">{{ match($ad->status) {
      'pending'  => 'На модерации',
      'approved' => 'Активно',
      'rejected' => 'Отклонено',
      default    => $ad->status
    } }}</span>
    @if($ad->archived_at)
      <span class="badge badge-archived">В архиве</span>
    @endif
  @endif
</div>

@if($errors->any())
  <div class="alert alert-error" style="margin-bottom:20px;">
    <strong>Исправьте ошибки:</strong>
    <ul style="margin-top:6px; padding-left:20px;">
      @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
    </ul>
  </div>
@endif

<form action="{{ isset($ad) ? '/admin/ads/'.$ad->id : '/admin/ads' }}"
      method="POST" enctype="multipart/form-data">
  @csrf
  @if(isset($ad)) @method('PUT') @endif

  <div class="form-grid">

    {{-- ЛЕВАЯ колонка — основной контент --}}
    <div>

      {{-- Основное --}}
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Основная информация</h3>

        <div class="form-group">
          <label class="form-label">Заголовок *</label>
          <input type="text" name="title" required
            class="form-input"
            value="{{ old('title', $ad->title ?? '') }}"
            placeholder="Например: Продаю велосипед Trek в отличном состоянии">
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
          <div class="form-group">
            <label class="form-label">Категория *</label>
            <select name="category_id" required class="form-select">
              <option value="">— Выберите —</option>
              @foreach($categories as $cat)
                <option value="{{ $cat->id }}"
                  {{ old('category_id', $ad->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                  {{ $cat->icon }} {{ $cat->name }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">Тип объявления *</label>
            <select name="ad_type" required class="form-select">
              @foreach(['sell'=>'Продам','buy'=>'Куплю','rent'=>'Сдам / Сниму','service'=>'Услуга','give'=>'Отдам бесплатно'] as $val => $label)
                <option value="{{ $val }}"
                  {{ old('ad_type', $ad->ad_type ?? 'sell') === $val ? 'selected' : '' }}>
                  {{ $label }}
                </option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Описание *</label>
          <textarea name="description" rows="8" class="form-textarea" required
            placeholder="Подробно опишите товар или услугу...">{{ old('description', $ad->description ?? '') }}</textarea>
        </div>
      </div>

      {{-- Цена --}}
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Цена</h3>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label">Сумма (₽)</label>
            <input type="number" name="price" class="form-input" min="0" step="0.01"
              value="{{ old('price', isset($ad) ? ($ad->price ?? '') : '') }}"
              placeholder="0">
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label">Текстовая цена</label>
            <input type="text" name="price_label" class="form-input"
              value="{{ old('price_label', $ad->price_label ?? '') }}"
              placeholder="Договорная / Бесплатно">
          </div>
        </div>
        <p style="font-size:0.72rem; color:var(--muted); margin-top:10px;">Если указан текст цены — он имеет приоритет над суммой.</p>
      </div>

      {{-- Контакты --}}
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Контактные данные</h3>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
          <div class="form-group">
            <label class="form-label">Имя *</label>
            <input type="text" name="contact_name" required class="form-input"
              value="{{ old('contact_name', $ad->contact_name ?? '') }}"
              placeholder="Иван Иванов">
          </div>
          <div class="form-group">
            <label class="form-label">Телефон</label>
            <input type="tel" name="contact_phone" id="phone-input" class="form-input"
              value="{{ old('contact_phone', $ad->contact_phone ?? '') }}"
              placeholder="+7 999 999 99 99">
          </div>
          <div class="form-group" style="grid-column:span 2; margin-bottom:0;">
            <label class="form-label">Email</label>
            <input type="email" name="contact_email" class="form-input"
              value="{{ old('contact_email', $ad->contact_email ?? '') }}"
              placeholder="your@email.com">
          </div>
        </div>
      </div>

      {{-- Фотографии --}}
      <div class="form-card">
        <h3>Фотографии</h3>

        {{-- Текущие фото --}}
        @if(isset($ad) && $ad->images && count($ad->images) > 0)
          <div style="margin-bottom:16px;">
            <label class="form-label">Текущие фотографии</label>
            <div style="display:flex; gap:8px; flex-wrap:wrap;">
              @foreach($ad->images as $i => $img)
                <div style="position:relative;">
                  <img src="/storage/{{ $img }}" style="width:100px; height:75px; object-fit:cover; border-radius:4px; border:1px solid var(--border);">
                  <label style="position:absolute; top:4px; right:4px; background:rgba(220,53,69,0.85); border-radius:3px; cursor:pointer; width:20px; height:20px; display:flex; align-items:center; justify-content:center;">
                    <input type="checkbox" name="delete_images[]" value="{{ $img }}" style="display:none;" onchange="this.parentElement.style.opacity=this.checked?'0.4':'1'">
                    <span style="color:#fff; font-size:0.7rem; line-height:1;">✕</span>
                  </label>
                </div>
              @endforeach
            </div>
            <p style="font-size:0.72rem; color:var(--muted); margin-top:8px;">Нажмите ✕ на фото чтобы удалить при сохранении.</p>
          </div>
        @endif

        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">{{ isset($ad) && $ad->images ? 'Добавить новые фото' : 'Фотографии (до 5 штук)' }}</label>
          <input type="file" name="images[]" multiple accept="image/*" class="form-input">
          <p style="font-size:0.72rem; color:var(--muted); margin-top:6px;">JPG, PNG до 5 МБ каждая</p>
        </div>
      </div>

    </div>

    {{-- ПРАВАЯ колонка — статус и действия --}}
    <div>

      {{-- Статус (только в режиме редактирования) --}}
      @if(isset($ad))
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Статус объявления</h3>
        <div class="form-group" style="margin-bottom:0;">
          <select name="status" class="form-select">
            <option value="pending"  {{ $ad->status === 'pending'  ? 'selected' : '' }}>⏳ На модерации</option>
            <option value="approved" {{ $ad->status === 'approved' ? 'selected' : '' }}>✓ Активное</option>
            <option value="rejected" {{ $ad->status === 'rejected' ? 'selected' : '' }}>✕ Отклонено</option>
          </select>
        </div>

        {{-- Причина отклонения - появляется при rejected --}}
        <div id="reject-reason-block" style="margin-top:14px; {{ $ad->status !== 'rejected' ? 'display:none;' : '' }}">
          <label class="form-label">Причина отклонения</label>
          <textarea name="reject_reason" class="form-textarea" style="min-height:80px;"
            placeholder="Объясните причину...">{{ old('reject_reason', $ad->reject_reason ?? '') }}</textarea>
        </div>
      </div>
      @endif

      {{-- Кнопка сохранить --}}
      <div class="form-card" style="margin-bottom:16px;">
        <button type="submit" class="btn btn-accent" style="width:100%; justify-content:center;">
          {{ isset($ad) ? '💾 Сохранить изменения' : '📤 Создать объявление' }}
        </button>
        @if(isset($ad))
          <a href="/admin/ads/{{ $ad->id }}" class="btn btn-outline" style="width:100%; justify-content:center; margin-top:8px;">
            Отмена
          </a>
        @endif
      </div>

      {{-- Мета --}}
      @if(isset($ad))
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Информация</h3>
        <div style="font-size:0.78rem; line-height:2; color:var(--muted);">
          <div><strong style="color:var(--ink);">ID:</strong> #{{ $ad->id }}</div>
          <div><strong style="color:var(--ink);">Подано:</strong> {{ $ad->created_at->format('d.m.Y H:i') }}</div>
          @if($ad->moderated_at)
            <div><strong style="color:var(--ink);">Модерация:</strong> {{ $ad->moderated_at->format('d.m.Y H:i') }}</div>
          @endif
          @if($ad->expires_at)
            <div>
              <strong style="color:var(--ink);">Истекает:</strong>
              <span style="color:{{ $ad->expires_at->isPast() ? '#dc3545' : 'inherit' }};">
                {{ $ad->expires_at->format('d.m.Y') }}
              </span>
            </div>
          @endif
        </div>
      </div>

      {{-- Быстрые действия --}}
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Быстрые действия</h3>
        @if($ad->status === 'pending')
          <form action="/admin/ads/{{ $ad->id }}/approve" method="POST" style="margin-bottom:8px;">
            @csrf @method('PUT')
            <button type="submit" class="btn btn-success btn-sm" style="width:100%; justify-content:center;">✓ Одобрить</button>
          </form>
        @endif
        @if($ad->status === 'approved' && !$ad->archived_at)
          <form action="/admin/ads/{{ $ad->id }}/extend" method="POST" style="margin-bottom:8px;">
            @csrf @method('PUT')
            <div style="display:flex; gap:6px;">
              <select name="days" class="form-select" style="flex:1;">
                <option value="7">7 дней</option>
                <option value="14">14 дней</option>
                <option value="30" selected>30 дней</option>
                <option value="60">60 дней</option>
              </select>
              <button type="submit" class="btn btn-outline btn-sm">🔄</button>
            </div>
          </form>
        @endif
        @if(!$ad->archived_at)
          <form action="/admin/ads/{{ $ad->id }}/archive" method="POST" style="margin-bottom:8px;">
            @csrf @method('PUT')
            <button type="submit" class="btn btn-outline btn-sm" style="width:100%; justify-content:center;">📦 В архив</button>
          </form>
        @endif
      </div>

      {{-- Удаление --}}
      @if(auth()->user()->canAccess('ads', 'can_delete'))
      <div class="form-card" style="border-left:3px solid #dc3545;">
        <h3 style="color:#dc3545;">Опасная зона</h3>
        <form action="/admin/ads/{{ $ad->id }}/delete" method="POST"
              onsubmit="return confirm('Удалить объявление навсегда? Это действие нельзя отменить.')">
          @csrf @method('DELETE')
          <button type="submit" class="btn btn-danger btn-sm" style="width:100%; justify-content:center;">
            🗑️ Удалить навсегда
          </button>
        </form>
      </div>
      @endif
      @endif

    </div>
  </div>

</form>

<script>
// Показываем/скрываем поле причины отклонения
document.querySelector('select[name="status"]')?.addEventListener('change', function() {
  const block = document.getElementById('reject-reason-block');
  if (block) block.style.display = this.value === 'rejected' ? 'block' : 'none';
});

// Маска телефона
const phoneInput = document.getElementById('phone-input');
if (phoneInput) {
  phoneInput.addEventListener('input', function() {
    let digits = this.value.replace(/\D/g, '');
    if (digits.startsWith('8')) digits = '7' + digits.slice(1);
    if (digits.length > 0 && !digits.startsWith('7')) digits = '7' + digits;
    digits = digits.slice(0, 11);
    let f = '';
    if (digits.length > 0) f = '+' + digits[0];
    if (digits.length > 1) f += ' ' + digits.slice(1,4);
    if (digits.length > 4) f += ' ' + digits.slice(4,7);
    if (digits.length > 7) f += ' ' + digits.slice(7,9);
    if (digits.length > 9) f += ' ' + digits.slice(9,11);
    this.value = f;
  });
  phoneInput.addEventListener('focus', function() { if (!this.value) this.value = '+7 '; });
  phoneInput.addEventListener('blur',  function() { if (this.value === '+7 ') this.value = ''; });
}
</script>

@endsection
