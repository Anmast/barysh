{{-- ============================================================
     partials/comments.blade.php
     Использование: @include('partials.comments', ['model' => $post, 'type' => 'post'])
     ============================================================ --}}
@php
  $comments      = $model->approvedComments()->get();
  $totalComments = $comments->count() + $comments->sum(fn($c) => $c->replies->count());
@endphp

<div id="comments" style="margin-top:40px; padding-top:36px; border-top:2px solid var(--border);">

  <h2 style="font-family:'Unbounded',sans-serif; font-size:0.95rem; font-weight:700; margin-bottom:24px; display:flex; align-items:center; gap:10px;">
    💬 Комментарии
    @if($totalComments > 0)
      <span style="font-family:'Raleway',sans-serif; font-size:0.78rem; font-weight:400; color:var(--muted); background:var(--border); padding:2px 10px; border-radius:20px;">{{ $totalComments }}</span>
    @endif
  </h2>

  {{-- Уведомления --}}
  @if(session('comment_success'))
    <div style="background:#d4edda; color:#155724; padding:10px 16px; border-radius:6px; margin-bottom:16px; font-size:0.82rem; border-left:3px solid #28a745;">
      ✓ {{ session('comment_success') }}
    </div>
  @endif
  @if(session('comment_error'))
    <div style="background:#f8d7da; color:#721c24; padding:10px 16px; border-radius:6px; margin-bottom:16px; font-size:0.82rem; border-left:3px solid #dc3545;">
      {{ session('comment_error') }}
    </div>
  @endif

  {{-- ФОРМА --}}
  @auth
    <div style="margin-bottom:28px;">
      {{-- Уведомление об ответе --}}
      <div id="reply-notice" style="display:none; background:#fff8e1; color:#856404; padding:8px 14px; border-radius:6px; font-size:0.8rem; margin-bottom:10px; align-items:center; justify-content:space-between;">
        <span id="reply-notice-text" style="font-weight:500;"></span>
        <button type="button" onclick="cancelReply()"
          style="background:none; border:none; cursor:pointer; color:#856404; font-size:1.1rem; padding:0; line-height:1; margin-left:12px;">×</button>
      </div>

      <form action="/comments" method="POST" style="display:flex; gap:10px; align-items:flex-start;">
        @csrf
        <input type="hidden" name="commentable_type" value="{{ $type }}">
        <input type="hidden" name="commentable_id" value="{{ $model->id }}">
        <input type="hidden" name="parent_id" id="parent-id" value="">

        {{-- Аватар --}}
        <div style="flex-shrink:0; padding-top:2px;">
          @if(auth()->user()->avatar && str_starts_with(auth()->user()->avatar, 'http'))
            <img src="{{ auth()->user()->avatar }}" style="width:34px; height:34px; border-radius:50%; object-fit:cover;">
          @elseif(auth()->user()->avatar)
            <img src="/storage/{{ auth()->user()->avatar }}" style="width:34px; height:34px; border-radius:50%; object-fit:cover;">
          @else
            <div style="width:34px; height:34px; border-radius:50%; background:var(--accent); display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:0.82rem;">
              {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
          @endif
        </div>

        <div style="flex:1;">
          <textarea name="body" id="comment-body" rows="3" required
            style="width:100%; padding:10px 14px; border:1.5px solid var(--border); border-radius:8px; background:var(--paper); font-family:'Raleway',sans-serif; font-size:0.88rem; color:var(--ink); resize:none; box-sizing:border-box; transition:border-color 0.2s; line-height:1.6;"
            onfocus="this.rows=4; this.style.borderColor='var(--accent)'"
            onblur="if(!this.value) this.rows=3; this.style.borderColor='var(--border)'"
            placeholder="Написать комментарий...">{{ old('body') }}</textarea>

          <div style="display:flex; align-items:center; gap:10px; margin-top:8px; flex-wrap:wrap;">
            {{-- Капча --}}
            <div style="display:flex; align-items:center; gap:8px; padding:7px 12px; background:var(--paper); border:1px solid var(--border); border-radius:6px; font-size:0.82rem;">
              <span id="captcha-question" style="color:var(--ink); font-weight:500; white-space:nowrap;">...</span>
              <input type="number" name="captcha_answer" id="captcha-answer" required
                style="width:60px; padding:4px 8px; border:1px solid var(--border); border-radius:4px; font-size:0.88rem; text-align:center; background:#fff;">
              <button type="button" onclick="refreshCaptcha()" title="Другой вопрос"
                style="background:none; border:none; cursor:pointer; color:var(--muted); font-size:0.9rem; padding:0; line-height:1; transition:color 0.15s;"
                onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--muted)'">↻</button>
            </div>
            <button type="submit"
              style="padding:8px 20px; background:var(--accent); color:#fff; border:none; border-radius:6px; font-family:'Raleway',sans-serif; font-size:0.82rem; font-weight:500; cursor:pointer; transition:background 0.2s;"
              onmouseover="this.style.background='#b8511e'" onmouseout="this.style.background='var(--accent)'">
              Отправить
            </button>
          </div>
        </div>
      </form>
    </div>
  @else
    <div style="padding:16px 20px; background:var(--card); border:1px solid var(--border); border-radius:8px; margin-bottom:24px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
      <span style="font-size:0.85rem; color:var(--muted);">Войдите чтобы оставить комментарий</span>
      <div style="display:flex; gap:8px;">
        <a href="/login?redirect={{ urlencode(request()->fullUrl()) }}"
          style="padding:8px 18px; background:var(--ink); color:#fff; border-radius:6px; text-decoration:none; font-size:0.82rem; font-weight:500; transition:background 0.2s;"
          onmouseover="this.style.background='var(--accent)'" onmouseout="this.style.background='var(--ink)'">Войти</a>
        <a href="/register?redirect={{ urlencode(request()->fullUrl()) }}"
          style="padding:8px 18px; border:1.5px solid var(--border); color:var(--ink); border-radius:6px; text-decoration:none; font-size:0.82rem; font-weight:500; transition:all 0.2s;"
          onmouseover="this.style.borderColor='var(--accent)'; this.style.color='var(--accent)'"
          onmouseout="this.style.borderColor='var(--border)'; this.style.color='var(--ink)'">Регистрация</a>
      </div>
    </div>
  @endauth

  {{-- СПИСОК --}}
  @if($comments->isEmpty())
    <div style="text-align:center; padding:28px; color:var(--muted); font-size:0.85rem;">
      Пока нет комментариев. Будьте первым!
    </div>
  @else
    <div id="comments-list" style="display:flex; flex-direction:column; gap:16px;">
      @foreach($comments as $comment)
        @include('partials.comment_item', ['comment' => $comment, 'type' => $type, 'depth' => 0])
      @endforeach
    </div>
  @endif

</div>

<script>
const captchaType = '{{ $type }}';
const captchaId   = {{ $model->id }};

function refreshCaptcha() {
  fetch('/comments/captcha?type=' + captchaType + '&id=' + captchaId)
    .then(r => r.json())
    .then(d => {
      document.getElementById('captcha-question').textContent = d.question;
      const a = document.getElementById('captcha-answer');
      if (a) a.value = '';
    });
}
document.addEventListener('DOMContentLoaded', refreshCaptcha);

function replyTo(commentId, authorName) {
  document.getElementById('parent-id').value = commentId;
  const notice = document.getElementById('reply-notice');
  document.getElementById('reply-notice-text').textContent = '↩ Ответ для: ' + authorName;
  notice.style.display = 'flex';
  const ta = document.getElementById('comment-body');
  if (ta) { ta.focus(); ta.rows = 4; }
  document.getElementById('comment-body')?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  refreshCaptcha();
}

function cancelReply() {
  document.getElementById('parent-id').value = '';
  const n = document.getElementById('reply-notice');
  if (n) n.style.display = 'none';
}

function reactToComment(commentId, type) {
  const token = document.querySelector('meta[name="csrf-token"]')?.content
    || document.querySelector('input[name="_token"]')?.value;

  fetch('/comments/' + commentId + '/react', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
    body: JSON.stringify({ type })
  })
  .then(r => r.json())
  .then(d => {
    if (d.error) { alert('Войдите чтобы оценивать комментарии'); return; }
    const el = document.getElementById('reactions-' + commentId);
    if (!el) return;
    el.querySelector('.like-count').textContent  = d.likes;
    el.querySelector('.dislike-count').textContent = d.dislikes;
    el.querySelector('.like-btn').style.color    = d.user_reaction === 'like'    ? '#2e7d32' : 'var(--muted)';
    el.querySelector('.dislike-btn').style.color = d.user_reaction === 'dislike' ? '#dc3545' : 'var(--muted)';
  });
}

@if(session('scroll_to_comments'))
  document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('comments')?.scrollIntoView({ behavior: 'smooth' });
  });
@endif
</script>
