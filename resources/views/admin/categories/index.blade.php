{{-- ============================================================ --}}
{{-- resources/views/admin/categories/index.blade.php --}}
{{-- ============================================================ --}}
@extends('layouts.admin')
@section('title', 'Категории')
@section('admin_content')

<div class="admin-section-header">
  <div class="admin-section-title">Управление категориями</div>
  <a href="/admin/categories/create" class="btn btn-accent">+ Добавить категорию</a>
</div>

@php
  $sections = [
    'news'     => ['label' => '📰 Новости',     'items' => $news],
    'ads'      => ['label' => '📌 Объявления',  'items' => $ads],
    'places'   => ['label' => '🗺️ Места',       'items' => $places],
    'services' => ['label' => '🔧 Услуги',      'items' => $services],
  ];
@endphp

@foreach($sections as $type => $section)
  <div style="margin-bottom: 32px;">
    <div style="font-family:'Unbounded',sans-serif; font-size:0.82rem; font-weight:700; margin-bottom:12px; color:var(--muted);">
      {{ $section['label'] }}
    </div>

    <div style="overflow-x:auto; -webkit-overflow-scrolling:touch;">
    <table class="admin-table" style="min-width:600px;">
      <thead>
        <tr>
          <th>Иконка</th>
          <th>Название</th>
          <th>Slug</th>
          <th>SEO заголовок</th>
          <th>Порядок</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @forelse($section['items'] as $cat)
          <tr>
            <td style="font-size:1.4rem; text-align:center;">{{ $cat->icon ?? '—' }}</td>
            <td style="font-weight:500;">{{ $cat->name }}</td>
            <td style="font-size:0.78rem; color:var(--muted); font-family:monospace;">{{ $cat->slug }}</td>
            <td style="font-size:0.78rem; color:var(--muted);">{{ $cat->seo_title ?: '—' }}</td>
            <td style="font-size:0.82rem; text-align:center;">{{ $cat->sort_order }}</td>
            <td>
              <div style="display:flex; gap:6px;">
                <a href="/admin/categories/{{ $cat->id }}/edit" class="btn btn-outline btn-sm">Редактировать</a>
                <form action="/admin/categories/{{ $cat->id }}" method="POST" onsubmit="return confirm('Удалить категорию? Материалы останутся, но без категории.')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">✕</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" style="text-align:center; padding:24px; color:var(--muted);">
              Нет категорий. <a href="/admin/categories/create" style="color:var(--accent);">Добавить →</a>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
    </div>
  </div>
@endforeach

@endsection
