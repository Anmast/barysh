<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Админ') — Барыш Online</title>
<link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@400;700&family=Raleway:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  :root {
    --ink: #1a1a2e;
    --paper: #f5f0e8;
    --accent: #d4622a;
    --muted: #8a8070;
    --card: #fffdf8;
    --border: #e0d8cc;
    --sidebar-w: 240px;
  }
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body { background: #f0ebe0; color: var(--ink); font-family: 'Raleway', sans-serif; display: flex; min-height: 100vh; }

  /* SIDEBAR */
  .sidebar {
    width: var(--sidebar-w); background: var(--ink); color: rgba(255,255,255,0.7);
    display: flex; flex-direction: column; position: fixed; top: 0; left: 0; bottom: 0; z-index: 100;
  }
  .sidebar-logo {
    padding: 28px 24px 24px;
    font-family: 'Unbounded', sans-serif; font-weight: 900; font-size: 1rem;
    color: #fff; text-decoration: none; letter-spacing: -0.02em;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    display: flex; align-items: baseline; gap: 6px;
  }
  .sidebar-logo span { font-size: 0.5rem; font-weight: 400; color: rgba(255,255,255,0.4); letter-spacing: 0.15em; text-transform: uppercase; font-family: 'Raleway', sans-serif; }
  .sidebar-section { padding: 20px 16px 8px; font-size: 0.62rem; letter-spacing: 0.2em; text-transform: uppercase; color: rgba(255,255,255,0.25); font-weight: 500; }
  .sidebar-nav { flex: 1; padding: 8px 0; }
  .sidebar-link {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 24px; font-size: 0.82rem; font-weight: 500;
    color: rgba(255,255,255,0.55); text-decoration: none;
    transition: color 0.15s, background 0.15s; border-radius: 0;
    position: relative;
  }
  .sidebar-link:hover { color: #fff; background: rgba(255,255,255,0.05); }
  .sidebar-link.active { color: #fff; background: rgba(255,255,255,0.08); }
  .sidebar-link.active::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 3px; background: var(--accent); border-radius: 0 2px 2px 0; }
  .sidebar-badge { margin-left: auto; background: var(--accent); color: #fff; font-size: 0.65rem; font-weight: 700; padding: 2px 7px; border-radius: 10px; }
  .sidebar-footer { padding: 16px 24px; border-top: 1px solid rgba(255,255,255,0.08); font-size: 0.78rem; }
  .sidebar-user { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; }
  .sidebar-avatar { width: 32px; height: 32px; border-radius: 50%; background: var(--accent); display: flex; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: 700; color: #fff; flex-shrink: 0; }
  .sidebar-user-name { font-weight: 500; color: rgba(255,255,255,0.8); font-size: 0.82rem; }
  .sidebar-user-role { font-size: 0.68rem; color: rgba(255,255,255,0.35); text-transform: uppercase; letter-spacing: 0.1em; }

  /* MAIN */
  .main { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-height: 100vh; }

  /* TOPBAR */
  .topbar {
    background: var(--card); border-bottom: 1px solid var(--border);
    padding: 16px 32px; display: flex; align-items: center; justify-content: space-between;
    position: sticky; top: 0; z-index: 50;
  }
  .topbar-title { font-family: 'Unbounded', sans-serif; font-size: 0.95rem; font-weight: 700; }
  .topbar-actions { display: flex; gap: 12px; align-items: center; }

  /* CONTENT */
  .content { padding: 32px; flex: 1; }

  /* CARDS */
  .stat-cards { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 32px; }
  .stat-card { background: var(--card); border: 1px solid var(--border); border-radius: 8px; padding: 24px; }
  .stat-card-label { font-size: 0.72rem; color: var(--muted); letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 12px; }
  .stat-card-num { font-family: 'Unbounded', sans-serif; font-size: 2rem; font-weight: 700; line-height: 1; }
  .stat-card-sub { font-size: 0.75rem; color: var(--muted); margin-top: 6px; }
  .stat-card.accent { background: var(--accent); border-color: var(--accent); color: #fff; }
  .stat-card.accent .stat-card-label, .stat-card.accent .stat-card-sub { color: rgba(255,255,255,0.7); }

  /* TABLE */
  .admin-table { width: 100%; border-collapse: collapse; background: var(--card); border: 1px solid var(--border); border-radius: 8px; overflow: hidden; }
  .admin-table th { background: var(--paper); padding: 12px 16px; text-align: left; font-size: 0.72rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: var(--muted); border-bottom: 1px solid var(--border); }
  .admin-table td { padding: 14px 16px; border-bottom: 1px solid var(--border); font-size: 0.85rem; vertical-align: middle; }
  .admin-table tr:last-child td { border-bottom: none; }
  .admin-table tr:hover td { background: var(--paper); }

  /* BADGES */
  .badge { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 20px; font-size: 0.68rem; font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase; }
  .badge-published { background: #d4edda; color: #155724; }
  .badge-draft { background: #fff3cd; color: #856404; }
  .badge-pending { background: #fff3cd; color: #856404; }
  .badge-approved { background: #d4edda; color: #155724; }
  .badge-rejected { background: #f8d7da; color: #721c24; }
  .badge-archived { background: #e2e3e5; color: #383d41; }

  /* FORMS */
  .form-grid { display: grid; grid-template-columns: 1fr 320px; gap: 24px; align-items: start; }
  .form-card { background: var(--card); border: 1px solid var(--border); border-radius: 8px; padding: 28px; }
  .form-card h3 { font-family: 'Unbounded', sans-serif; font-size: 0.82rem; font-weight: 700; margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid var(--border); }
  .form-group { margin-bottom: 20px; }
  .form-label { display: block; font-size: 0.78rem; font-weight: 500; color: var(--muted); letter-spacing: 0.05em; text-transform: uppercase; margin-bottom: 8px; }
  .form-input { width: 100%; padding: 10px 14px; border: 1px solid var(--border); border-radius: 6px; background: var(--paper); font-family: 'Raleway', sans-serif; font-size: 0.9rem; color: var(--ink); transition: border-color 0.2s; }
  .form-input:focus { outline: none; border-color: var(--accent); }
  .form-select { width: 100%; padding: 10px 14px; border: 1px solid var(--border); border-radius: 6px; background: var(--paper); font-family: 'Raleway', sans-serif; font-size: 0.9rem; color: var(--ink); cursor: pointer; }
  .form-textarea { width: 100%; padding: 10px 14px; border: 1px solid var(--border); border-radius: 6px; background: var(--paper); font-family: 'Raleway', sans-serif; font-size: 0.9rem; color: var(--ink); resize: vertical; min-height: 120px; }
  .form-check { display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 0.85rem; }
  .form-check input { width: 16px; height: 16px; accent-color: var(--accent); cursor: pointer; }

  /* BUTTONS */
  .btn { display: inline-flex; align-items: center; gap: 6px; padding: 10px 20px; border-radius: 6px; font-family: 'Raleway', sans-serif; font-size: 0.82rem; font-weight: 500; letter-spacing: 0.04em; cursor: pointer; border: none; text-decoration: none; transition: all 0.15s; }
  .btn-primary { background: var(--ink); color: var(--paper); }
  .btn-primary:hover { background: var(--accent); }
  .btn-accent { background: var(--accent); color: #fff; }
  .btn-accent:hover { background: #b8511e; }
  .btn-outline { background: transparent; border: 1.5px solid var(--border); color: var(--ink); }
  .btn-outline:hover { border-color: var(--accent); color: var(--accent); }
  .btn-danger { background: #dc3545; color: #fff; }
  .btn-danger:hover { background: #b02a37; }
  .btn-sm { padding: 6px 12px; font-size: 0.75rem; }
  .btn-success { background: #28a745; color: #fff; }
  .btn-success:hover { background: #1e7e34; }

  /* ALERTS */
  .alert { padding: 14px 20px; border-radius: 6px; margin-bottom: 24px; font-size: 0.85rem; }
  .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
  .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

  /* SECTION HEADER */
  .admin-section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
  .admin-section-title { font-family: 'Unbounded', sans-serif; font-size: 0.85rem; font-weight: 700; }

  /* PENDING BLOCK */
  .pending-item { display: grid; grid-template-columns: auto 1fr auto; gap: 16px; align-items: center; padding: 16px; background: var(--card); border: 1px solid var(--border); border-radius: 6px; margin-bottom: 8px; }
  .pending-icon { font-size: 1.4rem; }
  .pending-title { font-weight: 500; font-size: 0.88rem; margin-bottom: 4px; }
  .pending-meta { font-size: 0.75rem; color: var(--muted); }
  .pending-actions { display: flex; gap: 8px; }
  
  
@media (max-width: 1024px) {
  /* Сайдбар скрываем, показываем по кнопке */
  .sidebar {
    transform: translateX(-100%);
    transition: transform 0.3s ease;
    z-index: 200;
  }
  .sidebar.open { transform: translateX(0); }

  /* Оверлей при открытом меню */
  .sidebar-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    z-index: 199;
  }
  .sidebar-overlay.open { display: block; }

  /* Основной контент на всю ширину */
  .main { margin-left: 0 !important; }

  /* Топбар */
  .topbar { padding: 12px 16px; }
  .topbar-title { font-size: 0.82rem; }

  /* Кнопка бургера */
  .admin-burger {
    display: flex !important;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    background: none;
    border: 1.5px solid var(--border);
    border-radius: 6px;
    cursor: pointer;
    font-size: 1.1rem;
    margin-right: 12px;
    flex-shrink: 0;
  }

  /* Контент */
  .content { padding: 16px; }

  /* Таблицы — горизонтальный скролл */
  .admin-table { font-size: 0.78rem; }
  .admin-table th,
  .admin-table td { padding: 10px 10px; }

  /* Таблица пользователей — скролл */
  .admin-table-wrapper {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    border-radius: 8px;
    border: 1px solid var(--border);
  }
  .admin-table-wrapper .admin-table {
    border: none;
    border-radius: 0;
    min-width: 600px;
  }

  /* Стат карточки */
  .stat-cards { grid-template-columns: repeat(2, 1fr) !important; gap: 10px !important; }

  /* Форм грид — одна колонка */
  .form-grid { grid-template-columns: 1fr !important; }
  .form-card { padding: 20px !important; }

  /* Pending items */
  .pending-item { grid-template-columns: auto 1fr !important; gap: 10px !important; }
  .pending-actions { grid-column: 2; }

  /* Sections+categories грид */
  div[style*="grid-template-columns:35% 65%"] {
    grid-template-columns: 1fr !important;
  }
}

@media (max-width: 640px) {
  .stat-cards { grid-template-columns: repeat(2, 1fr) !important; }
  .stat-card-num { font-size: 1.4rem !important; }

  /* Кнопки в таблицах — только иконки */
  .btn-sm { padding: 5px 8px !important; font-size: 0.7rem !important; }

  /* Топбар actions */
  .topbar-actions { gap: 6px; }
}
@media (max-width: 768px) {
  div[style*="grid-template-columns:35% 65%"] {
    grid-template-columns: 1fr !important;
  }

  /* Правая колонка категорий становится полной шириной */
  div[style*="grid-template-columns:35% 65%"] > div:first-child {
    border-bottom: 1px solid rgba(255,255,255,0.1);
  }
}
@media (max-width: 1024px) {
  /* Ограничиваем ширину контента */
  .content {
    overflow-x: hidden;
    max-width: 100vw;
  }

  /* Все таблицы — скролл */
  .admin-table {
    display: block;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    white-space: nowrap;
  }

  /* Убираем min-width у враппера */
  div[style*="overflow-x:auto"] {
    width: 100%;
    max-width: calc(100vw - 32px);
  }
}
@media (max-width: 1024px) {
  /* Кнопки действий — иконки вместо текста */
  .admin-table .btn-sm {
    padding: 5px 8px !important;
    font-size: 0 !important; /* скрываем текст */
  }

  /* Показываем только иконки через data-атрибут */
  .admin-table a.btn-sm[href*="edit"]::before { content: '✏️'; font-size: 14px; }
  .admin-table a.btn-sm[href*="create"]::before { content: '➕'; font-size: 14px; }
  .admin-table button.btn-danger::before { content: '🗑️'; font-size: 14px; }
  .admin-table a.btn-sm[href*="approve"]::before { content: '✓'; font-size: 14px; }
  .admin-table a.btn-sm[target="_blank"]::before { content: '↗'; font-size: 14px; }
}
</style>

<div class="sidebar">
  <a href="/" class="sidebar-logo">БАРЫШ <span>online</span></a>
  <nav class="sidebar-nav">
    <div class="sidebar-section">Контент</div>
    <a href="/admin" class="sidebar-link {{ request()->is('admin') ? 'active' : '' }}">
      🏠 Дашборд
    </a>
    @if(auth()->user()->isAdmin() || auth()->user()->canAccess('news'))
    <a href="/admin/news" class="sidebar-link {{ request()->is('admin/news') || request()->is('admin/news/create') || request()->is('admin/news/*/edit') ? 'active' : '' }}">
      📰 Новости
    </a>
    @if(auth()->user()->isAdmin() || auth()->user()->canAccess('news'))
    <a href="/admin/news/submissions" class="sidebar-link {{ request()->is('admin/news/submissions*') ? 'active' : '' }}" style="padding-left:40px; font-size:0.78rem;">
      💡 Заявки от читателей
      @php $subCount = \App\Models\NewsSubmission::where('status','pending')->count(); @endphp
      @if($subCount > 0)
        <span class="sidebar-badge">{{ $subCount }}</span>
      @endif
    </a>
    @endif
    @endif
    
    @if(auth()->user()->isAdmin() || auth()->user()->canAccess('ads'))
    <a href="/admin/ads" class="sidebar-link {{ request()->is('admin/ads*') ? 'active' : '' }}">
      📌 Объявления
      @if(isset($pending_count) && $pending_count > 0)
        <span class="sidebar-badge">{{ $pending_count }}</span>
      @endif
    </a>
    @endif

    @if(auth()->user()->isAdmin() || auth()->user()->canAccess('services'))
    <a href="/admin/services" class="sidebar-link {{ request()->is('admin/services*') && !request()->is('admin/service-tariffs*') ? 'active' : '' }}">
      🔧 Услуги
    </a>
    @endif
    @if(auth()->user()->isAdmin())
    <a href="/admin/service-tariffs" class="sidebar-link {{ request()->is('admin/service-tariffs*') ? 'active' : '' }}" style="padding-left:40px; font-size:0.78rem;">
      💰 Тарифы услуг
    </a>
    @endif
    
    @if(auth()->user()->isAdmin() || auth()->user()->canAccess('places'))
    <a href="/admin/places" class="sidebar-link {{ request()->is('admin/places*') ? 'active' : '' }}">
      🗺️ Места
    </a>
    @endif

    @if(auth()->user()->isAdmin() || auth()->user()->canAccess('events'))
    <a href="/admin/events" class="sidebar-link {{ request()->is('admin/events*') ? 'active' : '' }}">
      🎭 События
    </a>
    @endif

    @if(auth()->user()->isAdmin())
    <a href="/admin/comments" class="sidebar-link {{ request()->is('admin/comments*') ? 'active' : '' }}">
      💬 Комментарии
      @php $pendingComments = \App\Models\Comment::where('status','pending')->count(); @endphp
      @if($pendingComments > 0)
        <span class="sidebar-badge">{{ $pendingComments }}</span>
      @endif
    </a>
    @endif
    
    @if(auth()->user()->isAdmin())
    <a href="/admin/sections" class="sidebar-link {{ request()->is('admin/sections*') ? 'active' : '' }}">
      🗂️ Разделы сайта
    </a>
    <div class="sidebar-section">Система</div>
    <a href="/admin/users" class="sidebar-link {{ request()->is('admin/users*') ? 'active' : '' }}">
      👥 Пользователи
    </a>
    @endif
    <a href="/" class="sidebar-link" target="_blank">
      🌐 Сайт ↗
    </a>
  </nav>
  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="sidebar-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
      <div>
        <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
        <div class="sidebar-user-role">{{ auth()->user()->role }}</div>
      </div>
    </div>
    <form action="/logout" method="POST">
      @csrf
      <button type="submit" style="background:none; border:none; color:rgba(255,255,255,0.35); font-size:0.78rem; cursor:pointer; font-family:'Raleway',sans-serif; padding:0;">
        Выйти →
      </button>
    </form>
  </div>
</div>

<div class="main">
    <div class="topbar">
      <div style="display:flex; align-items:center;">
        <button class="admin-burger" style="display:none;" onclick="toggleAdminMenu()" id="admin-burger">☰</button>
        <div class="topbar-title">@yield('title', 'Дашборд')</div>
      </div>
      <div class="topbar-actions">
        @if(auth()->user()->isAdmin() || auth()->user()->canAccess('news', 'can_create'))
          <a href="/admin/news/create" class="btn btn-accent btn-sm">+ Новость</a>
        @endif
      </div>
    </div>

  <div class="content">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @yield('admin_content')
  </div>
</div>
<div class="sidebar-overlay" id="sidebar-overlay" onclick="toggleAdminMenu()"></div>

<script>
function toggleAdminMenu() {
  document.querySelector('.sidebar').classList.toggle('open');
  document.getElementById('sidebar-overlay').classList.toggle('open');
  document.body.style.overflow = document.querySelector('.sidebar').classList.contains('open') ? 'hidden' : '';
}
</script>
<!-- Редактор текста -->
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<style>
  #editor-container {
    height: 500px;
    background: var(--paper);
    font-family: Georgia, serif;
    font-size: 16px;
    border: 1px solid var(--border);
    border-radius: 0 0 6px 6px;
  }
  .ql-toolbar {
    border: 1px solid var(--border) !important;
    border-radius: 6px 6px 0 0 !important;
    background: #fff;
  }
  .ql-container {
    border: 1px solid var(--border) !important;
    border-top: none !important;
    border-radius: 0 0 6px 6px !important;
  }
</style>

<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  document.querySelectorAll('textarea[name="description"], textarea[name="body"]').forEach(function(textarea) {
    if (textarea.style.display === 'none') return;

    if (!textarea.style.minHeight) {
      textarea.style.minHeight = '100px';
    }

    const height = parseInt(textarea.style.minHeight) || 100;
    textarea.style.display = 'none';

    const container = document.createElement('div');
    container.style.minHeight = height + 'px';
    textarea.parentNode.insertBefore(container, textarea.nextSibling);

    const quill = new Quill(container, {
      theme: 'snow',
      placeholder: textarea.placeholder || 'Введите текст...',
      modules: {
        toolbar: [
          [{ 'header': [1, 2, 3, false] }],
          ['bold', 'italic', 'underline'],
          [{ 'list': 'ordered' }, { 'list': 'bullet' }],
          ['link', 'blockquote'],
          [{ 'align': [] }],
          ['clean']
        ]
      }
    });

    if (textarea.value) {
      quill.clipboard.dangerouslyPasteHTML(textarea.value);
    }

    textarea.closest('form').addEventListener('submit', function() {
      // Заменяем &nbsp; на обычные пробелы чтобы текст правильно переносился
      let html = quill.getSemanticHTML();
      html = html.replace(/&nbsp;/g, ' ');
      textarea.value = html;
    });
  });
});
</script>
</html>
