<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name', 'email', 'password', 'role', 'is_active',
        'admin_access', 'provider', 'provider_id', 'avatar',
        'banned_until', 'ban_reason',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'admin_access'      => 'boolean',
        'banned_until'      => 'datetime',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isEditor(): bool
    {
        return in_array($this->role, ['admin', 'editor']);
    }

    public function isModerator(): bool
    {
        return in_array($this->role, ['admin', 'moderator']);
    }

    public function isStaff(): bool
    {
        // Staff-роли всегда имеют доступ в админку
        if (in_array($this->role, ['admin', 'editor', 'moderator'])) {
            return true;
        }
        // Обычный пользователь — только если явно разрешено
        return $this->role === 'user' && $this->admin_access;
    }

    public function isRegularUser(): bool
    {
        return $this->role === 'user';
    }

    public function isBanned(): bool
    {
        if (!$this->banned_until) return false;
        // -1 = навсегда (год 2099)
        return $this->banned_until->isFuture();
    }

    public function getBanMessageAttribute(): ?string
    {
        if (!$this->isBanned()) return null;
        $until = $this->banned_until->year >= 2090
            ? 'навсегда'
            : 'до ' . $this->banned_until->format('d.m.Y');
        return 'Аккаунт заблокирован ' . $until
            . ($this->ban_reason ? '. Причина: ' . $this->ban_reason : '');
    }

    public function hasOAuth(): bool
    {
        return !is_null($this->provider);
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return $this->avatar;
    }
    public function sectionPermissions()
    {
        return $this->hasMany(UserSectionPermission::class);
    }

    public function publicPermission()
    {
        return $this->hasOne(UserPublicPermission::class);
    }

    // Получить или создать публичные права с дефолтами
    public function getPublicPermission(): UserPublicPermission
    {
        return $this->publicPermission ?? new UserPublicPermission([
            'can_comment'           => true,
            'can_post_ads'          => true,
            'can_post_services'     => true,
            'can_submit_news'       => true,
            'can_edit_own_ads'      => true,
            'can_edit_own_services' => true,
            'can_skip_moderation'   => false,
        ]);
    }

    public function canPublic(string $action): bool
    {
        // Сотрудники имеют все публичные права
        if ($this->isStaff()) return true;

        $perm = $this->getPublicPermission();
        return $perm->$action ?? false;
    }
    
    public function getPermission(string $section): ?UserSectionPermission
    {
        if (!$this->relationLoaded('sectionPermissions')) {
            $this->load('sectionPermissions');
        }
        return $this->sectionPermissions->firstWhere('section', $section);
    }
    
    public function canAccess(string $section, string $action = 'can_view'): bool
    {
        // Админ имеет доступ ко всему
        if ($this->isAdmin()) return true;
    
        $perm = $this->getPermission($section);
    
        // Если прав нет вообще — используем роль по умолчанию
        if (!$perm) {
            return match($action) {
                'can_view'   => true,
                'can_create' => $this->isEditor(),
                'can_edit'   => $this->isEditor(),
                'can_delete' => false,
                default      => false,
            };
        }
    
        return $perm->$action;
    }
    
}
