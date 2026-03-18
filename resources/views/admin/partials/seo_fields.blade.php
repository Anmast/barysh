{{-- ============================================================
     resources/views/admin/partials/seo_fields.blade.php
     Подключать в любой форме: @include('admin.partials.seo_fields')
     ============================================================ --}}

<div class="form-card" style="margin-top:16px; border-left:3px solid var(--accent);">
  <h3>🔍 SEO настройки</h3>

  <div class="form-group">
    <label class="form-label">SEO заголовок
      <span style="font-weight:400; color:var(--muted); font-size:0.68rem; text-transform:none; letter-spacing:0;">(если отличается от основного, до 60 символов)</span>
    </label>
    <input type="text" name="seo_title" class="form-input" maxlength="60"
      value="{{ old('seo_title', $model->seo_title ?? '') }}"
      placeholder="Оставьте пустым — будет использован основной заголовок"
      oninput="updateCounter(this, 'seo_title_count', 60)">
    <div style="font-size:0.68rem; color:var(--muted); margin-top:4px; text-align:right;">
      <span id="seo_title_count">{{ strlen(old('seo_title', $model->seo_title ?? '')) }}</span>/60
    </div>
  </div>

  <div class="form-group">
    <label class="form-label">Meta Description
      <span style="font-weight:400; color:var(--muted); font-size:0.68rem; text-transform:none; letter-spacing:0;">(до 160 символов — отображается в сниппете поиска)</span>
    </label>
    <textarea name="seo_description" class="form-textarea" style="min-height:80px;" maxlength="160"
      placeholder="Краткое описание страницы для поисковиков..."
      oninput="updateCounter(this, 'seo_desc_count', 160)">{{ old('seo_description', $model->seo_description ?? '') }}</textarea>
    <div style="font-size:0.68rem; color:var(--muted); margin-top:4px; text-align:right;">
      <span id="seo_desc_count">{{ strlen(old('seo_description', $model->seo_description ?? '')) }}</span>/160
    </div>
  </div>

  <div class="form-group">
    <label class="form-label">Ключевые слова
      <span style="font-weight:400; color:var(--muted); font-size:0.68rem; text-transform:none; letter-spacing:0;">(через запятую, 5-10 слов)</span>
    </label>
    <input type="text" name="seo_keywords" class="form-input"
      value="{{ old('seo_keywords', $model->seo_keywords ?? '') }}"
      placeholder="Барыш, новости, событие, Ульяновская область">
  </div>

  @if(isset($showOgImage) && $showOgImage)
  <div class="form-group">
    <label class="form-label">OG-изображение для соцсетей
      <span style="font-weight:400; color:var(--muted); font-size:0.68rem; text-transform:none; letter-spacing:0;">(1200×630px — для ВКонтакте, Telegram)</span>
    </label>
    @if(isset($model) && $model->og_image)
      <img src="/storage/{{ $model->og_image }}" style="width:100%; max-height:120px; object-fit:cover; border-radius:4px; margin-bottom:8px;">
    @endif
    <input type="file" name="og_image" class="form-input" accept="image/*" style="padding:8px;">
    <div style="font-size:0.68rem; color:var(--muted); margin-top:4px;">
      Если не задано — используется обложка материала
    </div>
  </div>

  <div class="form-group">
    <label class="form-label">Canonical URL
      <span style="font-weight:400; color:var(--muted); font-size:0.68rem; text-transform:none; letter-spacing:0;">(обычно оставлять пустым)</span>
    </label>
    <input type="text" name="canonical_url" class="form-input"
      value="{{ old('canonical_url', $model->canonical_url ?? '') }}"
      placeholder="https://barysh.online/news/...">
  </div>
  @endif

  {{-- PREVIEW --}}
  <div style="background:var(--paper); border:1px solid var(--border); border-radius:6px; padding:16px; margin-top:8px;">
    <div style="font-size:0.72rem; color:var(--muted); margin-bottom:10px; text-transform:uppercase; letter-spacing:0.08em;">Превью в поиске</div>
    <div style="font-size:0.9rem; color:#1a0dab; font-weight:500; margin-bottom:2px;" id="preview_title">
      {{ old('seo_title', $model->seo_title ?? $model->title ?? $model->name ?? 'Заголовок страницы') }} — Барыш Online
    </div>
    <div style="font-size:0.75rem; color:#006621; margin-bottom:4px;">barysh.online › ...</div>
    <div style="font-size:0.82rem; color:#545454; line-height:1.4;" id="preview_desc">
      {{ old('seo_description', $model->seo_description ?? 'Описание страницы появится здесь...') }}
    </div>
  </div>
</div>

<script>
function updateCounter(el, countId, max) {
  document.getElementById(countId).textContent = el.value.length;
  el.style.borderColor = el.value.length > max * 0.9 ? '#d4622a' : '';
}

// Живое превью
const titleField = document.querySelector('[name="title"], [name="name"]');
const seoTitleField = document.querySelector('[name="seo_title"]');
const seoDescField = document.querySelector('[name="seo_description"]');
const previewTitle = document.getElementById('preview_title');
const previewDesc = document.getElementById('preview_desc');

function updatePreview() {
  const title = (seoTitleField?.value || titleField?.value || '').trim();
  if (previewTitle) previewTitle.textContent = (title || 'Заголовок') + ' — Барыш Online';
  if (previewDesc && seoDescField) {
    previewDesc.textContent = seoDescField.value || 'Описание страницы появится здесь...';
  }
}

titleField?.addEventListener('input', updatePreview);
seoTitleField?.addEventListener('input', updatePreview);
seoDescField?.addEventListener('input', updatePreview);
</script>
