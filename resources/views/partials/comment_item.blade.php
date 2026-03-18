@php $depth = $depth ?? 0; @endphp

<div id="comment-{{ $comment->id }}"
  style="{{ $depth > 0 ? 'margin-left:'.min($depth*32,64).'px;' : '' }}">

  <div style="display:flex; gap:10px; align-items:flex-start;">

    {{-- Аватар --}}
    <div style="flex-shrink:0;">
      @if($comment->authorAvatar && str_starts_with($comment->authorAvatar, 'http'))
        <img src="{{ $comment->authorAvatar }}"
          style="width:{{ $depth>0?28:34 }}px; height:{{ $depth>0?28:34 }}px; border-radius:50%; object-fit:cover;">
      @elseif($comment->authorAvatar)
        <img src="/storage/{{ $comment->authorAvatar }}"
          style="width:{{ $depth>0?28:34 }}px; height:{{ $depth>0?28:34 }}px; border-radius:50%; object-fit:cover;">
      @else
        <div style="width:{{ $depth>0?28:34 }}px; height:{{ $depth>0?28:34 }}px; border-radius:50%;
          background:{{ $depth>0 ? '#8a8070' : 'var(--ink)' }};
          display:flex; align-items:center; justify-content:center;
          color:#fff; font-weight:700; font-size:{{ $depth>0 ? '0.68' : '0.8' }}rem; flex-shrink:0;">
          {{ strtoupper(substr($comment->authorName, 0, 1)) }}
        </div>
      @endif
    </div>

    {{-- Контент --}}
    <div style="flex:1; min-width:0;">
      {{-- Шапка --}}
      <div style="display:flex; align-items:center; gap:8px; margin-bottom:5px; flex-wrap:wrap;">
        <span style="font-weight:600; font-size:0.85rem; color:var(--ink);">{{ $comment->authorName }}</span>
        <span style="font-size:0.72rem; color:var(--muted);">{{ $comment->created_at->diffForHumans() }}</span>
        @if($depth > 0)
          <span style="font-size:0.65rem; background:var(--border); color:var(--muted); padding:1px 7px; border-radius:10px;">ответ</span>
        @endif
      </div>

      {{-- Текст --}}
      <div style="font-size:0.88rem; line-height:1.65; color:var(--ink); word-break:break-word; margin-bottom:8px;">
        {{ $comment->body }}
      </div>

      {{-- Действия --}}
      <div style="display:flex; align-items:center; gap:14px; flex-wrap:wrap;">

        {{-- Реакции --}}
        <div id="reactions-{{ $comment->id }}" style="display:flex; align-items:center; gap:10px;">
          <button type="button"
            onclick="reactToComment({{ $comment->id }}, 'like')"
            class="like-btn"
            style="display:flex; align-items:center; gap:4px; background:none; border:none; cursor:{{ auth()->check() ? 'pointer' : 'default' }}; font-family:'Raleway',sans-serif; font-size:0.82rem; padding:0; transition:color 0.15s;
            color:{{ $comment->userReaction === 'like' ? '#2e7d32' : 'var(--muted)' }};"
            {{ !auth()->check() ? 'disabled' : '' }}>
            👍 <span class="like-count">{{ $comment->likesCount }}</span>
          </button>
          <button type="button"
            onclick="reactToComment({{ $comment->id }}, 'dislike')"
            class="dislike-btn"
            style="display:flex; align-items:center; gap:4px; background:none; border:none; cursor:{{ auth()->check() ? 'pointer' : 'default' }}; font-family:'Raleway',sans-serif; font-size:0.82rem; padding:0; transition:color 0.15s;
            color:{{ $comment->userReaction === 'dislike' ? '#dc3545' : 'var(--muted)' }};"
            {{ !auth()->check() ? 'disabled' : '' }}>
            👎 <span class="dislike-count">{{ $comment->dislikesCount }}</span>
          </button>
        </div>

        {{-- Ответить --}}
        @auth
          @if($depth < 2)
            <button type="button" onclick="replyTo({{ $comment->id }}, '{{ addslashes($comment->authorName) }}')"
              style="background:none; border:none; cursor:pointer; font-size:0.78rem; color:var(--muted); font-family:'Raleway',sans-serif; padding:0; transition:color 0.15s;"
              onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--muted)'">
              ↩ Ответить
            </button>
          @endif

          {{-- Удалить (автор или админ) --}}
          @if(auth()->user()->isAdmin() || auth()->id() === $comment->user_id)
            <form action="/comments/{{ $comment->id }}" method="POST" style="display:inline;"
              onsubmit="return confirm('Удалить?')">
              @csrf @method('DELETE')
              <button type="submit"
                style="background:none; border:none; cursor:pointer; font-size:0.78rem; color:var(--muted); font-family:'Raleway',sans-serif; padding:0; transition:color 0.15s;"
                onmouseover="this.style.color='#dc3545'" onmouseout="this.style.color='var(--muted)'">
                × Удалить
              </button>
            </form>
          @endif
        @endauth
      </div>

      {{-- Ответы --}}
      @if($comment->replies->isNotEmpty())
        <div style="margin-top:14px; padding-left:12px; border-left:2px solid var(--border); display:flex; flex-direction:column; gap:14px;">
          @foreach($comment->replies as $reply)
            @include('partials.comment_item', ['comment' => $reply, 'type' => $type, 'depth' => $depth + 1])
          @endforeach
        </div>
      @endif

    </div>
  </div>
</div>
