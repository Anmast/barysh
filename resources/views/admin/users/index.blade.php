@extends('layouts.admin')
@section('title', 'Пользователи')
@section('admin_content')

{{-- STATS --}}
<div style="display:grid; grid-template-columns:repeat(6,1fr); gap:10px; margin-bottom:24px;">
  @foreach([
    ['num' => $stats['total'],      'label' => 'Всего',        'color' => 'var(--ink)'],
    ['num' => $stats['admins'],     'label' => 'Админов',      'color' => '#9c27b0'],
    ['num' => $stats['editors'],    'label' => 'Редакторов',   'color' => 'var(--accent)'],
    ['num' => $stats['moderators'], 'label' => 'Модераторов',  'color' => '#2196f3'],
    ['num' => $stats['site_users'], 'label' => 'С сайта',      'color' => '#4caf50'],
    ['num' => $stats['active'],     'label' => 'Активных',     'color' => '#009688'],
  ] as $s)
    <div style="background:var(--card); border:1px solid var(--border); border-radius:8px; padding:14px; text-align:center;">
      <div style="font-family:'Unbounded',sans-serif; font-size:1.5rem; font-weight:700; color:{{ $s['color'] }};">{{ $s['num'] }}</div>
      <div style="font-size:0.68rem; color:var(--muted); margin-top:4px; text-transform:uppercase; letter-spacing:0.08em;">{{ $s['label'] }}</div>
    </div>
  @endforeach
</div>

{{-- ТАБЫ --}}
<div style="display:flex; gap:0; border:1px solid var(--border); border-radius:8px; overflow:hidden; margin-bottom:20px; background:var(--card);">
  <a href="?tab=staff"
     style="flex:1; padding:13px 20px; text-align:center; font-size:0.8rem; font-weight:600; text-decoration:none; border-right:1px solid var(--border); transition:background 0.15s;
     {{ $tab === 'staff' ? 'background:var(--ink); color:#fff;' : 'color:var(--muted);' }}">
    👥 Сотрудники
    <span style="margin-left:6px; font-size:0.7rem; opacity:0.7;">{{ $stats['admins'] + $stats['editors'] + $stats['moderators'] }}</span>
  </a>
  <a href="?tab=users"
     style="flex:1; padding:13px 20px; text-align:center; font-size:0.8rem; font-weight:600; text-decoration:none; transition:background 0.15s;
     {{ $tab === 'users' ? 'background:var(--ink); color:#fff;' : 'color:var(--muted);' }}">
    🌐 Пользователи сайта
    <span style="margin-left:6px; font-size:0.7rem; opacity:0.7;">{{ $stats['site_users'] }}</span>
  </a>
</div>

@if($tab === 'staff')
  {{-- ── СОТРУДНИКИ ── --}}
  <div class="admin-section-header">
    <div class="admin-section-title">Сотрудники ({{ $stats['admins'] + $stats['editors'] + $stats['moderators'] }})</div>
    <a href="/admin/users/create" class="btn btn-accent">+ Добавить</a>
  </div>

  <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:10px; margin-bottom:20px;">
    @foreach([
      ['role' => 'admin',     'icon' => '👑', 'label' => 'Администратор', 'bg' => '#f3e5f5', 'border' => '#ce93d8', 'color' => '#7b1fa2', 'desc' => 'Полный доступ ко всему.'],
      ['role' => 'editor',    'icon' => '✏️', 'label' => 'Редактор',      'bg' => '#fff3e0', 'border' => '#ffcc80', 'color' => '#e65100', 'desc' => 'Создаёт и редактирует контент.'],
      ['role' => 'moderator', 'icon' => '🛡️', 'label' => 'Модератор',    'bg' => '#e3f2fd', 'border' => '#90caf9', 'color' => '#1565c0', 'desc' => 'Проверяет объявления.'],
    ] as $r)
      <div style="background:{{ $r['bg'] }}; border:1px solid {{ $r['border'] }}; border-radius:6px; padding:12px 14px;">
        <div style="font-weight:600; font-size:0.8rem; color:{{ $r['color'] }}; margin-bottom:4px;">{{ $r['icon'] }} {{ $r['label'] }}</div>
        <div style="font-size:0.73rem; color:{{ $r['color'] }}; opacity:0.8; line-height:1.4;">{{ $r['desc'] }}</div>
      </div>
    @endforeach
  </div>

  <div style="overflow-x:auto; -webkit-overflow-scrolling:touch;">
  <table class="admin-table" style="min-width:500px;">
    <thead>
      <tr>
        <th>Пользователь</th>
        <th>Роль</th>
        <th>Права разделов</th>
        <th>Статус</th>
        <th>Создан</th>
      </tr>
    </thead>
    <tbody>
      @forelse($users as $user)
        @php
          $roleColors = ['admin' => '#9c27b0', 'editor' => 'var(--accent)', 'moderator' => '#2196f3'];
          $roleLabels = ['admin' => '👑 Админ', 'editor' => '✏️ Редактор', 'moderator' => '🛡️ Модератор'];
          $sections   = ['news'=>'Новости','ads'=>'Объявления','places'=>'Места','services'=>'Услуги','events'=>'События'];
        @endphp
        <tr>
          <td>
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:4px;">
              <div style="width:34px; height:34px; border-radius:50%; background:{{ $roleColors[$user->role] ?? 'var(--muted)' }}; display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:0.82rem; flex-shrink:0;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
              </div>
              <div>
                <div style="font-weight:500; font-size:0.88rem;">
                  {{ $user->name }}
                  @if($user->id === auth()->id())
                    <span style="font-size:0.62rem; background:var(--border); padding:1px 6px; border-radius:10px; color:var(--muted); margin-left:4px;">вы</span>
                  @endif
                </div>
                <div style="font-size:0.73rem; color:var(--muted);">{{ $user->email }}</div>
              </div>
            </div>
            <div style="display:flex; gap:6px; flex-wrap:wrap; margin-top:6px;">
              <a href="/admin/users/{{ $user->id }}/edit" class="btn btn-outline btn-sm">✏️ Редактировать</a>
              @if($user->id !== auth()->id())
                <form action="/admin/users/{{ $user->id }}" method="POST" onsubmit="return confirm('Удалить пользователя {{ $user->name }}?')" style="display:inline;">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">✕</button>
                </form>
              @endif
            </div>
          </td>
          <td>
            <span style="display:inline-flex; align-items:center; padding:3px 10px; border-radius:20px; font-size:0.72rem; font-weight:600; background:{{ $roleColors[$user->role] ?? 'var(--muted)' }}20; color:{{ $roleColors[$user->role] ?? 'var(--muted)' }};">
              {{ $roleLabels[$user->role] ?? $user->role }}
            </span>
          </td>
          <td style="font-size:0.75rem;">
            @if($user->isAdmin())
              <span style="color:#4caf50;">✓ Полный доступ</span>
            @else
              @foreach($sections as $key => $label)
                @php $perm = $user->sectionPermissions->firstWhere('section', $key); @endphp
                @if($perm && ($perm->can_create || $perm->can_edit))
                  <span style="color:#4caf50; display:block;">✓ {{ $label }}</span>
                @elseif($perm && $perm->can_view)
                  <span style="color:var(--muted); display:block;">👁 {{ $label }}</span>
                @endif
              @endforeach
            @endif
          </td>
          <td>
            <form action="/admin/users/{{ $user->id }}/toggle" method="POST" style="display:inline;">
              @csrf @method('PUT')
              <button type="submit"
                style="border:none; cursor:pointer; padding:4px 10px; border-radius:20px; font-size:0.72rem; font-weight:600;
                background:{{ $user->is_active ? '#d4edda' : '#f8d7da' }};
                color:{{ $user->is_active ? '#155724' : '#721c24' }};"
                {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                {{ $user->is_active ? '● Активен' : '○ Неактивен' }}
              </button>
            </form>
          </td>
          <td style="font-size:0.78rem; color:var(--muted); white-space:nowrap;">{{ $user->created_at->format('d.m.Y') }}</td>
        </tr>
      @empty
        <tr><td colspan="5" style="text-align:center; padding:48px; color:var(--muted);">Сотрудников нет</td></tr>
      @endforelse
    </tbody>
  </table>
  </div>

@else
  {{-- ── ПОЛЬЗОВАТЕЛИ САЙТА ── --}}
  <div class="admin-section-header">
    <div class="admin-section-title">Зарегистрированные пользователи ({{ $stats['site_users'] }})</div>
  </div>

  @if($users->isEmpty())
    <div style="padding:64px; text-align:center; background:var(--card); border:1px solid var(--border); border-radius:8px; color:var(--muted);">
      <div style="font-size:2.5rem; margin-bottom:12px;">👤</div>
      <p style="font-family:'Unbounded',sans-serif; font-size:0.85rem; font-weight:700; margin-bottom:8px;">Пользователей пока нет</p>
      <p style="font-size:0.82rem;">Они появятся здесь после регистрации на сайте</p>
    </div>
  @else
    <div style="overflow-x:auto; -webkit-overflow-scrolling:touch;">
    <table class="admin-table" style="min-width:500px;">
      <thead>
        <tr>
          <th>Пользователь</th>
          <th>Регистрация</th>
          <th>Статус</th>
          <th>Роль</th>
          <th>Действия</th>
        </tr>
      </thead>
      <tbody>
        @foreach($users as $user)
          <tr>
            <td>
              <div style="display:flex; align-items:center; gap:10px;">
                @if($user->avatar)
                  <img src="{{ $user->avatar }}" style="width:34px; height:34px; border-radius:50%; object-fit:cover; flex-shrink:0;">
                @else
                  <div style="width:34px; height:34px; border-radius:50%; background:#4caf50; display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:0.82rem; flex-shrink:0;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                  </div>
                @endif
                <div>
                  <div style="font-weight:500; font-size:0.88rem;">{{ $user->name }}</div>
                  <div style="font-size:0.73rem; color:var(--muted);">{{ $user->email ?? '—' }}</div>
                </div>
              </div>
            </td>
            <td style="font-size:0.78rem; color:var(--muted);">
              {{ $user->created_at->format('d.m.Y') }}
              @if($user->provider)
                <div style="margin-top:3px;">
                  <span style="font-size:0.68rem; background:var(--border); padding:2px 7px; border-radius:10px;">
                    {{ match($user->provider) { 'google' => '🔵 Google', 'yandex' => '🔴 Яндекс', 'mailru' => '🔷 Mail.ru', 'telegram' => '✈️ Telegram', default => $user->provider } }}
                  </span>
                </div>
              @endif
            </td>
            <td>
              <form action="/admin/users/{{ $user->id }}/toggle" method="POST" style="display:inline;">
                @csrf @method('PUT')
                <button type="submit"
                  style="border:none; cursor:pointer; padding:4px 10px; border-radius:20px; font-size:0.72rem; font-weight:600;
                  background:{{ $user->is_active ? '#d4edda' : '#f8d7da' }};
                  color:{{ $user->is_active ? '#155724' : '#721c24' }};">
                  {{ $user->is_active ? '● Активен' : '○ Заблокирован' }}
                </button>
              </form>
            </td>
            <td>
              {{-- Повысить / изменить роль --}}
              <a href="/admin/users/{{ $user->id }}/edit" class="btn btn-outline btn-sm">✏️ Редактировать</a>
            </td>
            <td>
              <form action="/admin/users/{{ $user->id }}" method="POST" onsubmit="return confirm('Удалить пользователя?')" style="display:inline;">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">✕</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
    </div>
    <div style="margin-top:16px;">{{ $users->links() }}</div>
  @endif
@endif

@endsection
