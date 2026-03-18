@extends('layouts.admin')
@section('title', 'Комментарии')
@section('admin_content')

{{-- Фильтр по разделу --}}
<div style="display:flex; gap:8px; margin-bottom:16px; flex-wrap:wrap;">
  @php
    $sections = [
      'all'   => ['label' => '📋 Все разделы', 'count' => $sectionCounts['all']],
      'post'  => ['label' => '📰 Новости',      'count' => $sectionCounts['post']],
      'place' => ['label' => '🗺️ Места',        'count' => $sectionCounts['place']],
      'event' => ['label' => '🎭 События',       'count' => $sectionCounts['event']],
    ];
  @endphp
  @foreach($sections as $key => $sec)
    <a href="?filter={{ $filter }}&section={{ $key }}"
      style="display:inline-flex; align-items:center; gap:6px; padding:8px 14px; border-radius:20px; font-size:0.75rem; font-weight:500; text-decoration:none; transition:all 0.15s;
      background:{{ $section === $key ? 'var(--ink)' : 'var(--card)' }};
      color:{{ $section === $key ? '#fff' : 'var(--muted)' }};
      border:1px solid {{ $section === $key ? 'var(--ink)' : 'var(--border)' }};">
      {{ $sec['label'] }}
      <span style="font-size:0.68rem; opacity:0.7;">{{ $sec['count'] }}</span>
    </a>
  @endforeach
</div>

{{-- Табы статусов --}}
<div style="display:flex; gap:0; background:var(--card); border:1px solid var(--border); border-radius:8px; overflow:hidden; margin-bottom:20px; overflow-x:auto;">
  @php
    $tabs = [
      'all'      => ['label' => 'Все',              'color' => 'var(--muted)'],
      'approved' => ['label' => '✓ Одобренные',     'color' => '#2e7d32'],
      'pending'  => ['label' => '⏳ На модерации',  'color' => '#e65100'],
      'rejected' => ['label' => '🚫 Скрытые',       'color' => '#721c24'],
    ];
  @endphp
  @foreach($tabs as $key => $tab)
    <a href="?filter={{ $key }}&section={{ $section }}"
      style="display:inline-flex; align-items:center; gap:6px; padding:12px 18px; font-size:0.75rem; font-weight:600; text-decoration:none; white-space:nowrap; border-right:1px solid var(--border); transition:background 0.15s;
      color:{{ $filter === $key ? $tab['color'] : 'var(--muted)' }};
      background:{{ $filter === $key ? 'var(--paper)' : 'transparent' }};
      border-bottom:2px solid {{ $filter === $key ? $tab['color'] : 'transparent' }};">
      {{ $tab['label'] }}
      @if($counts[$key] > 0)
        <span style="background:{{ $filter === $key ? $tab['color'] : 'var(--border)' }}; color:{{ $filter === $key ? '#fff' : 'var(--muted)' }}; padding:1px 7px; border-radius:10px; font-size:0.65rem; font-weight:700;">
          {{ $counts[$key] }}
        </span>
      @endif
    </a>
  @endforeach
</div>

@if($comments->isEmpty())
  <div style="padding:48px; text-align:center; background:var(--card); border:1px solid var(--border); border-radius:8px; color:var(--muted);">
    <div style="font-size:2.5rem; margin-bottom:12px;">💬</div>
    <p style="font-family:'Unbounded',sans-serif; font-size:0.85rem; font-weight:700;">Комментариев нет</p>
  </div>
@else
  <div style="display:flex; flex-direction:column; gap:10px;">
    @foreach($comments as $comment)
      @php
        $target      = $comment->commentable;
        $targetTitle = $target?->title ?? $target?->name ?? 'Удалённый материал';
        $sectionLabel = match(true) {
          $target instanceof \App\Models\Post  => '📰',
          $target instanceof \App\Models\Place => '🗺️',
          $target instanceof \App\Models\Event => '🎭',
          default => '📋'
        };
        $targetUrl = match(true) {
          $target instanceof \App\Models\Post  => '/news/' . ($target->category?->slug ?? '') . '/' . $target->slug . '#comment-' . $comment->id,
          $target instanceof \App\Models\Place => '/places/' . $target->slug . '#comment-' . $comment->id,
          $target instanceof \App\Models\Event => '/events/' . $target->slug . '#comment-' . $comment->id,
          default => '#'
        };
        $isReply = !is_null($comment->parent_id);
      @endphp

      <div style="background:var(--card); border:1px solid var(--border); border-radius:8px; overflow:hidden;">

        {{-- Если это ответ — показываем родительский комментарий --}}
        @if($isReply && $comment->parent)
          <div style="padding:10px 18px; background:#f9f7f3; border-bottom:1px solid var(--border); font-size:0.78rem; color:var(--muted);">
            <span style="margin-right:6px;">↩ Ответ на:</span>
            <span style="font-weight:500; color:var(--ink);">{{ $comment->parent->authorName }}</span>
            <span style="margin-left:8px; font-style:italic;">"{{ Str::limit($comment->parent->body, 60) }}"</span>
          </div>
        @endif

        <div style="padding:16px 18px;">
          <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:16px; flex-wrap:wrap;">

            <div style="flex:1; min-width:0;">
              {{-- Автор + дата + раздел --}}
              <div style="display:flex; align-items:center; gap:8px; margin-bottom:8px; flex-wrap:wrap;">
                <span style="font-size:1rem;">{{ $sectionLabel }}</span>
                <span style="font-weight:600; font-size:0.85rem;">{{ $comment->authorName }}</span>
                @if($comment->user?->email)
                  <span style="font-size:0.72rem; color:var(--muted);">{{ $comment->user->email }}</span>
                @endif
                <span style="font-size:0.72rem; color:var(--muted);">{{ $comment->created_at->format('d.m.Y H:i') }}</span>

                {{-- Бан-статус пользователя --}}
                @if($comment->user?->isBanned())
                  <span style="font-size:0.65rem; background:#f8d7da; color:#721c24; padding:1px 8px; border-radius:10px; font-weight:600;">🚫 Заблокирован</span>
                @endif
              </div>

              {{-- Текст --}}
              <div style="font-size:0.88rem; line-height:1.6; color:var(--ink); padding:10px 14px; background:var(--paper); border-radius:6px; margin-bottom:10px; border-left:3px solid {{ $comment->status === 'rejected' ? '#dc3545' : ($comment->status === 'pending' ? '#ff9800' : 'var(--accent)') }};">
                {{ $comment->body }}
              </div>

              {{-- Материал --}}
              <div style="font-size:0.75rem; color:var(--muted);">
                К: <a href="{{ $targetUrl }}" target="_blank"
                  style="color:var(--accent); text-decoration:none;">
                  {{ Str::limit($targetTitle, 55) }} ↗
                </a>
              </div>
            </div>

            {{-- Правая колонка: статус + действия + бан --}}
            <div style="display:flex; flex-direction:column; align-items:flex-end; gap:8px; flex-shrink:0; min-width:160px;">
              <span class="badge badge-{{ $comment->status }}">
                {{ match($comment->status) { 'approved'=>'Одобрен', 'pending'=>'На модерации', 'rejected'=>'Скрыт', default=>$comment->status } }}
              </span>

              {{-- Действия над комментарием --}}
              <div style="display:flex; gap:6px; flex-wrap:wrap; justify-content:flex-end;">
                @if($comment->status !== 'approved')
                  <form action="/admin/comments/{{ $comment->id }}/approve" method="POST" style="display:inline;">
                    @csrf @method('PUT')
                    <button type="submit" class="btn btn-success btn-sm" title="Одобрить">✓</button>
                  </form>
                @endif
                @if($comment->status !== 'rejected')
                  <form action="/admin/comments/{{ $comment->id }}/reject" method="POST" style="display:inline;">
                    @csrf @method('PUT')
                    <button type="submit" class="btn btn-outline btn-sm" title="Скрыть">🚫</button>
                  </form>
                @endif
                <form action="/admin/comments/{{ $comment->id }}" method="POST"
                  onsubmit="return confirm('Удалить навсегда?')" style="display:inline;">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm" title="Удалить">🗑️</button>
                </form>
              </div>

              {{-- Бан пользователя --}}
              @if($comment->user && !$comment->user->isAdmin())
                @if($comment->user->isBanned())
                  <form action="/admin/comments/users/{{ $comment->user->id }}/ban" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline btn-sm"
                      style="font-size:0.68rem; color:#2e7d32; border-color:#2e7d32;"
                      onclick="return confirm('Разблокировать {{ $comment->user->name }}?')">
                      ✓ Разблокировать
                    </button>
                  </form>
                @else
                  <button type="button" class="btn btn-outline btn-sm"
                    style="font-size:0.68rem; color:#dc3545; border-color:#dc3545;"
                    onclick="openBanModal({{ $comment->user->id }}, '{{ addslashes($comment->user->name) }}')">
                    🚫 Заблокировать
                  </button>
                @endif
              @endif

            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <div style="margin-top:16px;">{{ $comments->links() }}</div>
@endif

{{-- Модальное окно блокировки --}}
<div id="ban-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:1000; align-items:center; justify-content:center;">
  <div style="background:var(--card); border-radius:12px; padding:28px; max-width:440px; width:90%; box-shadow:0 20px 60px rgba(0,0,0,0.3);">
    <h3 style="font-family:'Unbounded',sans-serif; font-size:0.9rem; font-weight:700; margin-bottom:6px;">Заблокировать пользователя</h3>
    <p id="ban-modal-name" style="font-size:0.82rem; color:var(--muted); margin-bottom:20px;"></p>

    <form id="ban-form" method="POST">
      @csrf

      <div style="margin-bottom:16px;">
        <label style="display:block; font-size:0.72rem; font-weight:500; color:var(--muted); text-transform:uppercase; letter-spacing:0.08em; margin-bottom:8px;">Срок блокировки</label>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
          @foreach(['1'=>'1 день','3'=>'3 дня','7'=>'7 дней','30'=>'30 дней','permanent'=>'Навсегда'] as $val => $label)
            <label style="display:flex; align-items:center; gap:8px; padding:10px 12px; border:1.5px solid var(--border); border-radius:6px; cursor:pointer; font-size:0.82rem; transition:border-color 0.15s;"
              onmouseover="this.style.borderColor='var(--accent)'" onmouseout="if(!this.querySelector('input').checked) this.style.borderColor='var(--border)'">
              <input type="radio" name="duration" value="{{ $val }}"
                {{ $val === '7' ? 'checked' : '' }}
                style="accent-color:var(--accent);"
                onchange="document.querySelectorAll('.ban-duration-label').forEach(l=>l.style.borderColor='var(--border)'); this.closest('label').style.borderColor='var(--accent)'">
              {{ $label }}
            </label>
          @endforeach
        </div>
      </div>

      <div style="margin-bottom:20px;">
        <label style="display:block; font-size:0.72rem; font-weight:500; color:var(--muted); text-transform:uppercase; letter-spacing:0.08em; margin-bottom:8px;">Причина *</label>
        <textarea name="reason" required rows="3"
          style="width:100%; padding:10px 14px; border:1.5px solid var(--border); border-radius:6px; background:var(--paper); font-family:'Raleway',sans-serif; font-size:0.88rem; color:var(--ink); resize:none; box-sizing:border-box;"
          placeholder="Нарушение правил, спам, оскорбления..."></textarea>
      </div>

      <div style="display:flex; gap:10px;">
        <button type="submit" class="btn btn-danger" style="flex:1; justify-content:center;">🚫 Заблокировать</button>
        <button type="button" onclick="closeBanModal()" class="btn btn-outline" style="flex:1; justify-content:center;">Отмена</button>
      </div>
    </form>
  </div>
</div>

<script>
function openBanModal(userId, userName) {
  document.getElementById('ban-modal-name').textContent = userName;
  document.getElementById('ban-form').action = '/admin/comments/users/' + userId + '/ban';
  document.getElementById('ban-modal').style.display = 'flex';
}
function closeBanModal() {
  document.getElementById('ban-modal').style.display = 'none';
}
document.getElementById('ban-modal').addEventListener('click', function(e) {
  if (e.target === this) closeBanModal();
});
</script>

@endsection
