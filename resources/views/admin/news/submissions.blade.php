@extends('layouts.admin')
@section('title', 'Предложенные новости')
@section('admin_content')

{{-- Табы --}}
<div style="display:flex; gap:0; overflow-x:auto; background:var(--card); border:1px solid var(--border); border-radius:8px; overflow:hidden; margin-bottom:24px; -webkit-overflow-scrolling:touch;">
  @php
    $tabs = [
      'pending'  => ['label' => '⏳ На рассмотрении', 'color' => '#e65100'],
      'approved' => ['label' => '✓ Одобренные',       'color' => '#2e7d32'],
      'rejected' => ['label' => '✕ Отклонённые',      'color' => '#721c24'],
      'all'      => ['label' => 'Все',                 'color' => 'var(--muted)'],
    ];
  @endphp
  @foreach($tabs as $key => $tab)
    <a href="?filter={{ $key }}"
      style="display:inline-flex; align-items:center; gap:6px; padding:13px 18px; font-size:0.75rem; font-weight:600; text-decoration:none; white-space:nowrap; border-right:1px solid var(--border); transition:background 0.15s;
      color:{{ $filter === $key ? $tab['color'] : 'var(--muted)' }};
      background:{{ $filter === $key ? 'var(--paper)' : 'transparent' }};
      border-bottom:{{ $filter === $key ? '2px solid '.$tab['color'] : '2px solid transparent' }};">
      {{ $tab['label'] }}
      @if($counts[$key] > 0)
        <span style="background:{{ $filter === $key ? $tab['color'] : 'var(--border)' }}; color:{{ $filter === $key ? '#fff' : 'var(--muted)' }}; padding:1px 7px; border-radius:10px; font-size:0.65rem; font-weight:700;">
          {{ $counts[$key] }}
        </span>
      @endif
    </a>
  @endforeach
</div>

@if($submissions->isEmpty())
  <div style="padding:48px; text-align:center; background:var(--card); border:1px solid var(--border); border-radius:8px; color:var(--muted);">
    <div style="font-size:2.5rem; margin-bottom:12px;">{{ $filter === 'pending' ? '✅' : '📭' }}</div>
    <p style="font-family:'Unbounded',sans-serif; font-size:0.85rem; font-weight:700;">
      {{ $filter === 'pending' ? 'Новых заявок нет' : 'Заявок нет' }}
    </p>
  </div>
@else
  <div style="overflow-x:auto; -webkit-overflow-scrolling:touch;">
  <table class="admin-table" style="min-width:500px;">
    <thead>
      <tr>
        <th>Заявка</th>
        <th>Автор</th>
        <th>Категория</th>
        <th>Статус</th>
        <th>Дата</th>
      </tr>
    </thead>
    <tbody>
      @foreach($submissions as $item)
        <tr>
          <td>
            <div style="font-weight:500; margin-bottom:4px;">{{ Str::limit($item->title, 60) }}</div>
            @if($item->cover_image)
              <span style="font-size:0.7rem; color:var(--muted);">📷 С фото</span>
            @endif
            <div style="display:flex; gap:6px; flex-wrap:wrap; margin-top:8px;">
              <a href="/admin/news/submissions/{{ $item->id }}" class="btn btn-outline btn-sm">👁 Рассмотреть</a>
            </div>
          </td>
          <td style="font-size:0.82rem;">
            <div>{{ $item->user?->name }}</div>
            @if($item->user?->email)
              <div style="color:var(--muted); font-size:0.75rem;">{{ $item->user->email }}</div>
            @endif
          </td>
          <td style="color:var(--muted); font-size:0.82rem;">
            {{ $item->category?->icon }} {{ $item->category?->name ?? '—' }}
          </td>
          <td>
            @php
              $map = ['pending'=>['На рассмотрении','badge-pending'],'approved'=>['Одобрено','badge-approved'],'rejected'=>['Отклонено','badge-rejected']];
              [$label, $cls] = $map[$item->status] ?? [$item->status, 'badge-archived'];
            @endphp
            <span class="badge {{ $cls }}">{{ $label }}</span>
            @if($item->status === 'approved' && $item->publishedPost)
              <div style="margin-top:4px;">
                <a href="/news/{{ $item->publishedPost->category?->slug }}/{{ $item->publishedPost->slug }}"
                   target="_blank" style="font-size:0.7rem; color:var(--accent); text-decoration:none;">→ Статья</a>
              </div>
            @endif
          </td>
          <td style="font-size:0.78rem; color:var(--muted); white-space:nowrap;">
            {{ $item->created_at->format('d.m.Y') }}
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
  </div>
  <div style="margin-top:16px;">{{ $submissions->links() }}</div>
@endif

@endsection
