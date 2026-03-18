@extends('layouts.admin')
@section('title', 'Структура сайта')
@section('admin_content')

<div style="display:grid; grid-template-columns:35% 65%; gap:0; background:var(--border); border:1px solid var(--border); border-radius:8px; overflow:hidden; min-height:600px;">
  {{-- ЛЕВАЯ КОЛОНКА — Разделы --}}
  <div style="background:var(--ink); color:var(--paper);">

    <div style="padding:20px 24px; border-bottom:1px solid rgba(255,255,255,0.08); display:flex; align-items:center; justify-content:space-between;">
      <div style="font-family:'Unbounded',sans-serif; font-size:0.78rem; font-weight:700; letter-spacing:0.08em; text-transform:uppercase;">
        Разделы сайта
      </div>
      <a href="/admin/sections/create" class="btn btn-accent btn-sm">+</a>
    </div>

    <div id="sections-list">
      @foreach($sections as $section)
        <div class="section-item {{ $loop->first ? 'active' : '' }}"
          data-id="{{ $section->id }}"
          onclick="loadCategories({{ $section->id }}, this)"
          style="padding:16px 24px; cursor:pointer; border-bottom:1px solid rgba(255,255,255,0.06); transition:background 0.15s;
          {{ $loop->first ? 'background:rgba(255,255,255,0.08);' : '' }}">

          <div style="display:flex; align-items:center; justify-content:space-between; gap:8px;">
            <div style="display:flex; align-items:center; gap:10px;">
              <span style="font-size:1.2rem;">{{ $section->icon ?? '📄' }}</span>
              <div>
                <div style="font-weight:500; font-size:0.88rem;">{{ $section->name }}</div>
                <div style="font-size:0.68rem; opacity:0.45; margin-top:2px;">{{ $section->url }}</div>
              </div>
            </div>
            <div style="display:flex; align-items:center; gap:6px; flex-shrink:0;">
              @if(!$section->is_active)
                <span style="font-size:0.62rem; background:rgba(255,255,255,0.1); padding:2px 6px; border-radius:10px; opacity:0.6;">скрыт</span>
              @endif
              <a href="/admin/sections/{{ $section->id }}/edit"
                onclick="event.stopPropagation()"
                style="color:rgba(255,255,255,0.4); font-size:0.75rem; text-decoration:none; padding:4px 8px; border-radius:4px; transition:background 0.15s;"
                onmouseover="this.style.background='rgba(255,255,255,0.1)'"
                onmouseout="this.style.background='transparent'">
                ✏️
              </a>
            </div>
          </div>

          {{-- Счётчик категорий --}}
          <div style="margin-top:8px; font-size:0.68rem; opacity:0.4;">
            {{ \App\Models\Category::where('type', $section->slug)->count() }} категорий
          </div>
        </div>
      @endforeach
    </div>

  </div>

  {{-- ПРАВАЯ КОЛОНКА — Категории --}}
  <div style="background:var(--card);">

    <div style="padding:20px 24px; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between;">
      <div style="font-family:'Unbounded',sans-serif; font-size:0.78rem; font-weight:700; letter-spacing:0.08em; text-transform:uppercase; color:var(--ink);" id="categories-title">
        {{ $sections->first()?->name ?? 'Категории' }}
      </div>
      <a href="/admin/categories/create?type=news" id="add-category-btn" class="btn btn-accent btn-sm"
        href="/admin/categories/create?type={{ $sections->first()?->slug }}">
        + Категория
      </a>
    </div>

    <div id="categories-content" style="padding:0;">
      {{-- Загружается через AJAX --}}
      @if($sections->first())
        @include('admin.sections.categories_partial', ['section' => $sections->first(), 'categories' => \App\Models\Category::ofType($sections->first()->slug)->get()])
      @endif
    </div>

  </div>
</div>

<style>
  .section-item:hover { background: rgba(255,255,255,0.05) !important; }
  .section-item.active { background: rgba(255,255,255,0.08) !important; border-left: 3px solid var(--accent); }

</style>

<script>
function loadCategories(sectionId, el) {
  // Убираем активный класс со всех
  document.querySelectorAll('.section-item').forEach(i => {
    i.classList.remove('active');
    i.style.borderLeft = '';
  });

  // Добавляем активный класс
  el.classList.add('active');
  el.style.borderLeft = '3px solid var(--accent)';

  // Загружаем категории через AJAX
  document.getElementById('categories-content').innerHTML = '<div style="padding:40px; text-align:center; color:var(--muted);">Загрузка...</div>';

  fetch(`/admin/sections/${sectionId}/categories`)
    .then(r => r.json())
    .then(data => {
      document.getElementById('categories-title').textContent = data.section_name + ' — Категории';
      document.getElementById('add-category-btn').href = `/admin/categories/create?type=${data.section_slug}`;
      document.getElementById('categories-content').innerHTML = data.html;
    });
}
</script>

@endsection

