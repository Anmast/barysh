{{-- ============================================================
     resources/views/admin/sections/categories_partial.blade.php
     ============================================================ --}}

{{-- Кнопки управления разделом --}}
<div style="padding:12px 16px; background:var(--paper); border-bottom:1px solid var(--border); display:flex; gap:8px; flex-wrap:wrap;">
  <a href="/admin/sections/{{ $section->id }}/edit" class="btn btn-outline btn-sm">✏️ Редактировать раздел</a>
  <form action="/admin/sections/{{ $section->id }}" method="POST" onsubmit="return confirm('Удалить раздел?')" style="display:inline;">
    @csrf @method('DELETE')
    <button type="submit" class="btn btn-danger btn-sm">✕ Удалить</button>
  </form>
</div>

@if($categories->isEmpty())
  <div style="padding:64px 32px; text-align:center; color:var(--muted);">
    <div style="font-size:2.5rem; margin-bottom:12px;">🏷️</div>
    <p style="font-family:'Unbounded',sans-serif; font-size:0.82rem; font-weight:700; margin-bottom:8px;">Категорий нет</p>
    <p style="font-size:0.78rem; margin-bottom:16px;">Добавьте первую категорию для этого раздела</p>
    <a href="/admin/categories/create?type={{ $section->slug }}" class="btn btn-accent btn-sm">+ Добавить</a>
  </div>
@else
  <div style="overflow-x:auto; -webkit-overflow-scrolling:touch;">
  <table style="width:100%; border-collapse:collapse; min-width:400px;">
    <thead>
      <tr style="background:var(--paper);">
        <th style="padding:10px 16px; text-align:left; font-size:0.68rem; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:var(--muted); border-bottom:1px solid var(--border);">Иконка</th>
        <th style="padding:10px 16px; text-align:left; font-size:0.68rem; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:var(--muted); border-bottom:1px solid var(--border);">Название</th>
        <th style="padding:10px 16px; text-align:left; font-size:0.68rem; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:var(--muted); border-bottom:1px solid var(--border);">Порядок</th>
        <th style="padding:10px 16px; text-align:left; font-size:0.68rem; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:var(--muted); border-bottom:1px solid var(--border);">Фото</th>
      </tr>
    </thead>
    <tbody>
      @foreach($categories as $cat)
        <tr style="border-bottom:1px solid var(--border);" onmouseover="this.style.background='#fff'" onmouseout="this.style.background=''">
          <td style="padding:14px 16px; font-size:1.3rem; text-align:center;">{{ $cat->icon ?? '—' }}</td>
          <td style="padding:14px 16px;">
            <div style="font-weight:500; font-size:0.88rem; margin-bottom:4px;">{{ $cat->name }}</div>
            @if($cat->seo_title)
              <div style="font-size:0.68rem; color:var(--muted); margin-bottom:6px;">SEO: {{ $cat->seo_title }}</div>
            @endif
            <div style="display:flex; gap:6px; flex-wrap:wrap;">
              <a href="/admin/categories/{{ $cat->id }}/edit" style="padding:4px 8px; border:1.5px solid var(--border); border-radius:4px; font-size:0.72rem; color:var(--ink); text-decoration:none;">✏️ Редактировать</a>
              <form action="/admin/categories/{{ $cat->id }}" method="POST" onsubmit="return confirm('Удалить?')" style="display:inline;">
                @csrf @method('DELETE')
                <button type="submit" style="padding:4px 8px; background:#dc3545; color:#fff; border:none; border-radius:4px; font-size:0.72rem; cursor:pointer;">✕</button>
              </form>
            </div>
          </td>
          <td style="padding:14px 16px; font-size:0.82rem; color:var(--muted); text-align:center;">{{ $cat->sort_order }}</td>
          <td style="padding:14px 16px;">
            @if($cat->image)
              <img src="/storage/{{ $cat->image }}" style="width:48px; height:30px; object-fit:cover; border-radius:3px;">
            @else
              <span style="font-size:0.72rem; color:var(--muted);">—</span>
            @endif
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
  </div>

  <div style="padding:16px 24px; border-top:1px solid var(--border); text-align:right;">
    <a href="/admin/categories/create?type={{ $section->slug }}" class="btn btn-accent btn-sm">+ Добавить категорию</a>
  </div>
@endif
