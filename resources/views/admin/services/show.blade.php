@extends('layouts.admin')
@section('title', 'Услуга: ' . $service->title)
@section('admin_content')

<div style="margin-bottom:20px; display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
  <a href="/admin/services" class="btn btn-outline btn-sm">← Все услуги</a>
  <span class="badge badge-{{ $service->status }}">
    {{ match($service->status) {
      'draft'           => 'Черновик',
      'pending'         => 'На модерации',
      'approved_unpaid' => 'Ожидает оплаты',
      'published'       => 'Опубликовано',
      'rejected'        => 'Отклонено',
      'expired'         => 'Истекло',
      default           => $service->status,
    } }}
  </span>
</div>

<div class="form-grid">

  {{-- ЛЕВАЯ КОЛОНКА — данные услуги --}}
  <div>
    <div class="form-card" style="margin-bottom:16px;">
      <h3>{{ $service->title }}</h3>

      <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:20px; font-size:0.82rem;">
        <div>
          <div style="color:var(--muted); font-size:0.72rem; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:4px;">Категория</div>
          <div>{{ $service->category?->icon }} {{ $service->category?->name ?? '—' }}</div>
        </div>
        <div>
          <div style="color:var(--muted); font-size:0.72rem; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:4px;">Автор</div>
          <div>{{ $service->user?->name ?? 'Аноним' }}</div>
          @if($service->user?->email)
            <div style="color:var(--muted); font-size:0.75rem;">{{ $service->user->email }}</div>
          @endif
        </div>
        <div>
          <div style="color:var(--muted); font-size:0.72rem; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:4px;">Подано</div>
          <div>{{ $service->created_at->format('d.m.Y H:i') }}</div>
        </div>
        <div>
          <div style="color:var(--muted); font-size:0.72rem; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:4px;">Выбранный тариф</div>
          @if($service->tariff)
            <div style="font-weight:600; color:var(--accent);">
              {{ $service->tariff->name }} — {{ $service->tariff->price == 0 ? 'Бесплатно' : number_format($service->tariff->price, 0, '.', ' ').' ₽' }}
            </div>
            <div style="color:var(--muted); font-size:0.75rem;">{{ $service->tariff->duration_days }} дней</div>
          @else
            <div style="color:var(--muted);">Не выбран</div>
          @endif
        </div>
      </div>

      @if($service->description)
        <div style="font-size:0.88rem; line-height:1.7; color:var(--ink); padding:16px; background:var(--paper); border-radius:6px; margin-bottom:16px;">
          {!! $service->description !!}
        </div>
      @endif

      {{-- Контакты --}}
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; font-size:0.82rem; padding:14px; background:var(--paper); border-radius:6px;">
        @if($service->contact_name)
          <div><span style="color:var(--muted);">Имя:</span> {{ $service->contact_name }}</div>
        @endif
        @if($service->contact_phone)
          <div><span style="color:var(--muted);">Телефон:</span> {{ $service->contact_phone }}</div>
        @endif
        @if($service->contact_email)
          <div><span style="color:var(--muted);">Email:</span> {{ $service->contact_email }}</div>
        @endif
        @if($service->website)
          <div><span style="color:var(--muted);">Сайт:</span>
            <a href="{{ $service->website }}" target="_blank" style="color:var(--accent);">{{ $service->website }}</a>
          </div>
        @endif
      </div>

      @if($service->images && count($service->images) > 0)
        <div style="display:flex; gap:8px; flex-wrap:wrap; margin-top:16px;">
          @foreach($service->images as $img)
            <img src="/storage/{{ $img }}" style="width:100px; height:75px; object-fit:cover; border-radius:4px; border:1px solid var(--border);">
          @endforeach
        </div>
      @endif
    </div>

    {{-- История --}}
    @if($service->reject_reason)
      <div class="form-card" style="border-left:3px solid #dc3545;">
        <h3 style="color:#dc3545;">Причина отклонения</h3>
        <p style="font-size:0.85rem;">{{ $service->reject_reason }}</p>
      </div>
    @endif
  </div>

  {{-- ПРАВАЯ КОЛОНКА — действия --}}
  <div>

    {{-- ОДОБРИТЬ --}}
    @if(in_array($service->status, ['pending', 'rejected']))
      <div class="form-card" style="margin-bottom:16px; border-left:3px solid #28a745;">
        <h3 style="color:#28a745;">Одобрить услугу</h3>
        <form action="/admin/services/{{ $service->id }}/approve" method="POST">
          @csrf @method('PUT')

          <div class="form-group">
            <label class="form-label">Тариф *</label>
            <select name="tariff_id" class="form-select" required id="tariff-select" onchange="updateDuration()">
              <option value="">— Выберите тариф —</option>
              @foreach($tariffs as $tariff)
                <option value="{{ $tariff->id }}"
                  data-days="{{ $tariff->duration_days }}"
                  data-price="{{ $tariff->price }}"
                  {{ $service->tariff_id == $tariff->id ? 'selected' : '' }}>
                  {{ $tariff->name }}
                  ({{ $tariff->duration_days }} дн.,
                  {{ $tariff->price == 0 ? 'бесплатно' : number_format($tariff->price, 0, '.', ' ').' ₽' }})
                </option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">Срок размещения (дней) *</label>
            <input type="number" name="duration_days" id="duration-days" class="form-input"
              value="{{ $service->tariff?->duration_days ?? 30 }}" min="1" max="365" required>
            <div style="font-size:0.72rem; color:var(--muted); margin-top:4px;" id="expire-preview"></div>
          </div>

          <button type="submit" class="btn btn-success" style="width:100%; justify-content:center;">
            ✓ Одобрить
          </button>
        </form>
      </div>
    @endif

    {{-- ОПУБЛИКОВАТЬ (после оплаты) --}}
    @if($service->status === 'approved_unpaid')
      <div class="form-card" style="margin-bottom:16px; border-left:3px solid #0088cc;">
        <h3 style="color:#0088cc;">Опубликовать (оплата получена)</h3>
        <p style="font-size:0.78rem; color:var(--muted); margin-bottom:16px;">Подтвердите публикацию после получения оплаты от пользователя.</p>
        <form action="/admin/services/{{ $service->id }}/publish" method="POST">
          @csrf @method('PUT')
          <div class="form-group">
            <label class="form-label">Срок размещения (дней)</label>
            <input type="number" name="duration_days" class="form-input"
              value="{{ $service->tariff?->duration_days ?? 30 }}" min="1" max="365" required>
          </div>
          <button type="submit" class="btn btn-accent" style="width:100%; justify-content:center;">
            🚀 Опубликовать
          </button>
        </form>
      </div>
    @endif

    {{-- СНЯТЬ С ПУБЛИКАЦИИ --}}
    @if($service->status === 'published')
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Управление</h3>
        <div style="font-size:0.82rem; color:var(--muted); margin-bottom:12px;">
          Опубликовано: {{ $service->published_at?->format('d.m.Y') }}<br>
          Истекает: {{ $service->expires_at?->format('d.m.Y') }}
          @if($service->expires_at && $service->expires_at->diffInDays() <= 7)
            <span style="color:#dc3545; font-weight:500;">— скоро!</span>
          @endif
        </div>
        <form action="/admin/services/{{ $service->id }}/expire" method="POST">
          @csrf @method('PUT')
          <button type="submit" class="btn btn-outline" style="width:100%; justify-content:center; color:#dc3545; border-color:#dc3545;"
            onclick="return confirm('Снять с публикации?')">
            Снять с публикации
          </button>
        </form>
      </div>
    @endif

    {{-- ОТКЛОНИТЬ --}}
    @if(in_array($service->status, ['pending', 'approved_unpaid']))
      <div class="form-card" style="border-left:3px solid #dc3545;">
        <h3 style="color:#dc3545;">Отклонить</h3>
        <form action="/admin/services/{{ $service->id }}/reject" method="POST">
          @csrf @method('PUT')
          <div class="form-group">
            <label class="form-label">Причина *</label>
            <textarea name="reject_reason" class="form-textarea" required
              style="min-height:80px;"
              placeholder="Объясните причину отклонения..."></textarea>
          </div>
          <button type="submit" class="btn btn-danger" style="width:100%; justify-content:center;"
            onclick="return confirm('Отклонить услугу?')">
            ✕ Отклонить
          </button>
        </form>
      </div>
    @endif

    {{-- Редактирование --}}
    <div style="margin-top:12px;">
      <a href="/admin/services/{{ $service->id }}/edit" class="btn btn-outline" style="width:100%; justify-content:center;">
        ✏️ Редактировать
      </a>
    </div>

  </div>
</div>

<script>
function updateDuration() {
  const sel = document.getElementById('tariff-select');
  const opt = sel.options[sel.selectedIndex];
  if (opt.dataset.days) {
    document.getElementById('duration-days').value = opt.dataset.days;
  }
  updatePreview();
}
function updatePreview() {
  const days = parseInt(document.getElementById('duration-days').value) || 0;
  if (days > 0) {
    const d = new Date();
    d.setDate(d.getDate() + days);
    document.getElementById('expire-preview').textContent =
      'Истекает: ' + d.toLocaleDateString('ru-RU');
  }
}
document.getElementById('duration-days')?.addEventListener('input', updatePreview);
document.addEventListener('DOMContentLoaded', updatePreview);
</script>

@endsection
