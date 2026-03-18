@extends('layouts.app')
@section('title', isset($service) ? 'Редактировать услугу' : 'Разместить услугу — Барыш Online')
@section('content')

<style>
  .svc-input {
    width: 100%;
    padding: 12px 16px;
    border: 1.5px solid var(--border);
    border-radius: 6px;
    background: var(--paper);
    font-family: 'Raleway', sans-serif;
    font-size: 0.95rem;
    color: var(--ink);
    transition: border-color 0.2s;
    box-sizing: border-box;
  }
  .svc-input:focus { outline: none; border-color: var(--accent); }
  .svc-label {
    display: block;
    font-size: 0.75rem;
    font-weight: 500;
    color: var(--muted);
    letter-spacing: 0.08em;
    text-transform: uppercase;
    margin-bottom: 8px;
  }
  .svc-group { margin-bottom: 20px; }

  /* Карточки тарифов */
  .tariff-card {
    border: 2px solid var(--border);
    border-radius: 10px;
    padding: 20px;
    cursor: pointer;
    transition: border-color 0.2s, background 0.2s;
    position: relative;
  }
  .tariff-card:hover { border-color: var(--accent); background: #fffaf7; }
  .tariff-card.selected { border-color: var(--accent); background: #fff5f0; }
  .tariff-card.selected::after {
    content: '✓';
    position: absolute;
    top: 12px; right: 14px;
    width: 22px; height: 22px;
    background: var(--accent);
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    font-weight: 700;
  }

  /* Кнопки срока */
  .duration-btn {
    padding: 8px 16px;
    border: 1.5px solid var(--border);
    border-radius: 6px;
    background: var(--paper);
    font-family: 'Raleway', sans-serif;
    font-size: 0.82rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.15s;
    color: var(--ink);
  }
  .duration-btn:hover { border-color: var(--accent); color: var(--accent); }
  .duration-btn.active { background: var(--accent); border-color: var(--accent); color: #fff; }
</style>

<div style="padding-top:72px;">
<section style="padding:48px 64px; max-width:860px; margin:0 auto;">

  <div style="margin-bottom:32px;">
    <a href="/profile/services" style="font-size:0.8rem; color:var(--muted); text-decoration:none;">← Мои услуги</a>
    <div class="section-label" style="margin-top:16px;">{{ isset($service) ? 'Редактирование' : 'Размещение услуги' }}</div>
    <h1 class="section-title">{{ isset($service) ? $service->title : 'Разместить услугу' }}</h1>
    @if(!isset($service))
      <p style="font-size:0.85rem; color:var(--muted); margin-top:8px; line-height:1.6;">
        Услуга публикуется после проверки модератором. Стандартное размещение — бесплатно.
      </p>
    @else
      <p style="font-size:0.85rem; color:#856404; margin-top:8px; padding:10px 16px; background:#fff3cd; border-radius:6px;">
        ⚠️ После сохранения услуга будет отправлена на повторную модерацию.
      </p>
    @endif
  </div>

  @if($errors->any())
    <div style="background:#f8d7da; color:#721c24; padding:16px 20px; border-radius:8px; margin-bottom:24px; font-size:0.85rem;">
      <ul style="margin:0; padding-left:20px;">
        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
      </ul>
    </div>
  @endif

  <form action="{{ isset($service) ? '/services/'.$service->slug : '/services' }}"
        method="POST" enctype="multipart/form-data"
        style="background:var(--card); border:1px solid var(--border); border-radius:8px; padding:36px;">
    @csrf
    @if(isset($service)) @method('PUT') @endif

    {{-- Основная информация --}}
    <div style="font-family:'Unbounded',sans-serif; font-size:0.8rem; font-weight:700; margin-bottom:20px; padding-bottom:14px; border-bottom:1px solid var(--border);">Основная информация</div>

    <div class="svc-group">
      <label class="svc-label">Название услуги *</label>
      <input type="text" name="title" required class="svc-input"
        value="{{ old('title', $service->title ?? '') }}"
        placeholder="Например: Ремонт бытовой техники на дому">
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
      <div class="svc-group">
        <label class="svc-label">Категория *</label>
        <select name="category_id" required class="svc-input">
          <option value="">— Выберите —</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}"
              {{ old('category_id', $service->category_id ?? '') == $cat->id ? 'selected' : '' }}>
              {{ $cat->icon }} {{ $cat->name }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="svc-group">
        <label class="svc-label">Сайт</label>
        <input type="url" name="website" class="svc-input"
          value="{{ old('website', $service->website ?? '') }}"
          placeholder="https://example.ru">
      </div>
    </div>

    <div class="svc-group">
      <label class="svc-label">Описание *</label>
      <textarea name="description" rows="7" class="svc-input" required
        style="resize:vertical; min-height:140px;"
        placeholder="Подробно опишите услугу: что делаете, опыт, преимущества, условия...">{{ old('description', $service->description ?? '') }}</textarea>
    </div>

    {{-- Контакты --}}
    <div style="font-family:'Unbounded',sans-serif; font-size:0.8rem; font-weight:700; margin:24px 0 20px; padding-bottom:14px; border-bottom:1px solid var(--border);">Контактные данные</div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
      <div class="svc-group">
        <label class="svc-label">Имя *</label>
        <input type="text" name="contact_name" required class="svc-input"
          value="{{ old('contact_name', $service->contact_name ?? ($prefill['contact_name'] ?? '')) }}"
          placeholder="Иван Иванов">
      </div>
      <div class="svc-group">
        <label class="svc-label">Телефон</label>
        <input type="tel" name="contact_phone" id="phone-input" class="svc-input"
          value="{{ old('contact_phone', $service->contact_phone ?? '') }}"
          placeholder="+7 (900) 000-00-00">
      </div>
    </div>

    <div class="svc-group">
      <label class="svc-label">Email</label>
      <input type="email" name="contact_email" class="svc-input"
        value="{{ old('contact_email', $service->contact_email ?? ($prefill['contact_email'] ?? '')) }}"
        placeholder="your@email.com">
    </div>

    {{-- Фото --}}
    <div style="font-family:'Unbounded',sans-serif; font-size:0.8rem; font-weight:700; margin:24px 0 20px; padding-bottom:14px; border-bottom:1px solid var(--border);">Фотографии</div>

    @if(isset($service) && $service->images && count($service->images) > 0)
      <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:12px;">
        @foreach($service->images as $img)
          <img src="/storage/{{ $img }}" style="width:90px; height:68px; object-fit:cover; border-radius:4px; border:1px solid var(--border);">
        @endforeach
      </div>
    @endif

    <div class="svc-group">
      <input type="file" name="images[]" multiple accept="image/*" class="svc-input" style="padding:10px 14px; cursor:pointer;">
      <div style="font-size:0.72rem; color:var(--muted); margin-top:6px;">До 5 фото, JPG/PNG, до 5 МБ каждое</div>
    </div>

    {{-- Тариф (только при создании) --}}
    @if(!isset($service) && $tariffs->count() > 0)
      @php
        $tariffGroups = $tariffs->groupBy('slug');
      @endphp

      <div style="font-family:'Unbounded',sans-serif; font-size:0.8rem; font-weight:700; margin:24px 0 8px; padding-bottom:14px; border-bottom:1px solid var(--border);">Тариф размещения</div>
      <p style="font-size:0.82rem; color:var(--muted); margin-bottom:20px; line-height:1.6;">Выберите тип и срок размещения. Оплата производится после одобрения модератором.</p>

      {{-- Скрытое поле тарифа --}}
      <input type="hidden" name="tariff_id" id="selected-tariff-id" value="{{ $tariffs->first()->id }}">

      {{-- Карточки тарифов --}}
      <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:14px; margin-bottom:20px;" id="tariff-cards">
        @foreach($tariffGroups as $slug => $group)
          @php
            $first = $group->first();
            $isFree = $first->price == 0;
          @endphp
          <div class="tariff-card {{ $loop->first ? 'selected' : '' }}"
               data-slug="{{ $slug }}"
               onclick="selectTariff('{{ $slug }}', this)">
            <div style="font-size:1.4rem; margin-bottom:8px;">{{ $first->is_top ? '🏆' : ($first->is_featured ? '⭐' : '📌') }}</div>
            <div style="font-family:'Unbounded',sans-serif; font-size:0.85rem; font-weight:700; margin-bottom:6px;">{{ $first->name }}</div>
            <div style="font-size:0.75rem; color:var(--muted); margin-bottom:10px; line-height:1.4;">
              @if($first->is_top)
                В топе раздела, выделено цветом
              @elseif($first->is_featured)
                Выделено в общем списке
              @else
                Стандартное размещение в списке
              @endif
            </div>
            <div style="font-family:'Unbounded',sans-serif; font-size:1rem; font-weight:700; color:{{ $isFree ? '#2e7d32' : 'var(--accent)' }};">
              {{ $isFree ? 'Бесплатно' : 'от ' . number_format($first->price, 0, '.', ' ') . ' ₽' }}
            </div>
          </div>
        @endforeach
      </div>

      {{-- Срок размещения — меняется динамически --}}
      <div style="background:var(--paper); border:1px solid var(--border); border-radius:8px; padding:20px;" id="duration-block">
        <label class="svc-label" style="margin-bottom:12px;">Срок размещения</label>
        <div style="display:flex; gap:10px; flex-wrap:wrap;" id="duration-buttons">
          {{-- Заполняется JS --}}
        </div>
        <div style="margin-top:14px; font-size:0.82rem; color:var(--muted);" id="price-display"></div>
      </div>

      {{-- JSON тарифов для JS --}}
      @php
        $tariffsJson = json_encode($tariffs->map(function($t) {
          return [
            'id'            => $t->id,
            'slug'          => $t->slug,
            'duration_days' => $t->duration_days,
            'price'         => (float)$t->price,
            'name'          => $t->name,
          ];
        })->values()->all());
        $firstSlug = $tariffGroups->keys()->first();
      @endphp

      <div id="tariffs-data"
           data-first-slug="{{ $firstSlug }}"
           style="display:none;"></div>
      <script id="tariffs-json" type="application/json">{!! $tariffsJson !!}</script>

      <script>
        var tariffsData = JSON.parse(document.getElementById('tariffs-json').textContent);
        var currentSlug = document.getElementById('tariffs-data').getAttribute('data-first-slug');

        function selectTariff(slug, el) {
          currentSlug = slug;
          // Убираем selected у всех
          document.querySelectorAll('.tariff-card').forEach(c => c.classList.remove('selected'));
          el.classList.add('selected');
          renderDurations();
        }

        function renderDurations() {
          const options = tariffsData.filter(t => t.slug === currentSlug);
          const container = document.getElementById('duration-buttons');
          const priceDisplay = document.getElementById('price-display');
          container.innerHTML = '';

          options.forEach((t, i) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'duration-btn' + (i === 0 ? ' active' : '');
            btn.textContent = t.duration_days + ' дней';
            btn.dataset.tariffId = t.id;
            btn.dataset.price = t.price;
            btn.onclick = function() {
              document.querySelectorAll('.duration-btn').forEach(b => b.classList.remove('active'));
              this.classList.add('active');
              document.getElementById('selected-tariff-id').value = this.dataset.tariffId;
              updatePriceDisplay(this.dataset.price, t.duration_days);
            };
            container.appendChild(btn);
          });

          // Выбираем первый
          if (options.length > 0) {
            document.getElementById('selected-tariff-id').value = options[0].id;
            updatePriceDisplay(options[0].price, options[0].duration_days);
          }
        }

        function updatePriceDisplay(price, days) {
          const el = document.getElementById('price-display');
          if (price == 0) {
            el.innerHTML = '✓ Бесплатное размещение на <strong>' + days + ' дней</strong>';
            el.style.color = '#2e7d32';
          } else {
            el.innerHTML = 'Стоимость: <strong style="color:var(--accent); font-family:Unbounded,sans-serif;">' + parseInt(price).toLocaleString('ru') + ' ₽</strong> на <strong>' + days + ' дней</strong>. Оплата после одобрения.';
            el.style.color = 'var(--muted)';
          }
        }

        // Инициализация
        document.addEventListener('DOMContentLoaded', renderDurations);
      </script>
    @endif

    <div style="margin-top:32px; display:flex; gap:12px; align-items:center;">
      <button type="submit"
        style="padding:14px 32px; background:var(--accent); color:#fff; border:none; border-radius:6px; font-family:'Raleway',sans-serif; font-size:0.9rem; font-weight:500; cursor:pointer; transition:background 0.2s;"
        onmouseover="this.style.background='#b8511e'" onmouseout="this.style.background='var(--accent)'">
        {{ isset($service) ? 'Сохранить изменения' : 'Отправить на модерацию →' }}
      </button>
      <a href="/profile/services" style="font-size:0.82rem; color:var(--muted); text-decoration:none;">Отмена</a>
    </div>

  </form>

</section>
</div>

@push('scripts')
<script>
const phoneInput = document.getElementById('phone-input');
if (phoneInput) {
  phoneInput.addEventListener('input', function() {
    let d = this.value.replace(/\D/g, '');
    if (d.startsWith('8')) d = '7' + d.slice(1);
    if (d.length > 0 && !d.startsWith('7')) d = '7' + d;
    d = d.slice(0, 11);
    let f = '';
    if (d.length > 0) f = '+' + d[0];
    if (d.length > 1) f += ' ' + d.slice(1,4);
    if (d.length > 4) f += ' ' + d.slice(4,7);
    if (d.length > 7) f += ' ' + d.slice(7,9);
    if (d.length > 9) f += ' ' + d.slice(9,11);
    this.value = f;
  });
  phoneInput.addEventListener('focus', function() { if (!this.value) this.value = '+7 '; });
  phoneInput.addEventListener('blur',  function() { if (this.value === '+7 ') this.value = ''; });
}
</script>
@endpush

@endsection
