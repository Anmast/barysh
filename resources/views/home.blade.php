@extends('layouts.app')
@section('title', 'Барыш Online — городской портал')
@section('content')

{{-- HERO --}}
<section class="hero" style="padding:0;">
  <div class="hero-left">
    <div class="hero-tag">Ульяновская область · Основан в 1780</div>
    <h1 class="hero-title">Всё о <em>Барыше</em> —<br>в одном месте</h1>
    <p class="hero-sub">Новости, объявления, места, события и услуги города. Здесь живёт информация о нашем городе.</p>
    <div class="hero-actions">
      <a href="/news" class="btn-primary">Читать новости</a>
      <a href="#about" class="btn-outline">О городе</a>
    </div>
    <div class="hero-stats">
      <div>
        <span class="stat-num">17 000</span>
        <div class="stat-label">жителей</div>
      </div>
      <div>
        <span class="stat-num">240+</span>
        <div class="stat-label">лет истории</div>
      </div>
      <div>
        <span class="stat-num">∞</span>
        <div class="stat-label">хороших людей</div>
      </div>
    </div>
  </div>
  <div class="hero-right">
    <div class="hero-photo"></div>
    <div class="hero-overlay"></div>
    <div class="hero-caption">
      <div class="hero-caption-title">Барыш, Ульяновская область</div>
      <p>Река Барыш · Лес · Тихий город с большим характером</p>
    </div>
  </div>
</section>

{{-- TICKER --}}
<div class="ticker">
  <div class="ticker-inner">
    <span class="ticker-item"><span class="ticker-dot"></span>Новый сезон в городском парке</span>
    <span class="ticker-item"><span class="ticker-dot"></span>Расписание автобусов обновлено</span>
    <span class="ticker-item"><span class="ticker-dot"></span>День города — 15 июня</span>
    <span class="ticker-item"><span class="ticker-dot"></span>Открытие рынка на пл. Ленина</span>
    <span class="ticker-item"><span class="ticker-dot"></span>Концерт в ДК — 20 марта</span>
    <span class="ticker-item"><span class="ticker-dot"></span>Набор в кружки при Доме культуры</span>
    <span class="ticker-item"><span class="ticker-dot"></span>Новый сезон в городском парке</span>
    <span class="ticker-item"><span class="ticker-dot"></span>Расписание автобусов обновлено</span>
    <span class="ticker-item"><span class="ticker-dot"></span>День города — 15 июня</span>
    <span class="ticker-item"><span class="ticker-dot"></span>Открытие рынка на пл. Ленина</span>
    <span class="ticker-item"><span class="ticker-dot"></span>Концерт в ДК — 20 марта</span>
    <span class="ticker-item"><span class="ticker-dot"></span>Набор в кружки при Доме культуры</span>
  </div>
</div>

{{-- NEWS --}}
<section id="news">
  <div class="section-header">
    <div>
      <div class="section-label">Актуально</div>
      <h2 class="section-title">Новости города</h2>
    </div>
    <a href="/news" class="see-all">Все новости →</a>
  </div>

  <div class="news-grid">
    {{-- Featured post --}}
    @if($featured_post)
      <a class="news-card featured" href="/news/{{ $featured_post->category?->slug }}/{{ $featured_post->slug }}">
        <div class="news-card-img" style="{{ $featured_post->cover_image ? 'background-image:url(/storage/'.$featured_post->cover_image.')' : '' }}"></div>
        <div style="position:relative; padding:32px 32px 0;">
          <span class="news-cat">🔴 Главное</span>
        </div>
        <div class="news-card-body">
          <div class="news-title">{{ $featured_post->title }}</div>
          <div class="news-date">{{ $featured_post->published_at?->format('d F Y') }}</div>
        </div>
      </a>
    @else
      <div class="news-card featured">
        <div class="news-card-img"></div>
        <div class="news-card-body">
          <span class="news-cat">🔴 Главное</span>
          <div class="news-title">Добро пожаловать на новый портал Барыша</div>
          <div class="news-date">{{ now()->format('d F Y') }}</div>
        </div>
      </div>
    @endif

    {{-- Latest posts --}}
    @forelse($latest_posts as $post)
      <a class="news-card" href="/news/{{ $post->category?->slug }}/{{ $post->slug }}">
        <span class="news-cat">{{ $post->category?->name ?? 'Новости' }}</span>
        <div class="news-title">{{ $post->title }}</div>
        <div class="news-excerpt">{{ $post->excerpt }}</div>
        <div class="news-date">{{ $post->published_at?->format('d F Y') }}</div>
      </a>
    @empty
      <a class="news-card" href="/news">
        <span class="news-cat">Общество</span>
        <div class="news-title">Скоро здесь появятся новости города</div>
        <div class="news-excerpt">Следите за обновлениями портала.</div>
      </a>
      <a class="news-card" href="/news">
        <span class="news-cat">Культура</span>
        <div class="news-title">Добавьте первую новость через админ-панель</div>
        <div class="news-excerpt">Войдите в панель управления и создайте материал.</div>
      </a>
    @endforelse
  </div>
</section>

{{-- CATEGORIES --}}
<section class="categories">
  <div class="section-header">
    <div>
      <div class="section-label" style="color:#f5c88a;">Разделы</div>
      <h2 class="section-title" style="color:var(--paper);">Найди что нужно</h2>
    </div>
  </div>
  <div class="cat-grid">
    <a class="cat-card" href="/ads?type=service">
      <div class="cat-icon" style="background:rgba(212,98,42,0.15);">🔧</div>
      <div class="cat-name">Услуги</div>
      <div class="cat-count">IT, юридические, ремонт и др.</div>
    </a>
    <a class="cat-card" href="/news">
      <div class="cat-icon" style="background:rgba(42,109,212,0.15);">📰</div>
      <div class="cat-name">Новости</div>
      <div class="cat-count">Политика, общество, спорт</div>
    </a>
    <a class="cat-card" href="/ads">
      <div class="cat-icon" style="background:rgba(80,180,80,0.15);">📌</div>
      <div class="cat-name">Объявления</div>
      <div class="cat-count">Куплю, продам, сниму</div>
    </a>
    <a class="cat-card" href="/places">
      <div class="cat-icon" style="background:rgba(180,130,60,0.15);">🗺️</div>
      <div class="cat-name">Места</div>
      <div class="cat-count">Кафе, магазины, учреждения</div>
    </a>
    <a class="cat-card" href="#about">
      <div class="cat-icon" style="background:rgba(140,80,200,0.15);">🏛️</div>
      <div class="cat-name">О городе</div>
      <div class="cat-count">История, достопримечательности</div>
    </a>
  </div>
</section>

{{-- ADS --}}
<section id="notices">
  <div class="section-header">
    <div>
      <div class="section-label">Доска</div>
      <h2 class="section-title">Свежие объявления</h2>
    </div>
    <a href="/ads" class="see-all">Все объявления →</a>
  </div>

  <div class="notices-list">
    @forelse($latest_ads as $ad)
      <a class="notice-item" href="/ads/{{ $ad->id }}">
        <div class="notice-type">
          @switch($ad->category?->slug)
            @case('nedvizhimost') 🏠 @break
            @case('avto') 🚗 @break
            @case('rabota') 💼 @break
            @case('zhivotnye') 🐕 @break
            @default 📦
          @endswitch
        </div>
        <div>
          <div class="notice-title">{{ $ad->title }}</div>
          <div class="notice-meta">
            <span>{{ $ad->category?->name ?? 'Прочее' }}</span>
            <span>{{ $ad->created_at->diffForHumans() }}</span>
          </div>
        </div>
        <div class="notice-price">{{ $ad->display_price }}</div>
      </a>
    @empty
      <div class="notice-item">
        <div class="notice-type">📌</div>
        <div>
          <div class="notice-title">Объявлений пока нет</div>
          <div class="notice-meta"><span>Будьте первым!</span></div>
        </div>
        <a href="/ads/create" class="notice-price" style="text-decoration:none;">Подать →</a>
      </div>
    @endforelse
  </div>
</section>

{{-- ABOUT --}}
<section class="about" id="about">
  <div class="about-text">
    <div>
      <div class="section-label">О городе</div>
      <h2 class="section-title">Барыш — маленький, но живой</h2>
    </div>
    <p style="font-size:0.95rem; line-height:1.85; color:var(--muted);">
      Барыш — <strong style="color:var(--ink); font-weight:500;">тихий город</strong> в Ульяновской области с богатой историей. Основан в 1780 году, расположен на берегах одноимённой реки среди лесов и полей Поволжья.
    </p>
    <p style="font-size:0.95rem; line-height:1.85; color:var(--muted);">
      Здесь живут <strong style="color:var(--ink); font-weight:500;">обычные, но удивительные люди</strong>: мастера, учителя, фермеры, предприниматели.
    </p>
    <div class="about-facts">
      <div style="background:var(--card); padding:20px;">
        <span style="font-family:'Unbounded',sans-serif; font-size:1.4rem; font-weight:700; display:block;">~17 тыс.</span>
        <div style="font-size:0.73rem; color:var(--muted); margin-top:4px;">жителей</div>
      </div>
      <div style="background:var(--card); padding:20px;">
        <span style="font-family:'Unbounded',sans-serif; font-size:1.4rem; font-weight:700; display:block;">1780</span>
        <div style="font-size:0.73rem; color:var(--muted); margin-top:4px;">год основания</div>
      </div>
      <div style="background:var(--card); padding:20px;">
        <span style="font-family:'Unbounded',sans-serif; font-size:1.4rem; font-weight:700; display:block;">245 км</span>
        <div style="font-size:0.73rem; color:var(--muted); margin-top:4px;">от Ульяновска</div>
      </div>
      <div style="background:var(--card); padding:20px;">
        <span style="font-family:'Unbounded',sans-serif; font-size:1.4rem; font-weight:700; display:block;">р. Барыш</span>
        <div style="font-size:0.73rem; color:var(--muted); margin-top:4px;">главная река</div>
      </div>
    </div>
  </div>
  <div class="about-image">
    <div style="position:absolute; inset:0; background:url('/img/barysh_about.jpg') center/cover no-repeat; opacity:0.7;"></div>
    <div style="position:absolute; bottom:36px; left:36px; background:var(--accent); color:#fff; padding:10px 18px; border-radius:4px; font-size:0.78rem; font-weight:600; letter-spacing:0.06em; text-transform:uppercase;">Барыш · Ульяновская область</div>
  </div>
</section>

@endsection
