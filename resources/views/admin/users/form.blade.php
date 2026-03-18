@extends('layouts.admin')
@section('title', isset($user) ? 'Редактировать пользователя' : 'Новый пользователь')
@section('admin_content')

<div style="margin-bottom:20px;">
  <a href="/admin/users" class="btn btn-outline btn-sm">← Назад</a>
</div>

<div class="form-grid">

  {{-- LEFT --}}
  <div>
    <div class="form-card">
      <h3>{{ isset($user) ? 'Данные пользователя' : 'Новый пользователь' }}</h3>

      <form action="{{ isset($user) ? '/admin/users/'.$user->id : '/admin/users' }}" method="POST">
        @csrf
        @if(isset($user)) @method('PUT') @endif

        @if($errors->any())
          <div class="alert alert-error" style="margin-bottom:20px;">
            @foreach($errors->all() as $error)
              <div>{{ $error }}</div>
            @endforeach
          </div>
        @endif

        <div class="form-group">
          <label class="form-label">Имя *</label>
          <input type="text" name="name" class="form-input" required
            value="{{ old('name', $user->name ?? '') }}"
            placeholder="Иван Иванов">
        </div>

        <div class="form-group">
          <label class="form-label">Email *</label>
          <input type="email" name="email" class="form-input" required
            value="{{ old('email', $user->email ?? '') }}"
            placeholder="ivan@example.ru">
        </div>

        <div class="form-group">
          <label class="form-label">
            {{ isset($user) ? 'Новый пароль' : 'Пароль *' }}
            @if(isset($user))
              <span style="font-weight:400; color:var(--muted); font-size:0.68rem; text-transform:none; letter-spacing:0;">(оставьте пустым чтобы не менять)</span>
            @endif
          </label>
          <input type="password" name="password" class="form-input"
            {{ isset($user) ? '' : 'required' }}
            placeholder="Минимум 8 символов">
        </div>

        <div class="form-group">
          <label class="form-label">Подтверждение пароля</label>
          <input type="password" name="password_confirmation" class="form-input"
            placeholder="Повторите пароль">
        </div>

        <div class="form-group" style="margin-top:24px; padding-top:20px; border-top:1px solid var(--border);">
          <label class="form-label">Роль *</label>

          <div style="display:flex; flex-direction:column; gap:10px; margin-top:8px;">

            <label style="display:flex; align-items:flex-start; gap:12px; padding:14px; border:1.5px solid var(--border); border-radius:8px; cursor:pointer; transition:border-color 0.2s;"
              id="role-admin-label">
              <input type="radio" name="role" value="admin"
                {{ old('role', $user->role ?? '') === 'admin' ? 'checked' : '' }}
                onchange="highlightRole()"
                style="margin-top:2px; accent-color:#9c27b0;">
              <div>
                <div style="font-weight:600; font-size:0.88rem; color:#7b1fa2;">👑 Администратор</div>
                <div style="font-size:0.75rem; color:var(--muted); margin-top:3px; line-height:1.5;">
                  Полный доступ: новости, места, события, услуги, пользователи, настройки, модерация
                </div>
              </div>
            </label>

            <label style="display:flex; align-items:flex-start; gap:12px; padding:14px; border:1.5px solid var(--border); border-radius:8px; cursor:pointer; transition:border-color 0.2s;"
              id="role-editor-label">
              <input type="radio" name="role" value="editor"
                {{ old('role', $user->role ?? '') === 'editor' ? 'checked' : '' }}
                onchange="highlightRole()"
                style="margin-top:2px; accent-color:var(--accent);">
              <div>
                <div style="font-weight:600; font-size:0.88rem; color:var(--accent);">✏️ Редактор</div>
                <div style="font-size:0.75rem; color:var(--muted); margin-top:3px; line-height:1.5;">
                  Создаёт и редактирует: новости, места, события, услуги. Не управляет пользователями.
                </div>
              </div>
            </label>

            <label style="display:flex; align-items:flex-start; gap:12px; padding:14px; border:1.5px solid var(--border); border-radius:8px; cursor:pointer; transition:border-color 0.2s;"
              id="role-moderator-label">
              <input type="radio" name="role" value="moderator"
                {{ old('role', $user->role ?? '') === 'moderator' ? 'checked' : '' }}
                onchange="highlightRole()"
                style="margin-top:2px; accent-color:#2196f3;">
              <div>
                <div style="font-weight:600; font-size:0.88rem; color:#1565c0;">🛡️ Модератор</div>
                <div style="font-size:0.75rem; color:var(--muted); margin-top:3px; line-height:1.5;">
                  Только проверяет объявления от пользователей: одобряет или отклоняет.
                </div>
              </div>
            </label>

            <label style="display:flex; align-items:flex-start; gap:12px; padding:14px; border:1.5px solid var(--border); border-radius:8px; cursor:pointer; transition:border-color 0.2s;"
              id="role-user-label">
              <input type="radio" name="role" value="user"
                {{ old('role', $user->role ?? '') === 'user' ? 'checked' : '' }}
                onchange="highlightRole()"
                style="margin-top:2px; accent-color:#4caf50;">
              <div>
                <div style="font-weight:600; font-size:0.88rem; color:#2e7d32;">👤 Пользователь сайта</div>
                <div style="font-size:0.75rem; color:var(--muted); margin-top:3px; line-height:1.5;">
                  Зарегистрирован на сайте. Может оставлять комментарии и подавать объявления. Нет доступа в админку.
                </div>
              </div>
            </label>

          </div>{{-- end roles --}}
        </div>

        {{-- Доступ в админку (только для роли user) --}}
        <div class="form-group" id="admin-access-block"
             style="{{ old('role', $user->role ?? '') !== 'user' ? 'display:none;' : '' }} margin-top:4px; padding:16px; background:#fff8e1; border:1.5px solid #ffe082; border-radius:8px;">
          <label class="form-check" style="cursor:pointer; gap:12px;">
            <input type="checkbox" name="admin_access" value="1"
              {{ old('admin_access', isset($user) && $user->admin_access ? '1' : '0') == '1' ? 'checked' : '' }}
              style="width:18px; height:18px; accent-color:var(--accent); flex-shrink:0;">
            <div>
              <div style="font-weight:500; font-size:0.88rem;">🔑 Разрешить вход в админ-панель</div>
              <div style="font-size:0.73rem; color:var(--muted); margin-top:2px; line-height:1.4;">
                Пользователь сможет войти в админку в режиме <strong>только чтение</strong> — без возможности создавать, редактировать или удалять.
              </div>
            </div>
          </label>
        </div>{{-- end admin-access-block --}}

        {{-- ══ ПРАВА: ДВЕ ВКЛАДКИ ══ --}}
        <div id="permissions-block" style="margin-top:24px; padding-top:20px; border-top:1px solid var(--border);">

          <label class="form-label" style="margin-bottom:12px;">Права доступа</label>

          {{-- Таб-переключатель --}}
          <div style="display:flex; border:1px solid var(--border); border-radius:8px; overflow:hidden; margin-bottom:16px; background:var(--paper);">
            <button type="button" id="tab-admin-btn" onclick="switchPermTab('admin')"
              style="flex:1; padding:10px 16px; font-size:0.78rem; font-weight:600; border:none; cursor:pointer; font-family:'Raleway',sans-serif; transition:background 0.15s; background:var(--ink); color:#fff; border-right:1px solid var(--border);">
              ⚙️ Админ-панель
            </button>
            <button type="button" id="tab-public-btn" onclick="switchPermTab('public')"
              style="flex:1; padding:10px 16px; font-size:0.78rem; font-weight:600; border:none; cursor:pointer; font-family:'Raleway',sans-serif; transition:background 0.15s; background:transparent; color:var(--muted);">
              🌐 Публичная часть
            </button>
          </div>

          {{-- ВКЛАДКА 1: Права в админке --}}
          <div id="tab-admin-content">
            <p style="font-size:0.75rem; color:var(--muted); margin-bottom:12px; line-height:1.5;">
              Управляет тем, что пользователь видит и может делать в <strong>панели управления</strong>. Для администратора игнорируется — у него полный доступ.
            </p>

            @php
              $sectionsList = \App\Models\Section::orderBy('sort_order')->get()
                ->mapWithKeys(fn($s) => [$s->slug => ['label' => $s->icon . ' ' . $s->name]])
                ->toArray();
              $sectionsList['categories'] = ['label' => '🏷️ Категории'];
              $role = old('role', $user->role ?? 'editor');
              $defaultCreate = in_array($role, ['admin', 'editor']);
              $defaultEdit   = in_array($role, ['admin', 'editor']);
              $defaultDelete = $role === 'admin';
            @endphp

            <div style="border:1px solid var(--border); border-radius:8px; overflow:hidden;">
              <div style="display:grid; grid-template-columns:1fr 72px 72px 72px 72px; background:var(--paper); padding:10px 16px; border-bottom:1px solid var(--border); align-items:center;">
                <div style="font-size:0.65rem; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:var(--muted);">Раздел</div>
                @foreach(['Просмотр','Создание','Редакт.','Удаление'] as $h)
                  <div style="text-align:center; font-size:0.58rem; font-weight:600; text-transform:uppercase; color:var(--muted); line-height:1.3;">{{ $h }}</div>
                @endforeach
              </div>

              @foreach($sectionsList as $sectionKey => $sectionInfo)
                @php
                  $perm = isset($user) ? $user->getPermission($sectionKey) : null;
                @endphp
                <div style="display:grid; grid-template-columns:1fr 72px 72px 72px 72px; padding:11px 16px; border-bottom:1px solid var(--border); align-items:center;"
                  onmouseover="this.style.background='var(--card)'" onmouseout="this.style.background=''">
                  <div style="font-size:0.83rem; font-weight:500;">{{ $sectionInfo['label'] }}</div>
                  @foreach([
                    ['view',   '#4caf50', true],
                    ['create', 'var(--accent)', $defaultCreate],
                    ['edit',   'var(--accent)', $defaultEdit],
                    ['delete', '#dc3545',       $defaultDelete],
                  ] as [$action, $color, $default])
                    <div style="text-align:center;">
                      <input type="checkbox" name="perm_{{ $sectionKey }}_{{ $action }}" value="1"
                        style="width:16px; height:16px; accent-color:{{ $color }}; cursor:pointer;"
                        {{ old("perm_{$sectionKey}_{$action}", $perm?->{'can_'.$action} ?? $default) ? 'checked' : '' }}>
                    </div>
                  @endforeach
                </div>
              @endforeach

              <div style="padding:12px 16px; background:var(--paper); display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                <span style="font-size:0.7rem; color:var(--muted);">Пресеты:</span>
                <button type="button" onclick="setPreset('editor')"    class="btn btn-outline btn-sm">✏️ Редактор</button>
                <button type="button" onclick="setPreset('moderator')" class="btn btn-outline btn-sm">🛡️ Модератор</button>
                <button type="button" onclick="setPreset('readonly')"  class="btn btn-outline btn-sm">👁️ Только просмотр</button>
                <button type="button" onclick="setPreset('none')"      class="btn btn-outline btn-sm">✗ Сбросить</button>
              </div>
            </div>
          </div>{{-- end tab-admin-content --}}

          {{-- ВКЛАДКА 2: Права на публичной части --}}
          <div id="tab-public-content" style="display:none;">
            <p style="font-size:0.75rem; color:var(--muted); margin-bottom:16px; line-height:1.5;">
              Управляет тем, что пользователь может делать <strong>на сайте</strong>: подавать объявления, предлагать новости, редактировать свой контент.
            </p>

            @php
              $pub = isset($user) ? $user->publicPermission : null;
            @endphp

            <div style="border:1px solid var(--border); border-radius:8px; overflow:hidden;">

              @php
                $publicPerms = [
                  ['can_comment',           '💬 Комментировать',                          'Оставлять комментарии к новостям, местам, событиям', true],
                  ['can_post_ads',          '📌 Подавать объявления',                    'Размещать объявления через публичную форму', true],
                  ['can_post_services',     '🔧 Размещать услуги',                       'Добавлять услуги (с модерацией и оплатой)', true],
                  ['can_submit_news',       '💡 Предлагать новости',                     'Отправлять новости на рассмотрение редактору', true],
                  ['can_edit_own_ads',      '✏️ Редактировать свои объявления',          'Изменять свои объявления (повторная модерация)', true],
                  ['can_edit_own_services', '✏️ Редактировать свои услуги',              'Изменять свои услуги (повторная модерация)', false],
                  ['can_skip_moderation',   '🚀 Публикация без модерации',               'Контент публикуется сразу, без проверки. Только для доверенных.', false],
                ];
              @endphp

              @foreach($publicPerms as [$field, $label, $desc, $default])
                @php $checked = old($field, $pub?->$field ?? $default); @endphp
                <label style="display:flex; align-items:flex-start; gap:14px; padding:14px 16px; border-bottom:1px solid var(--border); cursor:pointer; transition:background 0.15s;"
                  onmouseover="this.style.background='var(--card)'" onmouseout="this.style.background=''">
                  <input type="checkbox" name="{{ $field }}" value="1"
                    style="width:17px; height:17px; margin-top:2px; flex-shrink:0; accent-color:var(--accent); cursor:pointer;"
                    {{ $checked ? 'checked' : '' }}>
                  <div>
                    <div style="font-size:0.85rem; font-weight:500;">{{ $label }}</div>
                    <div style="font-size:0.72rem; color:var(--muted); margin-top:3px; line-height:1.4;">{{ $desc }}</div>
                  </div>
                </label>
              @endforeach

              <div style="padding:12px 16px; background:var(--paper); display:flex; gap:8px; flex-wrap:wrap;">
                <span style="font-size:0.7rem; color:var(--muted); line-height:2;">Пресеты:</span>
                <button type="button" onclick="setPublicPreset('default')"  class="btn btn-outline btn-sm">👤 Стандарт</button>
                <button type="button" onclick="setPublicPreset('trusted')"  class="btn btn-outline btn-sm">⭐ Доверенный</button>
                <button type="button" onclick="setPublicPreset('readonly')" class="btn btn-outline btn-sm">👁️ Только чтение</button>
              </div>
            </div>
          </div>{{-- end tab-public-content --}}

        </div>{{-- end permissions-block --}}

        <script>
        function switchPermTab(tab) {
          const isAdmin = tab === 'admin';
          document.getElementById('tab-admin-content').style.display  = isAdmin ? 'block' : 'none';
          document.getElementById('tab-public-content').style.display = isAdmin ? 'none'  : 'block';
          document.getElementById('tab-admin-btn').style.background   = isAdmin ? 'var(--ink)' : 'transparent';
          document.getElementById('tab-admin-btn').style.color        = isAdmin ? '#fff'        : 'var(--muted)';
          document.getElementById('tab-public-btn').style.background  = isAdmin ? 'transparent' : 'var(--ink)';
          document.getElementById('tab-public-btn').style.color       = isAdmin ? 'var(--muted)' : '#fff';
        }

        function setPreset(preset) {
          const sections = ['news', 'ads', 'places', 'services', 'events', 'categories'];
          const presets = {
            admin:     { default: { view: true,  create: true,  edit: true,  delete: true  } },
            editor:    { default: { view: true,  create: true,  edit: true,  delete: false } },
            moderator: { default: { view: true,  create: false, edit: false, delete: false },
                         ads:     { view: true,  create: false, edit: true,  delete: false } },
            readonly:  { default: { view: true,  create: false, edit: false, delete: false } },
            none:      { default: { view: false, create: false, edit: false, delete: false } },
          };
          const p = presets[preset];
          sections.forEach(section => {
            const rights = p[section] || p.default;
            ['view', 'create', 'edit', 'delete'].forEach(action => {
              const cb = document.querySelector(`input[name="perm_${section}_${action}"]`);
              if (cb) cb.checked = rights[action];
            });
          });
        }

        function setPublicPreset(preset) {
          const configs = {
            default:  { can_comment: true,  can_post_ads: true,  can_post_services: true,  can_submit_news: true,  can_edit_own_ads: true,  can_edit_own_services: true,  can_skip_moderation: false },
            trusted:  { can_comment: true,  can_post_ads: true,  can_post_services: true,  can_submit_news: true,  can_edit_own_ads: true,  can_edit_own_services: true,  can_skip_moderation: true  },
            readonly: { can_comment: false, can_post_ads: false, can_post_services: false, can_submit_news: false, can_edit_own_ads: false, can_edit_own_services: false, can_skip_moderation: false },
          };
          const c = configs[preset];
          Object.keys(c).forEach(field => {
            const cb = document.querySelector(`input[name="${field}"]`);
            if (cb) cb.checked = c[field];
          });
        }
        </script>

        <div class="form-group" style="margin-top:16px;">
          <label class="form-check">
            <input type="checkbox" name="is_active" value="1"
              {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }}
              {{ isset($user) && $user->id === auth()->id() ? 'disabled' : '' }}>
            Активен (может входить в систему)
          </label>
          @if(isset($user) && $user->id === auth()->id())
            <div style="font-size:0.72rem; color:var(--muted); margin-top:4px;">Нельзя деактивировать собственный аккаунт</div>
          @endif
        </div>

        <div style="margin-top:24px; display:flex; gap:12px;">
          <button type="submit" class="btn btn-accent">
            {{ isset($user) ? 'Сохранить изменения' : 'Создать пользователя' }}
          </button>
          <a href="/admin/users" class="btn btn-outline">Отмена</a>
        </div>

      </form>
    </div>
  </div>

  {{-- RIGHT --}}
  <div>
    @if(isset($user))
      {{-- Статистика --}}
      <div class="form-card" style="margin-bottom:16px;">
        <h3>Активность</h3>
        <div style="display:flex; flex-direction:column; gap:12px; font-size:0.85rem;">
          <div style="display:flex; justify-content:space-between; padding-bottom:10px; border-bottom:1px solid var(--border);">
            <span style="color:var(--muted);">Новостей написано</span>
            <span style="font-family:'Unbounded',sans-serif; font-weight:700;">{{ $postCount }}</span>
          </div>
          <div style="display:flex; justify-content:space-between; padding-bottom:10px; border-bottom:1px solid var(--border);">
            <span style="color:var(--muted);">Событий создано</span>
            <span style="font-family:'Unbounded',sans-serif; font-weight:700;">{{ $eventCount }}</span>
          </div>
          <div style="display:flex; justify-content:space-between;">
            <span style="color:var(--muted);">Дата регистрации</span>
            <span style="font-weight:500;">{{ $user->created_at->format('d.m.Y') }}</span>
          </div>
        </div>
      </div>

      {{-- Права --}}
      <div class="form-card">
        <h3>Текущие права</h3>
        <div style="display:flex; flex-direction:column; gap:8px; font-size:0.82rem;">
          @php
            $permissions = [
              'Читать контент'           => true,
              'Создавать новости'        => $user->isEditor(),
              'Редактировать новости'    => $user->isEditor(),
              'Создавать места/события'  => $user->isEditor(),
              'Модерировать объявления'  => $user->isModerator(),
              'Управлять пользователями' => $user->isAdmin(),
              'Удалять любой контент'    => $user->isAdmin(),
              'Настройки сайта'          => $user->isAdmin(),
            ];
          @endphp
          @foreach($permissions as $perm => $allowed)
            <div style="display:flex; align-items:center; gap:8px; padding:6px 0; border-bottom:1px solid var(--border);">
              <span style="color:{{ $allowed ? '#4caf50' : '#dc3545' }}; font-size:0.9rem;">{{ $allowed ? '✓' : '✗' }}</span>
              <span style="{{ $allowed ? 'color:var(--ink)' : 'color:var(--muted)' }};">{{ $perm }}</span>
            </div>
          @endforeach
        </div>
      </div>
    @else
      <div class="form-card">
        <h3>Подсказка</h3>
        <p style="font-size:0.82rem; color:var(--muted); line-height:1.7;">
          После создания пользователь сможет войти на сайт через <a href="/login" style="color:var(--accent);">страницу входа</a> используя указанный email и пароль.
        </p>
        <p style="font-size:0.82rem; color:var(--muted); line-height:1.7; margin-top:12px;">
          Рекомендуется сразу сообщить пользователю его данные для входа.
        </p>
      </div>
    @endif
  </div>

</div>

<script>
function highlightRole() {
  const roles = ['admin', 'editor', 'moderator', 'user'];
  const colors = { admin: '#9c27b0', editor: 'var(--accent)', moderator: '#2196f3', user: '#4caf50' };

  roles.forEach(role => {
    const radio = document.querySelector(`input[value="${role}"]`);
    const label = document.getElementById(`role-${role}-label`);
    if (radio && label) {
      label.style.borderColor = radio.checked ? colors[role] : 'var(--border)';
      label.style.background  = radio.checked ? colors[role] + '10' : '';
    }
  });

  const selectedRole = document.querySelector('input[name="role"]:checked')?.value;

  // Показываем блок admin_access только для роли user
  const adminAccessBlock = document.getElementById('admin-access-block');
  if (adminAccessBlock) {
    adminAccessBlock.style.display = selectedRole === 'user' ? 'block' : 'none';
  }

  // Права разделов — скрываем для роли user
  const permissionsBlock = document.getElementById('permissions-block');
  if (permissionsBlock) {
    permissionsBlock.style.display = selectedRole === 'user' ? 'none' : 'block';
  }

  // Автоматически проставляем права при выборе роли
  if (selectedRole === 'admin') {
    setPreset('admin');
  } else if (selectedRole === 'editor') {
    setPreset('editor');
  } else if (selectedRole === 'moderator') {
    setPreset('moderator');
  }
}

// Инициализация при загрузке
highlightRole();
</script>

@endsection
