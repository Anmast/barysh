{{-- ============================================================
     resources/views/admin/partials/category_layout_styles.blade.php
     Общие стили для layout с боковой панелью категорий
     ============================================================ --}}
<style>
/* Основной контейнер */
.cat-layout {
  display: flex;
  gap: 0;
  background: var(--border);
  border: 1px solid var(--border);
  border-radius: 8px;
  overflow: hidden;
  min-height: 600px;
  align-items: stretch;
}

/* Правая часть */
.cat-content {
  flex: 1;
  background: var(--card);
  display: flex;
  flex-direction: column;
  min-width: 0;
}

/* Toolbar */
.cat-toolbar {
  padding: 14px 20px;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  flex-wrap: wrap;
  flex-shrink: 0;
  background: var(--card);
}

.cat-toolbar-title {
  font-family: 'Unbounded', sans-serif;
  font-size: 0.78rem;
  font-weight: 700;
  letter-spacing: 0.04em;
  white-space: nowrap;
}

.cat-toolbar-count {
  font-weight: 400;
  color: var(--muted);
  font-size: 0.7rem;
  margin-left: 4px;
}

.cat-toolbar-actions {
  display: flex;
  gap: 8px;
  align-items: center;
  flex-wrap: wrap;
}

.cat-search {
  width: 160px;
  padding: 7px 12px !important;
  font-size: 0.82rem !important;
}

/* Вкладки статусов */
.status-tabs {
  display: flex;
  border: 1px solid var(--border);
  border-radius: 6px;
  overflow: hidden;
}

.status-tab {
  padding: 7px 12px;
  font-size: 0.72rem;
  font-weight: 600;
  text-decoration: none;
  color: var(--muted);
  border-right: 1px solid var(--border);
  transition: background 0.15s, color 0.15s;
  white-space: nowrap;
}
.status-tab:last-child { border-right: none; }
.status-tab:hover { background: var(--paper); color: var(--ink); }
.status-tab-active { background: var(--ink) !important; color: #fff !important; }

/* Таблица */
.cat-table-wrap {
  flex: 1;
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
}

.cat-table {
  border: none !important;
  border-radius: 0 !important;
  min-width: 460px;
}

/* Пустое состояние */
.cat-empty {
  padding: 64px 32px;
  text-align: center;
  color: var(--muted);
}
.cat-empty-icon { font-size: 2.5rem; margin-bottom: 12px; }
.cat-empty-title {
  font-family: 'Unbounded', sans-serif;
  font-size: 0.85rem;
  font-weight: 700;
  margin-bottom: 16px;
}

/* Пагинация */
.cat-pagination {
  padding: 14px 20px;
  border-top: 1px solid var(--border);
  flex-shrink: 0;
}

/* ── АДАПТИВ ── */
@media (max-width: 900px) {
  .cat-layout {
    flex-direction: column !important;
  }

  /* Сайдбар становится горизонтальным скроллом */
  .cat-layout > div:first-child {
    width: 100% !important;
    min-height: auto !important;
    border-radius: 0 !important;
    flex-direction: column !important;
  }

  /* Список категорий — горизонтальный скролл */
  .cat-layout > div:first-child > div[style*="flex:1; overflow-y:auto"] {
    display: flex !important;
    flex-direction: row !important;
    overflow-x: auto !important;
    overflow-y: hidden !important;
    -webkit-overflow-scrolling: touch;
  }

  .cat-layout > div:first-child > div[style*="flex:1; overflow-y:auto"] a {
    flex-shrink: 0 !important;
    border-bottom: none !important;
    border-right: 1px solid rgba(255,255,255,0.06) !important;
  }

  /* Скрываем нижнюю ссылку на мобиле */
  .cat-layout > div:first-child > div[style*="border-top:1px solid rgba(255,255,255,0.08)"] {
    display: none !important;
  }

  .cat-toolbar {
    flex-direction: column;
    align-items: flex-start;
  }

  .cat-toolbar-actions {
    width: 100%;
  }

  .cat-search {
    width: 130px !important;
  }
}

@media (max-width: 640px) {
  .status-tabs { display: none; }
  .cat-search { width: 110px !important; }
}
</style>
