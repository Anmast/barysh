@extends('layouts.admin')
@section('title', 'Дашборд')
@section('admin_content')

{{-- STATS --}}
<div class="stat-cards">
  @if(isset($stats['posts_total']))  
  <div class="stat-card">
    <div class="stat-card-label">Новостей</div>
    <div class="stat-card-num">{{ $stats['posts_total'] }}</div>
    <div class="stat-card-sub">{{ $stats['posts_draft'] }} черновиков</div>
  </div>
  @endif
  @if(isset($stats['submissions_pending']))
  <div class="stat-card {{ $stats['submissions_pending'] > 0 ? 'accent' : '' }}">
    <div class="stat-card-label">Заявок читателей</div>
    <div class="stat-card-num">{{ $stats['submissions_pending'] }}</div>
    <div class="stat-card-sub"><a href="/admin/news/submissions" style="color:inherit; opacity:0.8;">на рассмотрении</a></div>
  </div>
  @endif
  
  @if(isset($stats['ads_pending']))
  <div class="stat-card {{ $stats['ads_pending'] > 0 ? 'accent' : '' }}">
    <div class="stat-card-label">На модерации</div>
    <div class="stat-card-num">{{ $stats['ads_pending'] }}</div>
    <div class="stat-card-sub">объявлений ждут</div>
  </div>
  @endif
  
  @if(isset($stats['ads_total']))
  <div class="stat-card">
    <div class="stat-card-label">Объявлений</div>
    <div class="stat-card-num">{{ $stats['ads_total'] }}</div>
    <div class="stat-card-sub">активных</div>
  </div>
  @endif
  
  @if(isset($stats['places_total']))
  <div class="stat-card">
    <div class="stat-card-label">Мест</div>
    <div class="stat-card-num">{{ $stats['places_total'] }}</div>
    <div class="stat-card-sub">{{ $stats['events_upcoming'] }} событий впереди</div>
  </div>
  @endif
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">

  {{-- ЗАЯВКИ НА НОВОСТИ --}}
  @if((auth()->user()->isAdmin() || auth()->user()->canAccess('news', 'can_view')) && isset($pending_submissions) && $pending_submissions->isNotEmpty())
  <div>
    <div class="admin-section-header">
      <div class="admin-section-title">💡 Заявки от читателей</div>
      <a href="/admin/news/submissions" class="btn btn-outline btn-sm">Все →</a>
    </div>
    @foreach($pending_submissions as $sub)
      <div class="pending-item">
        <div class="pending-icon">💡</div>
        <div>
          <div class="pending-title">{{ Str::limit($sub->title, 50) }}</div>
          <div class="pending-meta">
            {{ $sub->user?->name }} · {{ $sub->created_at->diffForHumans() }}
          </div>
        </div>
        <div class="pending-actions">
          <a href="/admin/news/submissions/{{ $sub->id }}" class="btn btn-outline btn-sm">👁</a>
        </div>
      </div>
    @endforeach
  </div>
  @endif

  {{-- PENDING ADS --}}
  @if(auth()->user()->isAdmin() || auth()->user()->canAccess('ads', 'can_view'))
  <div>
    
    <div class="admin-section-header">
      <div class="admin-section-title">⏳ Объявления на модерации</div>
      <a href="/admin/ads" class="btn btn-outline btn-sm">Все →</a>
    </div>

    @forelse($pending_ads as $ad)
      <div class="pending-item">
        <div class="pending-icon">
          {{ $ad->category?->icon ?? '📦' }}
        </div>
        <div>
          <div class="pending-title">{{ Str::limit($ad->title, 50) }}</div>
          <div class="pending-meta">
            {{ $ad->category?->name ?? 'Без категории' }} ·
            {{ $ad->created_at->diffForHumans() }} ·
            {{ $ad->contact_name }}
          </div>
        </div>
        <div class="pending-actions">
          <form action="/admin/ads/{{ $ad->id }}/approve" method="POST">
            @csrf @method('PUT')
            <button type="submit" class="btn btn-success btn-sm">✓</button>
          </form>
          <a href="/admin/ads/{{ $ad->id }}" class="btn btn-outline btn-sm">→</a>
        </div>
      </div>
    @empty
      <div style="padding: 32px; text-align:center; color:var(--muted); background:var(--card); border:1px solid var(--border); border-radius:8px;">
        <div style="font-size:2rem; margin-bottom:8px;">✅</div>
        <p style="font-size:0.85rem;">Очередь пуста — всё проверено</p>
      </div>
    @endforelse
  </div>
  @endif

    
  {{-- DRAFT POSTS --}}
  @if(auth()->user()->isAdmin() || auth()->user()->canAccess('news', 'can_view'))
  <div>
    <div class="admin-section-header">
      <div class="admin-section-title">✏️ Черновики новостей</div>
      <a href="/admin/news/create" class="btn btn-accent btn-sm">+ Создать</a>
    </div>

    @forelse($draft_posts as $post)
      <div class="pending-item">
        <div class="pending-icon">📝</div>
        <div>
          <div class="pending-title">{{ Str::limit($post->title, 50) }}</div>
          <div class="pending-meta">
            {{ $post->category?->name ?? 'Без категории' }} ·
            {{ $post->author?->name }} ·
            {{ $post->updated_at->diffForHumans() }}
          </div>
        </div>
        <div class="pending-actions">
          <a href="/admin/news/{{ $post->id }}/edit" class="btn btn-outline btn-sm">Редактировать</a>
        </div>
      </div>
    @empty
      <div style="padding: 32px; text-align:center; color:var(--muted); background:var(--card); border:1px solid var(--border); border-radius:8px;">
        <div style="font-size:2rem; margin-bottom:8px;">📰</div>
        <p style="font-size:0.85rem;">Нет черновиков</p>
        <a href="/admin/news/create" class="btn btn-accent btn-sm" style="margin-top:12px;">Написать новость</a>
      </div>
    @endforelse
  </div>
    @endif
</div>

@endsection
