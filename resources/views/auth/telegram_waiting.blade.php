<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Вход через Telegram — Барыш Online</title>
<link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@400;700;900&family=Raleway:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  :root { --ink:#1a1a2e; --paper:#f5f0e8; --accent:#d4622a; --muted:#8a8070; --border:#e0d8cc; --card:#fffdf8; }
  *, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }
  body { background:var(--ink); min-height:100vh; display:flex; align-items:center; justify-content:center; font-family:'Raleway',sans-serif; padding:24px 16px; }
  .box { background:var(--card); border-radius:16px; padding:40px 36px; width:100%; max-width:420px; text-align:center; box-shadow:0 24px 64px rgba(0,0,0,0.3); }
  .logo { font-family:'Unbounded',sans-serif; font-weight:900; font-size:1.2rem; letter-spacing:-0.02em; color:var(--ink); text-decoration:none; display:inline-flex; align-items:baseline; gap:6px; margin-bottom:28px; }
  .logo span { font-size:0.5rem; font-weight:400; color:var(--muted); letter-spacing:0.15em; text-transform:uppercase; font-family:'Raleway',sans-serif; }
  .tg-icon { width:64px; height:64px; background:#e8f4fd; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 20px; font-size:2rem; }
  h1 { font-family:'Unbounded',sans-serif; font-size:0.95rem; font-weight:700; margin-bottom:10px; }
  .sub { font-size:0.85rem; color:var(--muted); line-height:1.6; margin-bottom:28px; }
  .open-btn {
    display:flex; align-items:center; justify-content:center; gap:10px;
    padding:14px 24px; background:#0088cc; color:#fff; border-radius:8px;
    text-decoration:none; font-weight:600; font-size:0.95rem; margin-bottom:16px;
    transition:background 0.2s;
  }
  .open-btn:hover { background:#006ba0; }
  .status { padding:12px 16px; border-radius:8px; font-size:0.82rem; margin-bottom:16px; }
  .status-waiting { background:#fff8e1; color:#856404; }
  .status-ok      { background:#d4edda; color:#155724; }
  .status-expired { background:#f8d7da; color:#721c24; }
  .spinner { display:inline-block; width:16px; height:16px; border:2px solid #856404; border-top-color:transparent; border-radius:50%; animation:spin 0.8s linear infinite; margin-right:8px; vertical-align:middle; }
  @keyframes spin { to { transform:rotate(360deg); } }
  .back { font-size:0.8rem; color:var(--muted); text-decoration:none; }
  .back:hover { color:var(--accent); }
  .steps { text-align:left; background:var(--paper); border-radius:8px; padding:16px 20px; margin-bottom:24px; }
  .steps p { font-size:0.8rem; color:var(--muted); line-height:1.8; }
  .steps b { color:var(--ink); }
</style>
</head>
<body>
<div class="box">
  <a href="/" class="logo">БАРЫШ <span>online</span></a>

  <div class="tg-icon">✈️</div>
  <h1>Вход через Telegram</h1>
  <p class="sub">Откройте Telegram-приложение и подтвердите вход.</p>

  <div class="steps">
    <p>
      <b>1.</b> Нажмите кнопку ниже<br>
      <b>2.</b> Telegram откроется и покажет нашего бота<br>
      <b>3.</b> Нажмите <b>«Запустить»</b> или <b>«Start»</b><br>
      <b>4.</b> Вернитесь в браузер — вы автоматически войдёте
    </p>
  </div>

  <a href="{{ $deepLink }}" class="open-btn" id="open-btn" target="_blank">
    ✈️ Открыть Telegram
  </a>

  <div class="status status-waiting" id="status-block">
    <span class="spinner"></span> Ожидаем подтверждения...
  </div>

  <a href="/login" class="back">← Другой способ входа</a>
</div>

<script>
const token = '{{ $token }}';
let attempts = 0;
const maxAttempts = 60; // 2 минуты

function checkStatus() {
  fetch('/auth/telegram/wait?token=' + token)
    .then(r => r.json())
    .then(d => {
      attempts++;

      if (d.status === 'ok') {
        document.getElementById('status-block').className = 'status status-ok';
        document.getElementById('status-block').innerHTML = '✓ Вход выполнен! Перенаправляем...';
        setTimeout(() => { window.location.href = d.redirect || '/'; }, 1000);
        return;
      }

      if (d.status === 'expired') {
        document.getElementById('status-block').className = 'status status-expired';
        document.getElementById('status-block').innerHTML = '✕ Ссылка устарела. <a href="/auth/telegram" style="color:#721c24;">Попробовать снова</a>';
        return;
      }

      if (attempts < maxAttempts) {
        setTimeout(checkStatus, 2000);
      } else {
        document.getElementById('status-block').className = 'status status-expired';
        document.getElementById('status-block').innerHTML = '✕ Время ожидания истекло. <a href="/auth/telegram" style="color:#721c24;">Попробовать снова</a>';
      }
    })
    .catch(() => {
      if (attempts < maxAttempts) setTimeout(checkStatus, 3000);
    });
}

// Начинаем проверять через 3 секунды после открытия страницы
setTimeout(checkStatus, 3000);
</script>
</body>
</html>
