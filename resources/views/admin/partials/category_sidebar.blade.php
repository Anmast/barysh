{{-- ============================================================
     resources/views/admin/partials/category_sidebar.blade.php

     Универсальная левая панель категорий для разделов:
     news, ads, places, services

     Переменные:
       $sectionType    — строка: 'news' | 'ads' | 'places' | 'services'
       $categories     — коллекция Category
       $currentCatSlug — slug активной категории (из request('category'))
       $createUrl      — URL для создания новой записи раздела
       $sectionLabel   — заголовок панели
       $baseUrl        — базовый URL раздела (напр. /admin/news)
     ============================================================ --}}

<div style="width:220px; flex-shrink:0; background:var(--ink); color:var(--paper); display:flex; flex-direction:column; min-height:500px; border-radius:8px 0 0 8px;">

  {{-- Заголовок --}}
  <div style="padding:18px 20px; border-bottom:1px solid rgba(255,255,255,0.08); display:flex; align-items:center; justify-content:space-between; gap:8px; flex-shrink:0;">
    <div style="font-family:'Unbounded',sans-serif; font-size:0.72rem; font-weight:700; letter-spacing:0.08em; text-transform:uppercase; opacity:0.9;">
      Категории
    </div>
    <a href="/admin/categories/create?type={{ $sectionType }}"
       title="Добавить категорию"
       style="width:26px; height:26px; background:rgba(212,98,42,0.8); color:#fff; border-radius:4px; display:flex; align-items:center; justify-content:center; font-size:1rem; text-decoration:none; flex-shrink:0; transition:background 0.15s;"
       onmouseover="this.style.background='var(--accent)'"
       onmouseout="this.style.background='rgba(212,98,42,0.8)'">+</a>
  </div>

  {{-- «Все» —  без фильтра --}}
  <a href="{{ $baseUrl }}"
     style="display:flex; align-items:center; gap:10px; padding:12px 20px; font-size:0.82rem; font-weight:500; text-decoration:none; border-bottom:1px solid rgba(255,255,255,0.05); transition:background 0.15s; flex-shrink:0;
     {{ !$currentCatSlug ? 'background:rgba(255,255,255,0.1); border-left:3px solid var(--accent); color:#fff;' : 'color:rgba(255,255,255,0.55);' }}">
    <span style="font-size:1rem;">📋</span>
    <span>Все</span>
    @if(isset($totalCount))
      <span style="margin-left:auto; font-size:0.68rem; opacity:0.4;">{{ $totalCount }}</span>
    @endif
  </a>

  {{-- Список категорий --}}
  <div style="flex:1; overflow-y:auto;">
    @forelse($categories as $cat)
      @php
        $isActive = ($currentCatSlug === $cat->slug);
        // Строим URL с учётом возможных доп. параметров (filter для ads)
        $params = array_filter(['category' => $cat->slug, 'filter' => request('filter')]);
        $catUrl = $baseUrl . '?' . http_build_query($params);
      @endphp
      <a href="{{ $catUrl }}"
         style="display:flex; align-items:center; gap:10px; padding:11px 20px; font-size:0.82rem; text-decoration:none; border-bottom:1px solid rgba(255,255,255,0.04); transition:background 0.15s;
         {{ $isActive
             ? 'background:rgba(255,255,255,0.1); border-left:3px solid var(--accent); color:#fff; font-weight:500;'
             : 'color:rgba(255,255,255,0.55);' }}"
         onmouseover="if(!this.classList.contains('cat-active')) this.style.background='rgba(255,255,255,0.05)'"
         onmouseout="if(!this.classList.contains('cat-active')) this.style.background=''">
        <span style="font-size:1rem; flex-shrink:0;">{{ $cat->icon ?? '🏷️' }}</span>
        <span style="line-height:1.3;">{{ $cat->name }}</span>
        @if(isset($cat->items_count) && $cat->items_count > 0)
          <span style="margin-left:auto; font-size:0.65rem; background:rgba(255,255,255,0.1); padding:1px 6px; border-radius:8px; flex-shrink:0;">{{ $cat->items_count }}</span>
        @endif
      </a>
    @empty
      <div style="padding:24px 20px; font-size:0.78rem; color:rgba(255,255,255,0.3); text-align:center;">
        Нет категорий
      </div>
    @endforelse
  </div>

  {{-- Нижняя ссылка на управление категориями --}}
  <div style="padding:12px 20px; border-top:1px solid rgba(255,255,255,0.08); flex-shrink:0;">
    <a href="/admin/sections"
       style="font-size:0.68rem; color:rgba(255,255,255,0.3); text-decoration:none; letter-spacing:0.05em; transition:color 0.15s;"
       onmouseover="this.style.color='rgba(255,255,255,0.6)'"
       onmouseout="this.style.color='rgba(255,255,255,0.3)'">
      ⚙️ Управление разделами
    </a>
  </div>

</div>
