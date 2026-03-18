<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>@yield('title', 'Барыш Online — городской портал')</title>
<meta name="description" content="@yield('seo_description', 'Новости, объявления, места, события и услуги города Барыш Ульяновской области')">
<meta name="keywords" content="@yield('seo_keywords', 'Барыш, Ульяновская область, новости Барыша, объявления Барыш, места Барыш')">

<!-- Open Graph -->
<meta property="og:title" content="@yield('seo_title', 'Барыш Online')">
<meta property="og:description" content="@yield('seo_description', 'Городской информационный портал города Барыш')">
<meta property="og:image" content="@yield('og_image', asset('img/og-default.jpg'))">
<meta property="og:type" content="@yield('og_type', 'website')">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:locale" content="ru_RU">
<meta property="og:site_name" content="Барыш Online">

<!-- Twitter/Telegram -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="@yield('seo_title', 'Барыш Online')">
<meta name="twitter:description" content="@yield('seo_description', '')">
<meta name="twitter:image" content="@yield('og_image', asset('img/og-default.jpg'))">

<!-- Canonical -->
<link rel="canonical" href="@yield('canonical', url()->current())">

<!-- Sitemap -->
<link rel="sitemap" type="application/xml" href="/sitemap.xml">

<!-- Geo теги для локального SEO -->
<meta name="geo.region" content="RU-ULY">
<meta name="geo.placename" content="Барыш">
<meta name="geo.position" content="53.6500;47.1167">
<meta name="ICBM" content="53.6500, 47.1167">

<meta property="og:title" content="@yield('title', 'Барыш Online')">
<meta property="og:description" content="@yield('description', 'Городской портал Барыша')">
<meta property="og:image" content="@yield('og_image', '/img/og-default.jpg')">
<meta property="og:type" content="website">
<meta property="og:locale" content="ru_RU">
<link rel="canonical" href="{{ url()->current() }}">
<link rel="sitemap" type="application/xml" href="/sitemap.xml">
<link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@400;700;900&family=Raleway:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
<style>
  :root {
    --ink: #1a1a2e;
    --paper: #f5f0e8;
    --accent: #d4622a;
    --muted: #8a8070;
    --card: #fffdf8;
    --border: #e0d8cc;
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  html { scroll-behavior: smooth; }
  body { background: var(--paper); color: var(--ink); font-family: 'Raleway', sans-serif; font-weight: 400; overflow-x: hidden; }

  /* HEADER */
  header {
    position: fixed; top: 0; left: 0; right: 0; z-index: 100;
    display: flex; align-items: center; justify-content: space-between;
    padding: 18px 48px;
    background: rgba(245,240,232,0.92);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid var(--border);
    transition: box-shadow 0.3s;
  }
  .logo {
    font-family: 'Unbounded', sans-serif; font-weight: 900; font-size: 1.3rem;
    letter-spacing: -0.02em; color: var(--ink); text-decoration: none;
    display: flex; align-items: baseline; gap: 6px;
  }
  .logo span { font-size: 0.55rem; font-weight: 400; color: var(--muted); letter-spacing: 0.15em; text-transform: uppercase; font-family: 'Raleway', sans-serif; }
  nav { display: flex; gap: 32px; align-items: center; }
  nav a { font-size: 0.8rem; font-weight: 500; color: var(--muted); text-decoration: none; letter-spacing: 0.08em; text-transform: uppercase; transition: color 0.2s; }
  nav a:hover { color: var(--accent); }
  .nav-cta { background: var(--accent); color: #fff !important; padding: 9px 20px; border-radius: 4px; font-size: 0.75rem !important; }
  .nav-cta:hover { background: #b8511e !important; }

  /* HERO */
  .hero { min-height: 100vh; display: grid; grid-template-columns: 1fr 1fr; padding-top: 72px; overflow: hidden; }
  .hero-left { display: flex; flex-direction: column; justify-content: center; padding: 80px 48px 80px 64px; }
  .hero-tag { font-size: 0.72rem; letter-spacing: 0.2em; text-transform: uppercase; color: var(--accent); font-weight: 500; margin-bottom: 28px; display: flex; align-items: center; gap: 12px; }
  .hero-tag::before { content: ''; display: block; width: 32px; height: 1px; background: var(--accent); }
  .hero-title { font-family: 'Unbounded', sans-serif; font-weight: 900; font-size: clamp(2.4rem, 5vw, 4.2rem); line-height: 1.05; letter-spacing: -0.03em; margin-bottom: 28px; }
  .hero-title em { font-style: normal; color: var(--accent); }
  .hero-sub { font-size: 1rem; font-weight: 300; line-height: 1.75; color: var(--muted); max-width: 400px; margin-bottom: 48px; }
  .hero-actions { display: flex; gap: 16px; flex-wrap: wrap; }
  .hero-stats { display: flex; gap: 40px; margin-top: 64px; padding-top: 32px; border-top: 1px solid var(--border); }
  .stat-num { font-family: 'Unbounded', sans-serif; font-size: 1.6rem; font-weight: 700; display: block; }
  .stat-label { font-size: 0.72rem; color: var(--muted); letter-spacing: 0.08em; text-transform: uppercase; margin-top: 4px; }
  .hero-right { position: relative; overflow: hidden; background: var(--ink); }
  .hero-photo { position: absolute; inset: 0; background: url('/img/barysh_hero.jpg') center/cover no-repeat; opacity: 0.65; transition: transform 8s ease; }
  .hero-right:hover .hero-photo { transform: scale(1.04); }
  .hero-overlay { position: absolute; inset: 0; background: linear-gradient(135deg, rgba(26,26,46,0.4) 0%, rgba(212,98,42,0.15) 100%); }
  .hero-caption { position: absolute; bottom: 48px; left: 40px; right: 40px; color: #fff; }
  .hero-caption-title { font-family: 'Unbounded', sans-serif; font-size: 1.1rem; font-weight: 700; margin-bottom: 8px; }
  .hero-caption p { font-size: 0.82rem; font-weight: 300; opacity: 0.75; line-height: 1.6; }

  /* BUTTONS */
  .btn-primary { background: var(--ink); color: var(--paper); padding: 14px 30px; border-radius: 4px; text-decoration: none; font-size: 0.82rem; font-weight: 500; letter-spacing: 0.06em; transition: background 0.2s, transform 0.15s; display: inline-block; }
  .btn-primary:hover { background: var(--accent); transform: translateY(-1px); }
  .btn-outline { border: 1.5px solid var(--border); color: var(--ink); padding: 14px 30px; border-radius: 4px; text-decoration: none; font-size: 0.82rem; font-weight: 500; letter-spacing: 0.06em; transition: border-color 0.2s, color 0.2s; display: inline-block; }
  .btn-outline:hover { border-color: var(--accent); color: var(--accent); }

  /* TICKER */
  .ticker { background: var(--ink); color: var(--paper); padding: 12px 0; overflow: hidden; }
  .ticker-inner { display: flex; white-space: nowrap; animation: ticker 28s linear infinite; }
  .ticker-item { display: inline-flex; align-items: center; font-size: 0.78rem; letter-spacing: 0.05em; padding: 0 40px; gap: 16px; }
  .ticker-dot { width: 5px; height: 5px; background: var(--accent); border-radius: 50%; flex-shrink: 0; }
  @keyframes ticker { from { transform: translateX(0); } to { transform: translateX(-50%); } }

  /* SECTIONS */
  section { padding: 96px 64px; }
  .section-header { display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 56px; gap: 24px; }
  .section-label { font-size: 0.72rem; letter-spacing: 0.2em; text-transform: uppercase; color: var(--accent); font-weight: 500; margin-bottom: 12px; display: flex; align-items: center; gap: 10px; }
  .section-label::before { content: ''; display: block; width: 24px; height: 1px; background: var(--accent); }
  .section-title { font-family: 'Unbounded', sans-serif; font-weight: 700; font-size: clamp(1.6rem, 3vw, 2.4rem); line-height: 1.1; letter-spacing: -0.02em; }
  .see-all { font-size: 0.78rem; color: var(--muted); text-decoration: none; letter-spacing: 0.1em; text-transform: uppercase; white-space: nowrap; border-bottom: 1px solid var(--border); padding-bottom: 2px; transition: color 0.2s, border-color 0.2s; }
  .see-all:hover { color: var(--accent); border-color: var(--accent); }

  /* NEWS GRID */
  .news-grid { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1px; background: var(--border); border: 1px solid var(--border); border-radius: 8px; overflow: hidden; }
  .news-card { background: var(--card); padding: 32px; text-decoration: none; color: inherit; transition: background 0.2s; display: flex; flex-direction: column; gap: 16px; }
  .news-card:hover { background: #fff; }
  .news-card.featured { grid-row: span 2; position: relative; overflow: hidden; min-height: 380px; padding: 0; background: var(--ink); color: #fff; }
  .news-card.featured:hover { background: var(--ink); }
  .news-card-img { position: absolute; inset: 0; background: url('https://images.unsplash.com/photo-1518018959339-93cb9a1acbd2?w=800&auto=format') center/cover no-repeat; opacity: 0.4; transition: opacity 0.3s, transform 0.4s; }
  .news-card.featured:hover .news-card-img { opacity: 0.5; transform: scale(1.03); }
  .news-card-body { position: relative; margin-top: auto; padding: 32px; }
  .news-cat { font-size: 0.68rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--accent); font-weight: 600; margin-bottom: 10px; display: block; }
  .news-card.featured .news-cat { color: #f5c88a; }
  .news-title { font-family: 'Unbounded', sans-serif; font-weight: 700; font-size: 1rem; line-height: 1.3; letter-spacing: -0.01em; margin-bottom: 8px; }
  .news-card.featured .news-title { font-size: 1.3rem; }
  .news-date { font-size: 0.72rem; color: var(--muted); margin-top: auto; }
  .news-card.featured .news-date { color: rgba(255,255,255,0.5); }
  .news-excerpt { font-size: 0.83rem; color: var(--muted); line-height: 1.65; flex: 1; }

  /* CATEGORIES */
  .categories { background: var(--ink); color: var(--paper); }
  .categories .section-label { color: #f5c88a; }
  .categories .section-label::before { background: #f5c88a; }
  .cat-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 16px; }
  .cat-card { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); border-radius: 8px; padding: 32px 24px; text-decoration: none; color: var(--paper); transition: background 0.2s, border-color 0.2s, transform 0.2s; display: flex; flex-direction: column; align-items: flex-start; gap: 20px; }
  .cat-card:hover { background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.18); transform: translateY(-3px); }
  .cat-icon { width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
  .cat-name { font-family: 'Unbounded', sans-serif; font-size: 0.82rem; font-weight: 700; letter-spacing: -0.01em; line-height: 1.3; }
  .cat-count { font-size: 0.72rem; color: rgba(255,255,255,0.75); margin-top: auto; letter-spacing: 0.03em; }

  /* About section */
  .about {
    background: #fff;
    display: grid;
    grid-template-columns: 1fr 1fr;
    padding: 0;
    overflow: hidden;
  }
  .about-text {
    padding: 96px 64px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 24px;
  }
  .about-image {
    position: relative;
    overflow: hidden;
    min-height: 500px;
    background: var(--ink);
  }
  .about-facts {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1px;
    background: var(--border);
    margin-top: 8px;
    border: 1px solid var(--border);
    border-radius: 6px;
    overflow: hidden;
  }

  /* NOTICES */
  .notices-list { display: flex; flex-direction: column; gap: 1px; background: var(--border); border: 1px solid var(--border); border-radius: 8px; overflow: hidden; }
  .notice-item { background: var(--card); padding: 24px 28px; display: grid; grid-template-columns: auto 1fr auto; gap: 20px; align-items: center; text-decoration: none; color: inherit; transition: background 0.15s; }
  .notice-item:hover { background: #fff; }
  .notice-type { font-size: 1.4rem; line-height: 1; }
  .notice-title { font-weight: 500; font-size: 0.92rem; margin-bottom: 5px; line-height: 1.4; }
  .notice-meta { font-size: 0.75rem; color: var(--muted); display: flex; gap: 16px; }
  .notice-price { font-family: 'Unbounded', sans-serif; font-weight: 700; font-size: 0.95rem; color: var(--accent); white-space: nowrap; }

  /* FOOTER */
  footer { background: #13131f; color: rgba(255,255,255,0.6); padding: 64px; }
  .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 48px; margin-bottom: 56px; }
  .footer-col h4 { font-family: 'Unbounded', sans-serif; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: rgba(255,255,255,0.9); margin-bottom: 20px; }
  .footer-col a { display: block; font-size: 0.82rem; color: rgba(255,255,255,0.5); text-decoration: none; margin-bottom: 10px; transition: color 0.2s; }
  .footer-col a:hover { color: #fff; }
  .footer-bottom { display: flex; align-items: center; justify-content: space-between; padding-top: 32px; border-top: 1px solid rgba(255,255,255,0.08); font-size: 0.78rem; }

  /* ALERTS */
  .alert-success {
    background: #d4edda;
    color: #155724;
    padding: 14px 20px;
    border-radius: 6px;
    margin: 16px 20px;
    font-size: 0.88rem;
    line-height: 1.5;
    border-left: 3px solid #28a745;
    word-wrap: break-word;
  }

  /* RESPONSIVE */
  @media (max-width: 1024px) {
    header { padding: 16px 24px; }
    section { padding: 56px 32px; }
    .hero { grid-template-columns: 1fr; min-height: auto; }
    .hero-left { padding: 80px 32px 60px; }
    .hero-right { min-height: 340px; }
    .news-grid { grid-template-columns: 1fr 1fr; }
    .news-card.featured { grid-row: span 1; grid-column: span 2; }
    .cat-grid { grid-template-columns: repeat(3, 1fr); }
    .footer-grid { grid-template-columns: 1fr 1fr; gap: 32px; }
  }

  @media (max-width: 768px) {
    /* Базовые отступы */
    header { padding: 14px 20px; }
    section { padding: 40px 20px !important; }
    footer { padding: 40px 20px !important; }

    /* Навигация */
    .desktop-nav { display: none !important; }
    .burger { display: flex !important; }

    /* Hero */
    .hero { grid-template-columns: 1fr !important; min-height: auto !important; }
    .hero-left { padding: 48px 20px 40px !important; }
    .hero-right { min-height: 240px !important; }
    .hero-title { font-size: 2rem !important; }
    .hero-stats { flex-wrap: wrap; gap: 20px !important; margin-top: 28px !important; }
    .hero-actions { flex-direction: column; gap: 10px !important; }
    .hero-actions a { text-align: center; }

    /* Сетки новостей */
    .news-grid { grid-template-columns: 1fr !important; }
    .news-card.featured { grid-column: span 1 !important; min-height: 240px !important; }

    /* Категории */
    .cat-grid { grid-template-columns: repeat(2, 1fr) !important; gap: 10px !important; }
    .cat-card { padding: 18px 14px !important; gap: 10px !important; }

    /* Объявления-уведомления */
    .notice-item { grid-template-columns: auto 1fr !important; gap: 12px !important; }
    .notice-price { font-size: 0.85rem !important; }

    /* Footer */
    .footer-grid { grid-template-columns: 1fr !important; gap: 24px !important; }
    .footer-bottom { flex-direction: column; gap: 8px; text-align: center; }

    /* Заголовки секций */
    .section-header { flex-direction: column !important; align-items: flex-start !important; gap: 12px !important; }
    .section-title { font-size: 1.5rem !important; }

    /* Внутренние страницы — 2-колоночный грид → 1 колонка */
    section[style*="grid-template-columns:1fr 320px"],
    section[style*="grid-template-columns:1fr 360px"],
    section[style*="grid-template-columns:1fr 340px"],
    section[style*="grid-template-columns: 1fr 320px"],
    section[style*="grid-template-columns: 1fr 360px"] {
      grid-template-columns: 1fr !important;
      padding: 32px 20px !important;
    }

    /* aside / sticky боковые панели */
    aside, div[style*="position:sticky"] {
      position: relative !important;
      top: 0 !important;
    }

    /* Шапки разделов */
    section[style*="background:var(--ink)"],
    section[style*="background: var(--ink)"] {
      padding: 28px 20px 0 !important;
    }

    /* Общие секции с большим padding */
    section[style*="padding:48px 64px"],
    section[style*="padding: 48px 64px"],
    section[style*="padding:64px"],
    section[style*="padding: 64px"] {
      padding: 32px 20px !important;
    }

    /* Формы — 2 колонки → 1 */
    div[style*="grid-template-columns:1fr 1fr"],
    div[style*="grid-template-columns: 1fr 1fr"] {
      grid-template-columns: 1fr !important;
    }
    div[style*="grid-column:span 2"],
    div[style*="grid-column: span 2"] {
      grid-column: span 1 !important;
    }

    /* Карточки в профиле */
    div[style*="grid-template-columns:1fr 1fr"][style*="gap:24px"],
    div[style*="grid-template-columns: 1fr 1fr"][style*="gap: 24px"] {
      grid-template-columns: 1fr !important;
    }

    /* Статистика профиля */
    div[style*="grid-template-columns:repeat(3,1fr)"] {
      grid-template-columns: 1fr 1fr !important;
    }

    /* Тарифы услуг */
    div[style*="grid-template-columns:repeat(3,1fr)"] {
      grid-template-columns: 1fr !important;
    }

    /* Тикер — выравнивание */
    .ticker-item { padding: 0 20px; }

    /* Скролл таблиц */
    .admin-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }

    /* About */
    .about { grid-template-columns: 1fr !important; }
    .about-text { padding: 40px 20px !important; }
    .about-image { min-height: 260px !important; order: 2; }
    .about-facts { grid-template-columns: 1fr 1fr !important; }
  }

  @media (max-width: 480px) {
    .hero-title { font-size: 1.65rem !important; }
    .section-title { font-size: 1.25rem !important; }
    .cat-grid { grid-template-columns: 1fr 1fr !important; }
    .cat-card { padding: 14px 12px !important; }
    .cat-name { font-size: 0.75rem !important; }
    .stat-num { font-size: 1.3rem !important; }
    .hero-stats .stat-num { font-size: 1.4rem !important; }

    /* Объявления — скрыть цену на очень маленьких */
    .notice-price { display: none; }

    /* Кнопки CTA */
    .btn-primary, .btn-outline {
      padding: 12px 20px;
      font-size: 0.82rem;
    }
  }

</style>
</head>
<body>

<header id="header">
  <a href="/" class="logo">БАРЫШ <span>online</span></a>

  {{-- Desktop nav --}}
  <nav class="desktop-nav">
    <a href="/news">Новости</a>
    <a href="/ads">Объявления</a>
    <a href="/places">Места</a>
    <a href="/services">Услуги</a>
    <a href="/events">Афиша</a>
    <a href="/ads/create" class="nav-cta">Подать объявление</a>
    @guest
      <a href="/login" style="font-size:0.78rem; font-weight:500; color:var(--muted); text-decoration:none; letter-spacing:0.05em; transition:color 0.2s;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--muted)'">Войти</a>
    @endguest
    @auth
      <div class="user-menu" style="position:relative;">
        <button onclick="this.nextElementSibling.classList.toggle('open')"
          style="display:flex; align-items:center; gap:8px; background:none; border:1.5px solid var(--border); border-radius:6px; padding:7px 12px; cursor:pointer; font-family:'Raleway',sans-serif; font-size:0.78rem; font-weight:500; color:var(--ink); transition:border-color 0.2s;"
          onmouseover="this.style.borderColor='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'">
          @if(auth()->user()->avatar)
            <img src="{{ auth()->user()->avatar }}" style="width:22px; height:22px; border-radius:50%; object-fit:cover;">
          @else
            <span style="width:22px; height:22px; border-radius:50%; background:var(--accent); display:inline-flex; align-items:center; justify-content:center; color:#fff; font-size:0.68rem; font-weight:700;">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
          @endif
          {{ Str::limit(auth()->user()->name, 16) }} ▾
        </button>
        <div class="user-dropdown" style="display:none; position:absolute; right:0; top:calc(100% + 6px); background:var(--card); border:1px solid var(--border); border-radius:8px; min-width:180px; box-shadow:0 8px 24px rgba(0,0,0,0.1); z-index:200; padding:6px 0;">
          @if(auth()->user()->isStaff())
            <a href="/admin" style="display:block; padding:10px 16px; font-size:0.82rem; color:var(--ink); text-decoration:none; transition:background 0.15s;" onmouseover="this.style.background='var(--paper)'" onmouseout="this.style.background=''">⚙️ Админ-панель</a>
            <div style="height:1px; background:var(--border); margin:4px 0;"></div>
          @endif
          <a href="/profile" style="display:block; padding:10px 16px; font-size:0.78rem; color:var(--ink); text-decoration:none; transition:background 0.15s;" onmouseover="this.style.background='var(--paper)'" onmouseout="this.style.background=''">👤 Личный кабинет</a>
          <div style="height:1px; background:var(--border); margin:4px 0;"></div>
          <form action="/logout" method="POST">
            @csrf
            <button type="submit" style="width:100%; text-align:left; padding:10px 16px; font-size:0.82rem; color:var(--muted); background:none; border:none; cursor:pointer; font-family:'Raleway',sans-serif; transition:background 0.15s;" onmouseover="this.style.background='var(--paper)'" onmouseout="this.style.background=''">Выйти</button>
          </form>
        </div>
      </div>
    @endauth
  </nav>

  {{-- Burger button --}}
  <button class="burger" id="burger" aria-label="Меню">
    <span></span>
    <span></span>
    <span></span>
  </button>
</header>

{{-- Mobile menu --}}
<div class="mobile-menu" id="mobile-menu">
    <div class="mobile-menu-inner">

      {{-- Пользователь --}}
      @auth
        <div style="display:flex; align-items:center; gap:12px; padding:16px 0 20px; border-bottom:2px solid var(--border); margin-bottom:8px;">
          @if(auth()->user()->avatar && str_starts_with(auth()->user()->avatar, 'http'))
            <img src="{{ auth()->user()->avatar }}" style="width:44px; height:44px; border-radius:50%; object-fit:cover; flex-shrink:0;">
          @elseif(auth()->user()->avatar)
            <img src="/storage/{{ auth()->user()->avatar }}" style="width:44px; height:44px; border-radius:50%; object-fit:cover; flex-shrink:0;">
          @else
            <div style="width:44px; height:44px; border-radius:50%; background:var(--accent); display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:1rem; flex-shrink:0;">
              {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
          @endif
          <div>
            <div style="font-weight:600; font-size:0.95rem;">{{ auth()->user()->name }}</div>
            @if(auth()->user()->email)
              <div style="font-size:0.75rem; color:var(--muted);">{{ auth()->user()->email }}</div>
            @endif
          </div>
        </div>
      @endauth

      {{-- Разделы --}}
      @foreach(\App\Models\Section::where('is_active', true)->where('in_menu', true)->orderBy('sort_order')->get() as $section)
        <a href="{{ $section->url }}" class="mobile-link">
          <span style="font-size:1.2rem;">{{ $section->icon }}</span> {{ $section->name }}
        </a>
      @endforeach

      {{-- CTA --}}
      <a href="/ads/create" class="mobile-link mobile-link--cta" style="margin-top:16px;">+ Подать объявление</a>

      {{-- Авторизация --}}
      @guest
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-top:16px; padding-top:16px; border-top:1px solid var(--border);">
          <a href="/login" style="display:flex; align-items:center; justify-content:center; padding:13px; border:1.5px solid var(--border); border-radius:8px; font-size:0.9rem; font-weight:500; color:var(--ink); text-decoration:none;">
            Войти
          </a>
          <a href="/register" style="display:flex; align-items:center; justify-content:center; padding:13px; background:var(--accent); border-radius:8px; font-size:0.9rem; font-weight:500; color:#fff; text-decoration:none;">
            Регистрация
          </a>
        </div>
      @endguest
      @auth
        <div style="margin-top:16px; padding-top:16px; border-top:1px solid var(--border);">
          <a href="/profile" class="mobile-link" style="border-bottom:1px solid var(--border);">👤 Личный кабинет</a>
          @if(auth()->user()->isStaff())
            <a href="/admin" class="mobile-link" style="border-bottom:1px solid var(--border);">⚙️ Панель управления</a>
          @endif
          <form action="/logout" method="POST" style="margin:0;">
            @csrf
            <button type="submit" class="mobile-link" style="width:100%; text-align:left; background:none; border:none; border-bottom:none; cursor:pointer; font-family:'Raleway',sans-serif; color:var(--muted);">
              Выйти →
            </button>
          </form>
        </div>
      @endauth
    </div>
</div>

<style>
  /* Скрываем десктопную nav на мобильных */
  .desktop-nav { display: flex; gap: 32px; align-items: center; }

  /* Burger */
  .burger {
    display: none;
    flex-direction: column;
    justify-content: center;
    gap: 5px;
    width: 40px;
    height: 40px;
    background: none;
    border: none;
    cursor: pointer;
    padding: 8px;
    border-radius: 6px;
    transition: background 0.2s;
  }
  .burger:hover { background: rgba(0,0,0,0.06); }
  .burger span {
    display: block;
    width: 22px;
    height: 2px;
    background: var(--ink);
    border-radius: 2px;
    transition: transform 0.3s, opacity 0.3s;
    transform-origin: center;
  }

  /* Burger open state */
  .burger.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
  .burger.open span:nth-child(2) { opacity: 0; transform: scaleX(0); }
  .burger.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

  /* Mobile menu */
  .mobile-menu {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: var(--paper);
    z-index: 98;
    overflow-y: auto;
    transform: translateX(100%);
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    padding-top: 72px;
    visibility: hidden;
  }
  .mobile-menu.open {
    transform: translateX(0);
    visibility: visible;
  }
  .mobile-menu-inner {
    padding: 16px 24px 48px;
    display: flex;
    flex-direction: column;
  }
  .mobile-link {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 18px 0;
    font-size: 1.1rem;
    font-weight: 500;
    color: var(--ink);
    text-decoration: none;
    border-bottom: 1px solid var(--border);
    transition: color 0.2s;
    letter-spacing: -0.01em;
  }
  .mobile-link:hover { color: var(--accent); }
  .mobile-link--cta {
    margin-top: 20px;
    background: var(--accent);
    color: #fff !important;
    padding: 16px 24px;
    border-radius: 8px;
    border: none;
    justify-content: center;
    font-size: 1rem;
    font-weight: 600;
  }
  .mobile-link--cta:hover { background: #b8511e; }

  /* Скролл блокируется когда меню открыто */
  body.menu-open { overflow: hidden; }
</style>

<script>
  const burger = document.getElementById('burger');
  const mobileMenu = document.getElementById('mobile-menu');

  burger.addEventListener('click', function() {
    const isOpen = mobileMenu.classList.toggle('open');
    burger.classList.toggle('open', isOpen);
    document.body.classList.toggle('menu-open', isOpen);
  });

  // Закрывать при клике на ссылку
  mobileMenu.querySelectorAll('.mobile-link').forEach(link => {
    link.addEventListener('click', () => {
      mobileMenu.classList.remove('open');
      burger.classList.remove('open');
      document.body.classList.remove('menu-open');
    });
  });

  // Закрывать при клике вне меню
  document.addEventListener('click', function(e) {
    if (!mobileMenu.contains(e.target) && !burger.contains(e.target)) {
      mobileMenu.classList.remove('open');
      burger.classList.remove('open');
      document.body.classList.remove('menu-open');
    }
  });
</script>


@if(session('success'))
  <div class="alert-success">{{ session('success') }}</div>
@endif

@yield('content')

<footer>
  <div class="footer-grid">
    <div>
      <a href="/" class="logo" style="color:#fff; margin-bottom: 20px; display:block;">БАРЫШ <span>online</span></a>
      <p style="font-size:0.83rem; line-height:1.75; max-width:260px;">Городской информационный портал. Новости, объявления, места и события города Барыш.</p>
    </div>
    <div class="footer-col">
      <h4>Разделы</h4>
      <a href="/news">Новости</a>
      <a href="/ads">Объявления</a>
      <a href="/places">Места</a>
    </div>
    <div class="footer-col">
      <h4>Город</h4>
      <a href="#about">О Барыше</a>
      <a href="#about">История</a>
    </div>
    <div class="footer-col">
      <h4>Портал</h4>
      <a href="#">О проекте</a>
      <a href="/ads/create">Подать объявление</a>
      @guest
        <a href="/login">Войти</a>
      @endguest
      @auth
        <a href="/admin">Админ-панель</a>
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Выйти</a>
        <form id="logout-form" action="/logout" method="POST" style="display:none;">@csrf</form>
      @endauth
    </div>
  </div>
  <div class="footer-bottom">
    <span>© 2016–{{ date('Y') }} Барыш Онлайн</span>
    <span>Сделано с любовью к городу ❤</span>
  </div>
</footer>

<script>
  const header = document.querySelector('#header');
  window.addEventListener('scroll', () => {
    header.style.boxShadow = window.scrollY > 40 ? '0 2px 20px rgba(0,0,0,0.08)' : 'none';
  });
</script>
<script>
// Закрытие дропдауна пользователя при клике вне
document.addEventListener('click', function(e) {
  document.querySelectorAll('.user-dropdown.open').forEach(function(dd) {
    if (!dd.parentElement.contains(e.target)) {
      dd.classList.remove('open');
    }
  });
});
// Стиль open для дропдауна
document.head.insertAdjacentHTML('beforeend', '<style>.user-dropdown.open{display:block!important;}</style>');
</script>

</body>
@stack('scripts')
</html>
